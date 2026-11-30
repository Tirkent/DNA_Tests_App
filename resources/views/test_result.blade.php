@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-4">Резултат от теста</h1>

        <div class="p-4 mb-6 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-lg">Вие отговорихте вярно на <strong>{{ $score }}</strong> от
                <strong>{{ $totalQuestions }}</strong> въпроса в рамките на <strong>{{ $quizTimer }} секунди</strong>.
                Успех за темата <strong>{{ $successRate }}%</strong>. Средно време на въпрос
                <strong>{{ round($avgTimePerQuestion, 2) }}</strong>
            </p>
        </div>

        <div class="space-y-4">
            @foreach ($resultsDetails as $index => $res)
                <div
                    class="p-4 border rounded-lg {{ $res['is_correct'] ? 'bg-green-50 border-green-300' : 'bg-red-50 border-red-300' }}">
                    <p class="font-semibold text-gray-900">{{ $res['number_question'] }}. {{ $res['question'] }}</p>
                    <p class="text-sm mt-1">Вашият отговор: <span class="font-bold">{{ $res['user_answer'] }}</span></p>

                    @if (!$res['is_correct'])
                        {{-- Тук сменяме от correct_answer на answer --}}
                        <p class="text-sm text-green-700 mt-1">Верен отговор: <span
                                class="font-bold">{{ $res['answer'] }}</span></p>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            <a href="{{ url()->previous() }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Обратно
                към теста</a>
        </div>
    </div>
@endsection
