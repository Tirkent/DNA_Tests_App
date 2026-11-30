<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;
use App\Models\UserAnswer;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function submitTest(Request $request)
    {
        // dd($request->all());
        $userAnswers = $request->input('answers', []);
        $quizTimer = $request->input('elapsed_time', 0);

        $score = 0;
        $resultsDetails = [];

        // 1. Намираме topic_id
        $topicId = null;
        $firstQuestionId = array_key_first($userAnswers);

        if ($firstQuestionId) {
            $firstQuestion = Question::find($firstQuestionId);
            if ($firstQuestion) {
                $topicId = $firstQuestion->topic_id;
            }
        }

        if (!$topicId && $request->has('topic_id')) {
            $topicId = $request->input('topic_id');
        }

        // 2. Взимаме всички въпроси за тази тема
        $questions = $topicId
            ? Question::where('topic_id', $topicId)->get()
            : Question::whereIn('id', array_keys($userAnswers))->get();

        $totalQuestions = $questions->count();
        $userId = Auth::id();
        $avgTimeSpent = ($quizTimer > 0 && $totalQuestions > 0)
            ? (int) round((float) $quizTimer / $totalQuestions)
            : 0;
        // 3. Обхождаме всеки въпрос, проверяваме го и го записваме в базата
        foreach ($questions as $question) {
            $userAnswer = $userAnswers[$question->id] ?? '';

            // Търсим верния отговор в таблицата answers
            $correctAnswerRecord = Answer::where('topic_id', $question->topic_id)
                ->where('type', $question->type)
                ->where('number_answer', $question->number_question)
                ->first();

            $correctAnswerText = '';
            $isCorrect = false;

            if ($correctAnswerRecord) {
                $rawAnswer = $correctAnswerRecord->answer;
                $correctAnswerText = json_decode($rawAnswer);
                if ($correctAnswerText === null) {
                    $correctAnswerText = $rawAnswer;
                }

                $userClean = trim(mb_strtolower($userAnswer));
                $correctClean = trim(mb_strtolower($correctAnswerText));

                if ($userClean !== '' && $userClean === $correctClean) {
                    $isCorrect = true;
                    $score++;
                }
            }

            // Добавяме към детайлите за визуализация на резултата
            $resultsDetails[] = [
                'question' => $question->question_text,
                'number_question' => $question->number_question,
                'user_answer' => $userAnswer !== '' ? $userAnswer : 'Няма отговор',
                'answer' => $correctAnswerText,
                'is_correct' => $isCorrect,
            ];

            // 4. ЗАПИС В БАЗАТА ДАННИ (ако потребителят е влязъл в системата)
            if ($userId) {
                // Проверяваме колко пъти досега този потребител е отговарял на този въпрос
                $previousAttemptsCount = UserAnswer::where('user_id', $userId)
                    ->where('question_id', $question->id)
                    ->count();

                $attemptNumber = $previousAttemptsCount + 1;

                // Изчисляваме време за конкретния въпрос (или ползваме общото, ако няма друго)
                $timeSpent = $request->input('time_spent_sec', 0);

                UserAnswer::create([
                    'user_id' => $userId,
                    'question_id' => $question->id, // Вече подаваме само ID-то (цяло число)!
                    'topic_id' => $question->topic_id,
                    'question_type' => $question->type,
                    'is_correct' => $isCorrect,
                    'time_spent_sec' => $avgTimeSpent,
                    'attempt_number' => $attemptNumber,
                ]);
            }
        }

        // Изчисляване на допълнителни статистики
        $successRate = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        // Предотвратяваме деление на нула за средното време
        $avgTimePerQuestion = ($quizTimer > 0 && $totalQuestions > 0) ? ($quizTimer / $totalQuestions) : 0;

        return view('test_result', compact(
            'score',
            'totalQuestions',
            'resultsDetails',
            'quizTimer',
            'successRate',
            'avgTimePerQuestion'
        ));
    }
}
