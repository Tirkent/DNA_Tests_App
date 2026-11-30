@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form class="form" action="/contact_submit" method="POST">
        @csrf
        <h1 style="text-align: center;">Свържете се с нас</h1>
        <div class="mb-3">
            <label for="name" class="form-label">Имена</label>
            <input type="text" class="form-control" id="name" placeholder="Твоето име" name="name">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Имейл</label>
            <input type="email" class="form-control" id="email" placeholder="Твоя имейл" name="email">
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Съобщение</label>
            <textarea style="background-color: #22396F" class="form-control" id="message" rows="4" name="message"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" name="submit">Изпрати</button>
    </form>
@endsection
