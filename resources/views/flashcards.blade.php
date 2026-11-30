@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/flashcardstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <?php
    $topics = \Illuminate\Support\Facades\DB::table('topics')->select('title')->get();
    ?>
    <div class="form">
        <h1>Флаш карти</h1>
        <div class="flex justify-between items-center mb-8  p-6 rounded-xl shadow-sm">
            <label for="topic">Изберете тема за флаш картите:</label>
            <select name="topic" id="topic" class="form-control border-gray-300 rounded-lg p-2" required>
                @foreach ($topics as $topic)
                    <option value="{{ $topic->title }}">{{ $topic->title }}</option>
                @endforeach
            </select>
        </div>
        <ul class="ul">
            @foreach ($flashCards as $flashCard)
                <li>
                    <div class="rgb">
                        <div class="flip-card">
                            <div class="flip-card-inner">
                                <div class="flip-card-front">
                                    <div class="card-body">
                                        <h5 class="card-title"> {{ $flashCard['term'] }}</h5>
                                    </div>
                                </div>
                                <div class="flip-card-back">
                                    <div class="card-body">
                                        <p class="card-text" style="margin-bottom: 5%;">
                                            {{ $flashCard['description'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
    <script>
        document.querySelectorAll('.flip-card').forEach(card => {
            card.addEventListener('click', function() {
                this.classList.toggle('is-flipped');
            });
        });
    </script>
@endsection
