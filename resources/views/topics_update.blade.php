@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <form class="form" action="/topicsupdate" method="POST" enctype="multipart/form-data">
        @csrf
        <h1>Редактирай тема</h1>

        <div class="flex justify-between items-center mb-8 p-6 rounded-xl shadow-sm">
            <label for="topic">Изберете от коя тема са тестовите въпроси</label>
            <select name="topic" id="topic" class="form-control" required>
                <option value="" disabled selected>-- Изберете тема --</option>
                @foreach ($topics as $topic)
                    <option value="{{ $topic->id }}" data-title="{{ $topic->title }}">
                        {{ $topic->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="number_questions" class="form-label">Брой въпроси:</label>
            <input type="number" step="1" min="0" class="form-control" id="number_questions"
                name="number_questions" value="{{ old('number_questions') }}">
        </div>

        <div>
            <label for="description" class="form-label">Кратко описание:</label>
            <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}">
        </div>

        <div>
            <label for="image" class="form-label">Изображение:</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <small id="current-image-name" class="text-muted"></small>
        </div>

        <div>
            <label for="text_file" class="form-label">Тема:</label>
            <input type="file" class="form-control" id="text_file" name="text_file"
                accept=".docx, application/vnd.openxmlformats-officedocument.wordprocessingml.document">
            <small id="current-doc-name" class="text-muted"></small>
        </div>

        <button type="submit">Запази промените</button>
    </form>

    <script>
        // Превръщаме колекцията $topics в обект, индексиран по id на темата
        const topicsData = @json($topics->keyBy('id'));

        const topicSelect = document.getElementById('topic');
        const numberQuestionsInput = document.getElementById('number_questions');
        const descriptionInput = document.getElementById('description');
        const currentImageName = document.getElementById('current-image-name');
        const currentDocName = document.getElementById('current-doc-name');

        topicSelect.addEventListener('change', function() {
            const selectedTopic = topicsData[this.value];

            if (!selectedTopic) return;

            numberQuestionsInput.value = selectedTopic.number_questions ?? '';
            descriptionInput.value = selectedTopic.description ?? '';

            // Показваме текущите файлове като текст (защото <input type="file"> не може да се попълва программно)
            currentImageName.textContent = selectedTopic.image ?
                `Текущо изображение: ${selectedTopic.image}` :
                '';

            currentDocName.textContent = selectedTopic.text_file ?
                `Текущ файл: ${selectedTopic.text_file}` :
                '';
        });
    </script>
@endsection
