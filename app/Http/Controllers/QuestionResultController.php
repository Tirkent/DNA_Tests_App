<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class QuestionResultController extends Controller
{

    public function index()
    {
        // 1. Вземаме всички .json файлове от папката results/
        $files = Storage::files('results');

        $allResults = [];

        foreach ($files as $filePath) {
            // Филтрираме само .json файлове
            if (!str_ends_with($filePath, '.json')) {
                continue;
            }

            $jsonContent = Storage::get($filePath);
            $data = json_decode($jsonContent, true);

            if ($data && isset($data['questions'])) {
                $allResults[] = [
                    'filename' => basename($filePath),
                    'questions' => $data['questions'],
                ];
            }
        }

        return view('all_results', [
            'allResults' => $allResults,
        ]);
    }
    public function show(string $filename)
    {
        $relativePath = 'results/' . $filename;

        // Проверка дали файлът съществува
        if (!Storage::exists($relativePath)) {
            // За по-лесен дебъг: връща кои файлове ВЕЧЕ съществуват
            $existingFiles = Storage::files('results');

            return response()->json([
                'error' => "Файлът {$filename} не бе намерен в storage/app/results/.",
                'намерени_файлове_в_папката' => $existingFiles
            ], 404);
        }

        $jsonContent = Storage::get($relativePath);
        $data = json_decode($jsonContent, true);

        $questions = $data['questions'] ?? [];

        return view('results', [
            'filename' => $filename,
            'questions' => $questions,
        ]);
    }
}
