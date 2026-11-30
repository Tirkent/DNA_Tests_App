@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <form class="form" action="/register" method="POST">
        @csrf
        <div>
            <h1>Регистрация</h1>
            <label for="name">Три имена</label>
            <input name="name" type="text" placeholder="Въведете три имена:">
            <label for="username">Потребителско име</label>
            <input name="username" type="text" placeholder="Въведете потребителско име:">
            <label for="email">Имейл</label>
            <input name="email" type="text" placeholder="Въведете имейл адрес:">
            <label for="password">Парола</label>
            <input name="password" type="password" placeholder="Измислите силна парола:">
            <label for="repeatpassword">Повтори парола</label>
            <input name="repeatpassword" type="Password" placeholder="Повторете паролата си:">
            <div class="radio">
                <div style="display: flex">
                    <input id="role_student" name="role_type" type="radio" value="0" checked>
                    <label for="role_student">Ученик</label>
                </div>
                <div style="display: flex">
                    <input id="role_admin" name="role_type" type="radio">
                    <label for="role_admin" value="1">Администратор</label>
                </div>
            </div>
            <button type="submit">Регистрирай се</button>
        </div>
    </form>
@endsection
