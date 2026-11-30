<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProcessAnswerExtraction implements ShouldQueue
{
    use Queueable;

    public $tries = 2;
    public $backoff = 10;
    public $timeout = 600;

    protected string $imagePath;

    public function __construct(string $imagePath)
    {
        $this->imagePath = $imagePath;
    }

    public function handle(): void
    {
        // Използваме Storage фасадата, за да не гърми с грешен път
        if (!Storage::exists($this->imagePath)) {
            Log::error("Image not found in storage: {$this->imagePath}");
            throw new \Exception("Image not found: {$this->imagePath}");
        }

        $imageContents = Storage::get($this->imagePath);
        $base64Image = base64_encode($imageContents);
        $mimeType = Storage::mimeType($this->imagePath) ?? 'image/jpeg';

        $schema = [
            'type' => 'object',
            'properties' => [
                'questions' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'number' => ['type' => 'integer'],
                            'type' => [
                                'type' => 'string',
                                'enum' => ['single_choice', 'combination', 'fill_blank', 'true_false'],
                            ],
                            'answer' => ['type' => 'string'],
                        ],
                        'required' => ['number', 'type', 'answer'],
                    ],
                ],
            ],
            'required' => ['questions'],
        ];

        $prompt = <<<PROMPT
Analyze the image containing test answer.

The image contains four sections marked with Roman numerals:
I. Отбележете с X верния отговор -> type: 'single_choice'
II. Отбележете с X комбинацията с най-много верни твърдения -> type: 'combination'
III. Попълнете липсващите термини в текста -> type: 'fill_blank'
IV. Отбележете с X верните (да) и неверните (не) твърдения -> type: 'true_false'

For each question item listed under these sections, extract:
- 'number': the question number (integer).
- 'type': the corresponding type based on the Roman numeral section (single_choice, combination, fill_blank, or true_false).
- 'answer': the written answer next to the number (e.g., "в", "а", "специализирани, междуклетъчно", "да", "не").

Return ONLY JSON matching the schema.
PROMPT;

        $response = Http::timeout(600)
            ->withoutVerifying()
            ->withHeaders([
                'x-goog-api-key' => config('services.gemini.api_key'),
                'Content-Type' => 'application/json',
            ])
            ->retry(
                3, // До 3 опита за самата HTTP заявка
                3000, // Изчакай 3 секунди (3000 ms) между опитите
                function ($exception, $request) {
                    // Повтори опита само ако има отговор със статус 503, 500, 502, 504 или 429
                    return $exception->response && in_array(
                        $exception->response->status(),
                        [429, 500, 502, 503, 504]
                    );
                }
            )
            ->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent',
                [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'inline_data' => [
                                        'mime_type' => $mimeType,
                                        'data' => $base64Image,
                                    ],
                                ],
                                [
                                    'text' => $prompt,
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                        'response_schema' => $schema,
                    ],
                ]
            );

        if ($response->failed()) {
            Log::error('Gemini API Error', ['body' => $response->body()]);
            throw new \Exception('Gemini API error: ' . $response->body());
        }

        $data = $response->json();
        $jsonText = data_get($data, 'candidates.0.content.parts.0.text');

        if (!$jsonText) {
            throw new \Exception('Gemini returned an empty response.');
        }

        $answer = json_decode($jsonText, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Gemini returned invalid JSON.');
        }

        Storage::makeDirectory('results');
        $filename = 'results/' . basename($this->imagePath) . '.json';
        Storage::put($filename, json_encode($answer, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
