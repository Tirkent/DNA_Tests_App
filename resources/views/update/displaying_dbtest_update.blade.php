@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <div class="form" style="justify-content: center">
        <h1 class="text-2xl font-bold mb-4">Тестови въпроси
        </h1>
        <div class="flex border-b mb-6 space-x-2 overflow-x-auto"
            style="margin-bottom:4%; display:flex; justify-content:center">
            <button type="button" class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                onclick="switchTab('single', this)">С една опция</button>
            <button type="button" class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                onclick="switchTab('multiple', this)">С множество опции</button>
            <button type="button" class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                onclick="switchTab('fill_blank', this)">Попълване</button>
            <button type="button" class="tab-btn px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent"
                onclick="switchTab('true_false', this)">Вярно / Невярно</button>
        </div>
    </div>

    @if (empty($questions))
        <p class="text-gray-500 italic">Няма намерени въпроси.</p>
    @else
        <!-- ЕДНА обща навигация за табовете преди формата/цикъла -->


        <form class="form" action="{{ route('update_tests.edit') }}" method="POST"
            onsubmit="return confirm('Сигурни ли сте, че искате да запазите промените и да изтриете маркираните въпроси?');">
            @csrf

            @foreach ($questions as $q)
                @php
                    $qId = $q['id'];
                    $qType = is_array($q) ? $q['type'] ?? '' : $q->type ?? '';
                @endphp

                <!-- Карта на въпроса с нужните клас и data-type -->
                <div class="question-card mb-6 p-4 border rounded" data-type="{{ $qType }}">
                    <div class="delete_checkbox">
                        <input type="checkbox" name="delete_ids[]" value="{{ $qId }}" id="del_{{ $qId }}">
                        <label for="del_{{ $qId }}">Маркирай за изтриване</label>
                    </div>

                    <div>
                        <div class="number">
                            <label for="num_{{ $qId }}">№:</label>
                            <input id="num_{{ $qId }}" name="questions[{{ $qId }}][number_question]"
                                type="text" value="{{ $q['number_question'] ?? $loop->iteration }}">
                        </div>

                        <div>
                            <textarea name="questions[{{ $qId }}][question_text]" rows="3">{{ $q['question_text'] }}</textarea>
                            <span
                                class="inline-block mt-1 text-xs font-medium text-gray-500 bg-gray-200 px-2 py-0.5 rounded">
                                Тип: {{ $qType }}
                            </span>
                        </div>
                    </div>

                    @if (!empty($q['statements']))
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">Твърдения / Елементи:</p>
                            @foreach ($q['statements'] as $stKey => $statement)
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm">{{ $statement['number'] }}.</span>
                                    <input type="text"
                                        name="questions[{{ $qId }}][statements][{{ $stKey }}][text]"
                                        value="{{ $statement['text'] }}"
                                        class="form-control w-full border rounded p-1 text-sm">
                                    <input type="hidden"
                                        name="questions[{{ $qId }}][statements][{{ $stKey }}][number]"
                                        value="{{ $statement['number'] }}">
                                </div>
                            @endforeach
                        </div>
                    @endif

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

                    @if (!empty($options))
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach ($options as $optKey => $option)
                                <div class="p-2 border rounded bg-white flex items-center gap-2">
                                    <span class="font-bold text-blue-600 uppercase">
                                        {{ $option['label'] ?? '' }}.
                                    </span>
                                    <input type="text"
                                        name="questions[{{ $qId }}][options][{{ $optKey }}][text]"
                                        value="{{ $option['text'] ?? '' }}"
                                        class="form-control w-full border rounded p-1 text-sm">
                                    <input type="hidden"
                                        name="questions[{{ $qId }}][options][{{ $optKey }}][label]"
                                        value="{{ $option['label'] ?? '' }}">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-sm mt-2">Няма налични опции за този въпрос.</p>
                    @endif
                </div>
            @endforeach

            <div class="mt-6 flex justify-end">
                <button type="submit" class="text-black px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Запази всички промени
                </button>
            </div>
        </form>
    @endif

    <script>
        function switchTab(type, clickedButton) {
            const cards = document.querySelectorAll('.question-card');

            cards.forEach(card => {
                const cardType = (card.getAttribute('data-type') || '').toLowerCase();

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

            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => {
                btn.classList.remove('border-blue-600', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-600');
            });

            if (clickedButton) {
                clickedButton.classList.remove('border-transparent', 'text-gray-600');
                clickedButton.classList.add('border-blue-600', 'text-blue-600');
            }
        }
    </script>
@endsection
