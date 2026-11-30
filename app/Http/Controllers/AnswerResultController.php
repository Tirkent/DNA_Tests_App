<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class AnswerResultController extends Controller
{
    public function index()
    {
        $files = Storage::files('results');
        $allAnswers = [];
        $fileNames = [];

        foreach ($files as $filePath) {
            if (!str_ends_with($filePath, '.json')) {
                continue;
            }

            $jsonContent = Storage::get($filePath);
            $data = json_decode($jsonContent, true);

            if (!$data) {
                continue;
            }

            // Тъй като в JSON файла отговорите са под ключа "questions", взимаме тях
            $answers = $data['questions'] ?? $data['answers'] ?? $data['answer'] ?? [];

            foreach ($answers as $q) {
                $allAnswers[] = $q;
            }

            $fileNames[] = basename($filePath);
        }

        return view('all_results_answer', [
            'filename' => implode(', ', $fileNames),
            'answers'  => $allAnswers,
        ]);
    }

    public function show(string $filename)
    {
        $filename = urldecode($filename);
        $filename = str_replace('results/', '', $filename);
        $relativePath = 'results/' . $filename;

        if (!Storage::exists($relativePath)) {
            return response()->json([
                'грешка' => "Файлът '$filename' не съществува.",
            ], 404);
        }

        $jsonContent = Storage::get($relativePath);
        $data = json_decode($jsonContent, true);

        $answers = $data['answers'] ?? $data['answer'] ?? [];

        return view('all_results_answer', [
            'filename' => $filename,
            'answers'  => $answers,
        ]);
    }
}
