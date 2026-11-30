@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <form action="{{ url('/test_extraction') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h1>Качете тестовите въпроси</h1>

        <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>

        <input type="submit" value="Качи">
    </form>

    <form action="{{ url('/answer_extraction') }}" method="post" enctype="multipart/form-data">
        @csrf
        <h1>
            Качи отговорите от теста
        </h1>
        <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
        <input type="submit" value="Качи">
    </form>
@endsection
