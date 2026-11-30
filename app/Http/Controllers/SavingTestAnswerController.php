<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Topic;
use App\Models\Answer;

class SavingTestAnswerController extends Controller
{
    public function savingAnswer(Request $request)
    {
        $selectedTopicTitle = $request->input('topic');
        $topic = Topic::where('title', $selectedTopicTitle)->first();

        if (!$topic) {
            return back()->with('error', 'Темата не е намерена!');
        }

        $results = $request->input('results', []);

        foreach ($results as $fileData) {
            $filename = $fileData['filename'] ?? 'unknown_file';

            if (isset($fileData['answers']) && is_array($fileData['answers'])) {
                foreach ($fileData['answers'] as $qData) {

                    // Номерът на задачата (1, 2, 3...)
                    $questionNumber = $qData['number'] ?? null;

                    // Текстът на отговора (напр. "в" или масив)
                    $answerContent = $qData['answer'] ?? null;

                    if ($questionNumber === null) {
                        continue;
                    }

                    // Запазваме в базата данни
                    Answer::create([
                        'topic_id'      => $topic->id,
                        'filename'      => $filename,
                        'number_answer' => $questionNumber, // Записва номера на въпроса
                        'type'          => $qData['type'] ?? 'multiple_choice',
                        'answer'        => $answerContent, // Eloquent автоматично конвертира масива/стринга в JSON поради $casts
                    ]);
                }
            }
        }

        return redirect('/')->with('success', 'Отговорите са запазени успешно!');
    }
}
