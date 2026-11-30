@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form id="quiz-form" action="/take_test" method="post">
        @csrf
        <script src="{{ asset('js/test.js') }}"></script>
        <h1>Тестови въпроси от тема: <strong>{{ $questions->first()['title'] ?? 'Няма намерена тема' }}</strong></h1>

        <div class="form">

            @if ($questions->isEmpty())
                <p class="text-gray-500 italic">Няма намерени въпроси във файла.</p>
            @else
                <!-- Таймер за времето на теста -->
                <div class="alert alert-info mb-4">
                    Време за работа: <span id="stopwatch" class="font-weight-bold" style="font-size: 1.2rem;">00:00</span>
                </div>
                <input type="hidden" name="elapsed_time" id="elapsed_time_input" value="0">

                <!-- НАВИГАЦИЯ ЗА ТАБОВЕТЕ (БУТОНИ) -->
                <div class="flex border-b mb-6 space-x-2 overflow-x-auto">
                    <button type="button" class="tab-btn px-4 py-2 font-semibold border-b-2 border-blue-600 text-blue-600"
                        onclick="switchTab('all', this)">Всички</button>

                    <!-- Заменете 'multiple' с точния текст на типа от базата данни, напр. 'single', 'multiple_choice' и т.н. -->
                    <button type="button"
                        class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                        onclick="switchTab('single', this)">С една опция</button>
                    <button type="button"
                        class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                        onclick="switchTab('multiple', this)">С множество опции</button>
                    <button type="button"
                        class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                        onclick="switchTab('fill_blank', this)">Попълване</button>
                    <button type="button"
                        class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                        onclick="switchTab('true_false', this)">Вярно / Невярно</button>

                </div>

                <div>
                    @foreach ($questions as $q)
                        <!-- Добавяме атрибут data-type според типа на въпроса за лесно филтриране -->
                        <div class="question-card p-5 border rounded-lg bg-gray-50 hover:border-blue-300 transition"
                            data-type="{{ $q['type'] }}">

                            <!-- Заглавие на въпроса -->
                            <div class="flex items-start gap-3">
                                <span class="bg-blue-600 text-black font-bold px-3 py-1 rounded-full text-sm">
                                    Въпрос {{ $q['number_question'] ?? $loop->iteration }}
                                </span>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $q['question_text'] }}
                                    </h3>
                                    <span
                                        class="inline-block mt-1 text-xs font-medium text-gray-500 bg-gray-200 px-2 py-0.5 rounded">
                                        Тип: {{ $q['type'] }}
                                    </span>
                                </div>
                            </div>

                            @php
                                $rawOptions = $q['options'] ?? null;
                                $options = is_string($rawOptions) ? json_decode($rawOptions, true) : $rawOptions;
                                if (is_string($options)) {
                                    $options = json_decode($options, true);
                                }
                                if (!is_array($options)) {
                                    $options = [];
                                }
                            @endphp
                            <!-- 1. ТЪРДЕНИЯ (Statements) -->
                            @php
                                $rawStatements = $q['statement'] ?? null;
                                $statements = is_string($rawStatements)
                                    ? json_decode($rawStatements, true)
                                    : $rawStatements;
                                if (is_string($statements)) {
                                    $statements = json_decode($statements, true);
                                }
                                if (!is_array($statements)) {
                                    $statements = [];
                                }
                            @endphp

                            @if (!empty($statements))
                                <div class="mt-4 space-y-2 bg-gray-100 p-3 rounded-lg">
                                    @foreach ($statements as $statement)
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="font-bold text-blue-600">{{ $statement['number'] ?? $loop->iteration }}.</span>
                                            <span class="text-sm text-gray-800">{{ $statement['text'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- 2. Опции / Варианти за отговор -->
                            @if (!empty($options))
                                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2">
                                    @foreach ($options as $option)
                                        <div onclick="changeColorByClick(this)" name="select"
                                            class="answer-option  border rounded bg-white cursor-pointer"
                                            style="color:#191970; display:flex">
                                            <input type="radio" name="answers[{{ $q['id'] }}]"
                                                value="{{ $option['label'] ?? '' }}">
                                            <span
                                                class="font-bold text-blue-600 uppercase">{{ $option['label'] ?? '' }}.</span>
                                            <span class="text-sm text-gray-800">{{ $option['text'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- 3. За въпроси за попълване на празно място (fill_blank) -->
                            @if ($q['type'] === 'fill_blank')
                                <div class="mt-3">
                                    <input type="text" name="answers[{{ $q['id'] }}]"
                                        class="w-full p-2 border rounded text-sm bg-white"
                                        placeholder="Въведете отговор тук...">
                                </div>
                            @endif

                            <!-- 4. За въпроси Вярно / Невярно (true_false) -->
                            @if ($q['type'] === 'true_false')
                                <div class="mt-3 flex gap-4">
                                    <div onclick="changeColorByClick(this)" style="color:#191970; display:flex"
                                        name="select" class="answer-option  border rounded bg-white  cursor-pointer">
                                        <label class="flex items-center gap-1 text-sm cursor-pointer">
                                            <input type="radio" name="answers[{{ $q['id'] }}]" value="да"> Вярно
                                        </label>
                                    </div>
                                    <div onclick="changeColorByClick(this)" style="color:#191970; display:flex"
                                        name="select" class="answer-option  border rounded bg-white  cursor-pointer">
                                        <label class="flex items-center gap-1 text-sm cursor-pointer">
                                            <input type="radio" name="answers[{{ $q['id'] }}]" value="не">
                                            Невярно
                                        </label>
                                    </div>
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="max-w-4xl mx-auto mt-4">
            <input type="submit" id="submit-btn" value="Провери"
                class="w-full bg-green-600 text-white p-3 rounded cursor-pointer font-bold">
        </div>
    </form>

    <script>
        // --- ТАЙМЕР ---
        let secondsElapsed = 0;
        const stopwatchSpan = document.getElementById("stopwatch");
        const elapsedInput = document.getElementById("elapsed_time_input");
        const quizForm = document.getElementById("quiz-form");

        const timerInterval = setInterval(function() {
            secondsElapsed++;
            const minutes = Math.floor(secondsElapsed / 60);
            const seconds = secondsElapsed % 60;
            stopwatchSpan.innerHTML = (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") +
                seconds;
            elapsedInput.value = secondsElapsed;
        }, 1000);

        quizForm.addEventListener("submit", function() {
            clearInterval(timerInterval);
        });

        // --- ЛОГИКА ЗА ПРЕВКЛЮЧВАНЕ НА ТАБОВЕТЕ (Без AJAX) ---
        function switchTab(type, clickedButton) {
            const cards = document.querySelectorAll('.question-card');

            cards.forEach(card => {
                const cardType = card.getAttribute('data-type').toLowerCase();

                if (type === 'all') {
                    card.style.display = 'block';
                } else if (type === 'multiple' && (cardType.includes('multiple') || cardType.includes('много') ||
                        cardType.includes('combination'))) {
                    card.style.display = 'block';
                } else if (type === 'single' && (cardType.includes('single') || cardType.includes('една') ||
                        cardType.includes('radio'))) {
                    card.style.display = 'block';
                } else if (type === 'true_false' && (cardType.includes('true') || cardType.includes('false') ||
                        cardType.includes('вярно'))) {
                    card.style.display = 'block';
                } else if (type === 'fill_blank' && (cardType.includes('fill') || cardType.includes('blank') ||
                        cardType.includes('попълн'))) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            // Промяна на активния цвят на бутоните
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => {
                btn.classList.remove('border-blue-600', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-600');
            });

            clickedButton.classList.remove('border-transparent', 'text-gray-600');
            clickedButton.classList.add('border-blue-600', 'text-blue-600');
        }
    </script>
@endsection
