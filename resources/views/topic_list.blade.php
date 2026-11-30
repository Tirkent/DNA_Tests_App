@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <div class="form">
        <ul>
            @foreach ($topics as $topic)
                <li>
                    <a href="{{ url('/displaying_dbtest/' . urlencode($topic['title'])) }}">
                        {{ $topic['title'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
