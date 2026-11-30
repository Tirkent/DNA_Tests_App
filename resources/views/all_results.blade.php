@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <?php
    $topics = \Illuminate\Support\Facades\DB::table('topics')->select('title')->get();
    ?>

    <div style="width: 100%" class="max-w-5xl mx-auto">

        <div class="flex justify-between items-center mb-8 bg-white p-6 rounded-xl shadow-sm">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Всички Обработени Тестове</h1>
                <p class="text-gray-500 text-sm mt-1">Автоматично заредени от обработените JSON файлове</p>
            </div>

        </div>
        <form action="/saveQuestion" method="POST">
            @csrf

            <!-- Избор на тема -->
            <div class="flex justify-between items-center mb-8 bg-white p-6 rounded-xl shadow-sm">
                <label for="topic">Изберете от коя тема са тестовите въпроси</label>
                <select name="topic" id="topic" class="form-control" required>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic->title }}">
                            {{ $topic->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if (empty($allResults))
                <div class="bg-white p-12 text-center rounded-xl shadow-sm">
                    <p class="text-gray-500 text-lg">Все още няма обработени въпроси.</p>
                </div>
            @else
                <div class="space-y-10">
                    <!-- Използваме $resultIndex за всеки файл/резултат -->
                    @foreach ($allResults as $resultIndex => $result)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">

                            <!-- Пазим името на файла скрито, за да го запишем ако е нужно -->
                            <input type="hidden" name="results[{{ $resultIndex }}][filename]"
                                value="{{ $result['filename'] }}">

                            <div class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
                                <span class="font-semibold text-lg"> Файл: {{ $result['filename'] }}</span>
                                <span class="bg-blue-500 text-xs px-3 py-1 rounded-full uppercase tracking-wider font-bold">
                                    {{ count($result['questions']) }} въпроса
                                </span>
                            </div>

                            <div class="p-6 space-y-6">
                                <!-- Използваме $qIndex за всеки въпрос -->
                                @foreach ($result['questions'] as $qIndex => $q)
                                    <div class="p-5 border rounded-lg bg-gray-50 hover:border-blue-300 transition">

                                        <!-- Пазим типа на въпроса -->
                                        <input type="hidden"
                                            name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][type]"
                                            value="{{ $q['type'] }}">

                                        <div class="flex items-start gap-3">
                                            <input type="number"
                                                name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][number]"
                                                value="{{ $q['number'] ?? $qIndex + 1 }}">
                                            <div class="flex-1">
                                                <!-- ЗАДЪЛЖИТЕЛНО: name атрибут за въпроса -->
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    <!-- Вместо само $q['question'], сложете безопасна проверка с ?? -->
                                                    <textarea name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][question_text]" rows="2"
                                                        style="width: 100%;">{{ $q['question'] ?? ($q['answer'] ?? '') }}</textarea>
                                                </h3>
                                                <span
                                                    class="inline-block mt-1 text-xs font-medium text-gray-500 bg-gray-200 px-2 py-0.5 rounded">
                                                    Тип: {{ $q['type'] }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Опции -->
                                        @if (!empty($q['statements']))
                                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2">
                                                @foreach ($q['statements'] as $stmIndex => $statement)
                                                    <div class="p-2 border rounded bg-black flex items-center gap-2">
                                                        <span
                                                            class="bg-blue-600 text-black uppercase font-bold px-3 py-1 rounded-full text-sm">
                                                            {{ $statement['number'] }}
                                                        </span>
                                                        <input type="text"
                                                            name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][statement][{{ $stmIndex }}][text]"
                                                            class="text-sm text-gray-800 w-full"
                                                            value="{{ $statement['text'] }}">
                                                        <input type="hidden"
                                                            name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][statement][{{ $stmIndex }}][number]"
                                                            value="{{ $statement['number'] }}">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if (!empty($q['options']))
                                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2">
                                                @foreach ($q['options'] as $optIndex => $option)
                                                    <div class="p-2 border rounded bg-black flex items-center gap-2">
                                                        <span
                                                            class="bg-blue-600 text-black uppercase font-bold px-3 py-1 rounded-full text-sm">
                                                            {{ $option['label'] }}
                                                        </span>
                                                        <!-- ЗАДЪЛЖИТЕЛНО: име за текста на опцията -->
                                                        <input type="text"
                                                            name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][options][{{ $optIndex }}][text]"
                                                            class="text-sm text-gray-800 w-full"
                                                            value="{{ $option['text'] }}">
                                                        <input type="hidden"
                                                            name="results[{{ $resultIndex }}][questions][{{ $qIndex }}][options][{{ $optIndex }}][label]"
                                                            value="{{ $option['label'] }}">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif


                                        <!-- Ако има верен отговор или друг тип полета, можеш да ги добавиш тук -->
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div>

                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex justify-between items-center mt-8 bg-white p-6 rounded-xl shadow-sm">
                <input type="submit" value="Съхрани" class="btn btn-primary px-6 py-2 bg-blue-600 text-white rounded">
            </div>
        </form>


    </div>

    <form action="/results" method="get">
        <input type="submit" value="Презареди">

    </form>
@endsection
