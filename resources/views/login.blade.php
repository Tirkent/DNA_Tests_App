@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <form class="form" action="/login" method="POST">
        @csrf
        <div>
            <h1>Вход</h1>
            <label for="email">Имейл</label>
            <input name="email" type="email">
            <label for="loginpassword">Парола</label>
            <input name="loginpassword" type="password">
            <button type="submit">Вход</button>
        </div>


    </form>
@endsection
