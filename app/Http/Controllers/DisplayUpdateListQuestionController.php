<?php

namespace App\Http\Controllers;

use App\Models\TopicList;
use Illuminate\Http\Request;
use App\Models\Question;

class DisplayUpdateListQuestionController extends Controller
{
    public function list()
    {
        $topics = TopicList::all()->sortBy('id');
        //dd($topics);
        // Посочваме папката update и файла questions_list_update
        return view('update.questions_list_update', [
            'topics' => $topics
        ]);
    }
    public function edit(Request $request)
    {
        if ($request->has('delete_ids')) {
            // Препращаме масива с ID-та към друга функция в същия контролер
            $this->deleteQuestions($request->input('delete_ids'));
        }
        $validated = $request->validate([
            'questions' => 'required|array',
            'questions.*.number_question' => 'nullable|string',
            'questions.*.question_text' => 'required|string',
            'questions.*.statements' => 'nullable|array',
            'questions.*.options' => 'nullable|array',
        ]);

        foreach ($validated['questions'] as $id => $data) {
            $question = Question::find($id);

            if ($question) {
                // Подготовка на данните за запис
                $updateData = [
                    'number_question' => $data['number_question'] ?? null,
                    'question_text' => $data['question_text'],
                ];

                // Ако пазите опциите и твърденията като JSON в базата данни:
                if (isset($data['options'])) {
                    $updateData['options'] = json_encode($data['options'], JSON_UNESCAPED_UNICODE);
                }

                if (isset($data['statements'])) {
                    $updateData['statements'] = json_encode($data['statements'], JSON_UNESCAPED_UNICODE);
                }

                $question->update($updateData);
            }
        }

        return redirect()->back()->with('success', 'Всички въпроси бяха успешно обновени!');
    }
    private function deleteQuestions(array $ids) //Функция за изтриване на редове в БД
    {
        // Изтриваме записите от базата данни наведнъж
        Question::whereIn('id', $ids)->delete();
    }
}
