<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Извлечени Въпроси</title>
    <!-- Tailwind CSS за бързо и модерно стилизиране -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-md">
        
        <div class="border-b pb-4 mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Извлечени Въпроси от Теста</h1>
            <span class="text-sm text-gray-500">Файл: {{ $filename }}</span>
        </div>

        @if(empty($questions))
            <p class="text-gray-500 italic">Няма намерени въпроси във файла.</p>
        @else
            <div class="space-y-6">
                @foreach($questions as $q)
                    <div class="p-5 border rounded-lg bg-gray-50 hover:border-blue-300 transition">
                        
                        <!-- Заглавие на въпроса -->
                        <div class="flex items-start gap-3">
                            <span class="bg-blue-600 text-white font-bold px-3 py-1 rounded-full text-sm">
                                #{{ $q['number'] ?? $loop->iteration }}
                            </span>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $q['question'] }}
                                </h3>
                                <span class="inline-block mt-1 text-xs font-medium text-gray-500 bg-gray-200 px-2 py-0.5 rounded">
                                    Тип: {{ $q['type'] }}
                                </span>
                            </div>
                        </div>

                        <!-- 1. Твърдения (Ако типът е combination) -->
                        @if(!empty($q['statements']))
                            <div class="mt-4 pl-4 border-l-2 border-indigo-400 space-y-1">
                                <p class="text-xs font-bold text-gray-500 uppercase">Твърдения / Елементи:</p>
                                @foreach($q['statements'] as $statement)
                                    <p class="text-sm text-gray-700">
                                        <span class="font-bold">{{ $statement['number'] }}.</span> {{ $statement['text'] }}
                                    </p>
                                @endforeach
                            </div>
                        @endif

                        <!-- 2. Опции / Варианти за отговор (Ако има такива) -->
                        @if(!empty($q['options']))
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach($q['options'] as $option)
                                    <div class="p-2 border rounded bg-white flex items-center gap-2">
                                        <span class="font-bold text-blue-600 uppercase">{{ $option['label'] }})</span>
                                        <span class="text-sm text-gray-800">{{ $option['text'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- 3. За въпроси за попълване на празно място (fill_blank) -->
                        @if($q['type'] === 'fill_blank')
                            <div class="mt-3">
                                <input type="text" placeholder="Място за вашия отговор..." class="w-full p-2 border rounded text-sm bg-white" disabled>
                            </div>
                        @endif

                        <!-- 4. За въпроси Вярно / Невярно (true_false) -->
                        @if($q['type'] === 'true_false')
                            <div class="mt-3 flex gap-4">
                                <label class="flex items-center gap-1 text-sm"><input type="radio" disabled> Вярно</label>
                                <label class="flex items-center gap-1 text-sm"><input type="radio" disabled> Невярно</label>
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @endif

    </div>
    <form action="/results" method="get">
        @csrf
    <input type="submit" value="Презареди">

    </form>
</body>
</html>