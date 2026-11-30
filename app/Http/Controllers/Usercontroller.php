<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class Usercontroller extends Controller
{
    public function register(Request $request)
    {
        $incomingField = $request->validate([
            'name' => ['required', 'min:3', 'max:63'],
            'username' => ['min:3', 'max:63',  Rule::unique('users', 'name')],
            'email' => ['email', 'required', Rule::unique('users', 'email')],
            'userimage' => ['nullable', 'max:1000'],
            'password' => ['required', 'min:8'],
            'role_type' => ['nullable', 'in:0,1'],
        ]);

        $incomingField['password'] = bcrypt($incomingField['password']); //Password hashing
        $incomingField['is_admin'] = (($incomingField['role_type'] ?? '0') === '1') ? 1 : 0;
        unset($incomingField['role_type']);
        $user = User::create($incomingField); //Create new user
        Auth::login($user); //login after creating the user
        return redirect('/');
    }

    public function login(Request $request)
    {
        $incomingField = $request->validate([
            'email' => 'required',
            'loginpassword' => 'required'
        ]);
        if (Auth::attempt(['email' => $incomingField['email'], 'password' => $incomingField['loginpassword']])) {
            $request->session()->regenerate(); //create new session
        }
        return redirect('/');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
    public function show()
    {
        $userId = Auth::id();
        $user = Auth::user();
        // 1. Извличаме агрегираните данни за ВСИЧКИ теми на този потребител
        $statsList = DB::table('user_answers')
            ->where('user_id', $userId)
            ->select(
                DB::raw('topic_id'),
                DB::raw('AVG(is_correct) as success_rate'),
                DB::raw('AVG(time_spent_sec) as avg_time_per_question'),
                DB::raw('MAX(attempt_number) as max_attempts')
            )
            ->groupBy('topic_id')
            ->get(); // Взимаме колекция от всички теми

        // Всички теми в системата
        $totalTopicsCount = DB::table('topics')->count();

        // Уникалните теми, по които потребителят има поне един отговор в user_answers
        $completedTopicsCount = DB::table('user_answers')
            ->where('user_id', $userId)
            ->distinct()
            ->count('topic_id');

        // Ненаправените теми (не допускаме отрицателно число)
        $uncompletedTopicsCount = max(0, $totalTopicsCount - $completedTopicsCount);

        $predictions = [];
        $pythonPath = 'C:\\Anaconda\\python.EXE';
        $scriptPath = storage_path('app/ml_models/predict_model.py');
        $sumstats = DB::table('users')->join('user_answers', 'user_answers.user_id', '=', 'users.id')->join('topics', 'user_answers.topic_id', '=', 'topics.id')
            ->where('is_correct', '=', '1')->where('users.id', '=', $userId)->count('is_correct');
        $cnt = DB::table('users')->join('user_answers', 'user_answers.user_id', '=', 'users.id')->join('topics', 'user_answers.topic_id', '=', 'topics.id')->where('users.id', '=', $userId)->count('is_correct');
        // 2. Обхождаме всяка тема и пускаме Python прогноза за нея
        foreach ($statsList as $stats) {
            $examPrediction = null;
            if (isset($stats->topic_id)) {
                $process = new Process([
                    $pythonPath,
                    $scriptPath,
                    $stats->success_rate ?? 0,
                    $stats->avg_time_per_question ?? 0,
                    $stats->max_attempts ?? 1
                ]);

                $process->run();

                // ПРОМЯНА ТУК: Ако Python скриптът върне грешка, ще я покажем на екрана
                if (!$process->isSuccessful()) {
                    dd($process->getErrorOutput()); // Това ще извади точната Python грешка в браузъра
                }

                $examPrediction = trim($process->getOutput());
            }
            // Записваме резултата за съответната тема в масив
            $predictions[$stats->topic_id] = [
                'stats' => $stats,
                'prediction' => $examPrediction
            ];
        }
        //Вземане на всичкия резултат на всички теми
        $avgstats = $cnt > 0 ? round(($sumstats / $cnt) * 100, 2) : 0;
        $wrongstats = $cnt - $sumstats;
        return view('user', [
            'user' => $user,
            'avgstats' => $avgstats,
            'cnt' => $cnt,
            'sumstats' => $sumstats,
            'wrongstats' => $wrongstats,
            'predictions' => $predictions, // Предаваме масива с прогнози към Blade
            'completedTopicsCount' => $completedTopicsCount,
            'uncompletedTopicsCount' => $uncompletedTopicsCount,
        ]);
    }

    public function edit(Request $request)
    {
        $userId = Auth::id();

        // 1. Взимаме основните текстови полета
        $dataToUpdate = [
            'name' => $request->input('name'),
            'username' => $request->input('username'),
            'email' => $request->email,
        ];

        // 2. Проверяваме дали има качен файл и го записваме в правилния масив ($dataToUpdate)
        if ($request->hasFile('user_image')) {
            $file = $request->file('user_image');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Записваме файла в public/avatars
            $file->move(public_path('avatars'), $filename);

            // Добавяме пътя към същия масив, който ще се ъпдейтва
            $dataToUpdate['user_image'] = 'avatars/' . $filename;
        }

        // 3. Изпълняваме заявката за обновяване
        DB::table('users')
            ->where('id', $userId)
            ->update($dataToUpdate);

        // 4. Връщаме потребителя обратно с redirect (по-добре от view(), за да се избягва повторно изпращане на формата)
        return redirect()->back()->with('success', 'Профилът е обновен успешно!');
    }
}
