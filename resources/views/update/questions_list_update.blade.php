@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <div class="form">
        <h1>Списък с теми за редактиране</h1>

        <ul>
            @if (isset($topics) && count($topics) > 0)
                @foreach ($topics as $topic)
                    <li>
                        {{-- Използваме обектен синтаксис с стрелка -> --}}
                        <a href="{{ url('/displaying_dbtest_update/' . urlencode($topic->title ?? $topic->name)) }}">
                            {{ $topic->title ?? $topic->name }}
                        </a>
                    </li>
                @endforeach
            @else
                <li>Няма намерени теми.</li>
            @endif
        </ul>
    </div>
@endsection
