@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <?php
    $topics = \Illuminate\Support\Facades\DB::table('topics')->select('title')->get();
    ?>
    <form class="form" action="/flashcards_add" method="post">
        @csrf
        <!-- Контейнер, в който ще се съдържат всички блокове с термини -->
        <div id="fields-container">
            <div class="flex justify-between items-center mb-8  p-6 rounded-xl shadow-sm">
                <label for="topic">Изберете тема за флаш картите:</label>
                <select name="topic" id="topic" class="form-control border-gray-300 rounded-lg p-2" required>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic->title }}">{{ $topic->title }}</option>
                    @endforeach
                </select>
            </div>
            <!-- Първоначален блок с полета (сложихме му клас за лесно хващане) -->
            <div class="term-row">

                <div>
                    <label>Термин</label>
                    <input name="term[]" type="text">
                </div>
                <div>
                    <label>Описание</label>
                    <textarea rows="4" name="description[]"></textarea>
                </div>
            </div>
        </div>
        <!-- Бутон за добавяне на нов ред -->
        <button type="button" id="add-more-btn" onclick="duplicate()">+</button>
        <br><br>

        <button type="submit">Запази всички</button>
    </form>
    <script src="{{ asset('js/terms.js') }}"></script>
@endsection
