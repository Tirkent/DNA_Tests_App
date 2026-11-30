@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/topiccardsstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <H1>Теми</H1>
    <ul>
        @foreach ($topics as $topic)
            <li>
                <div class="rgb">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="{{ asset($topic->image) }}" class="card-img-top" alt="Lessons Image"
                                    style="border-radius: 4.5rem 4.5rem 0rem 0rem; height:250px ">
                                <div class="card-body">
                                    <h5 class="card-title"> {{ $topic['title'] }}</h5>
                                </div>
                            </div>

                            <div class="flip-card-back">
                                <h1>ПРОЧЕТИ</h1>
                                <div class="card-body">

                                    <p class="card-text" style="margin-bottom: 1%;"> Брой въпроси за разписване:
                                        {{ $topic['number_questions'] }}</p>
                                    <p class="card-text"style="margin-bottom: 1%;">Брой на типове въпроси: 4</p>
                                    <p class="card-text"style="margin-bottom: 1%;">Общ брой на въпроси за тест:
                                        {{ $countQuestions = DB::table('topics')->join('questions', 'topic_id', '=', 'topics.id')->where('topics.id', '=', $topic['id'])->count('topics.id') }}
                                    </p>
                                    <!--<p class="card-text" style="margin-bottom: 5%;">
                                                                                                                            {{ $topic['description'] }}</p>-->
                                    <div>

                                        <a href="{{ url('/displaying_dbtest/' . urlencode($topic['title'])) }}"> <button
                                                type="submit">
                                                Отиди на тест
                                                <!-- "{{ $topic['title'] }}"-->

                                            </button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
