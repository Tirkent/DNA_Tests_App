<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Topic;
use App\Models\Question;

class SavingTestQuestionsController extends Controller
{
    public function addingTest(Request $request)
    {
        //dd($request->all());
        $selectedTopicTitle = $request->input('topic');
        $topic = Topic::where('title', $selectedTopicTitle)->first();

        if (!$topic) {
            return "Темата не е намерена!";
        }

        $results = $request->input('results', []);

        foreach ($results as $fileData) {
            $filename = $fileData['filename'] ?? 'unknown_file';

            if (isset($fileData['questions']) && is_array($fileData['questions'])) {
                foreach ($fileData['questions'] as $qData) {

                    $questionText = $qData['question_text'] ?? ($qData['question'] ?? ($qData['answer'] ?? null));

                    if (!$questionText) {
                        continue;
                    }

                    $numberQuestion = $qData['number'] ?? 1;

                    // Улавяме 'statement' точно както идва от формата
                    $statementData = isset($qData['statement']) ? json_encode($qData['statement']) : null;
                    $optionsData = isset($qData['options']) ? json_encode($qData['options']) : null;

                    // Създаваме записа в базата данни
                    Question::create([
                        'topic_id'        => $topic->id,
                        'filename'        => $filename,
                        'number_question' => $numberQuestion,
                        'question_text'   => $questionText,
                        'type'            => $qData['type'] ?? 'single_choice',
                        'statement'       => $statementData, // Записва JSON масива в колоната statement
                        'options'         => $optionsData,
                    ]);
                }
            }
        }

        return redirect('/')->with('success', 'Въпросите са запазени успешно!');
    }
}
