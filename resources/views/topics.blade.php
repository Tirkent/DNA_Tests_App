@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <form class="form" action="/topicsadd" method="POST" enctype="multipart/form-data">
        @csrf
        <h3>Добави тема</h3>
        <div>
            <label for="title" class="form-label">Заглавие:</label>
            <input type="text" class="form-control" id="title" name="title">
        </div>
        <div>
            <label for="price" class="form-label">Брой въпроси:</label>
            <input type="number" step="0.01" class="form-control" id="number_questions" name="number_questions">
        </div>
        <div">
            <label for="description" class="form-label">Кратко описание:</label>
            <input type="text" class="form-control" id="description" name="description">
            </div>
            <div>
                <label for="image" class="form-label">Изображение:</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
            <div>
                <label for="text_file" class="form-label">Тема:</label>
                <input type="file" class="form-control" id="text_file" name="text_file"
                    accept=".docx, application/vnd.openxmlformats-officedocument.wordprocessingml.document">
            </div>
            <button type="submit">Добави</button>
    </form>
@endsection
