@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <?php
    $topics = \Illuminate\Support\Facades\DB::table('topics')->select('title')->get();
    ?>
    <div class="form">



        <form class="form" action="/saveAnswer" method="POST">
            @csrf
            <div>
                <div>
                    <h1>Преглед на отговори за файл: {{ $filename ?? '' }}</h1>
                    <p>Редакция и запис на отговорите</p>
                </div>
            </div>
            <!-- Скрито поле за името на файла -->
            <input type="hidden" name="results[0][filename]" value="{{ $filename ?? 'unknown_file' }}">

            <div class="flex justify-between items-center mb-8 bg-white p-6 rounded-xl shadow-sm">
                <label for="topic" class="font-medium text-gray-700">Изберете тема за отговорите:</label>
                <select name="topic" id="topic" class="form-control border-gray-300 rounded-lg p-2" required>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic->title }}">{{ $topic->title }}</option>
                    @endforeach
                </select>
            </div>

            @if (empty($answers))
                <div>
                    <p>Няма намерени отговори във файла.</p>
                </div>
            @else
                <div>
                    <div>
                        <span>Файл: {{ $filename ?? '' }}</span>
                        <span>
                            {{ count($answers) }} отговора
                        </span>
                    </div>

                    <div>
                        @foreach ($answers as $qIndex => $q)
                            <div>

                                <!-- СКРИТО ПОЛЕ ЗА ТИПА -->
                                <input type="hidden" name="results[0][answers][{{ $qIndex }}][type]"
                                    value="{{ $q['type'] ?? 'multiple_choice' }}">

                                <!-- РЕДАКТИРУЕМ НОМЕР НА ВЪПРОСА -->
                                <div>
                                    <strong style="color: #000000; font-size: 15px;">НОМЕР НА ЗАДАЧА:</strong>
                                    <input type="number" name="results[0][answers][{{ $qIndex }}][number]"
                                        value="{{ $q['number'] ?? $qIndex + 1 }}" required />
                                </div>

                                <!-- РЕДАКТИРУЕМ ОТГОВОР -->
                                <div>
                                    <label>Отговор:</label>
                                    <textarea name="results[0][answers][{{ $qIndex }}][answer]" rows="1" placeholder="Въведете отговор...">{{ is_array($q['answer'] ?? '') ? implode(', ', $q['answer']) : $q['answer'] ?? '' }}</textarea>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span
                                            class="inline-block text-xs font-medium text-gray-600 bg-gray-200 px-2 py-0.5 rounded">
                                            Тип: {{ $q['type'] ?? 'неизвестен' }}
                                        </span>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <input type="submit" value="Съхрани отговорите">
            </div>
        </form>

        <div>
            <form action="/all_results_answer" method="GET">
                <input type="submit" value="Презареди">
            </form>
        </div>

    </div>
@endsection
