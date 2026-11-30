@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">
    <div class="homecontainer">
        <article class="postcard dark blue">
            <a class="postcard__img_link" href="#">
                <img class="postcard__img" src="https://media4.giphy.com/media/k2VKaO9QITTLVxtWa1/source.gif"
                    alt="Image Title" />
                <style>
                    .postcard__img {

                        /* Задайте размер на изображението */
                        height: auto;
                        transform: rotate(90deg);

                    }

                    /* Опционално: Ефект при задържане на мишката */
                </style>
            </a>
            <div class="postcard__text">
                <h1 class="postcard__title blue"><a href="#">Учи по-бързо и лесно!</a></h1>
                <div class="postcard__subtitle small">
                    <time datetime="2020-05-25 12:00:00">
                        <i class="fas fa-calendar-alt mr-2"></i><?php
                        // Задаване на текущата дата във формат ден/месец/година
                        echo '   ' . date('d/m/Y') . 'г.';
                        ?>
                    </time>
                </div>
                <div class="postcard__bar"></div>
                <div class="postcard__preview-txt">Учи по-ефективно с интерактивни тестове, дигитални флашкарти и визуални
                    статистики на твоя напредък – всичко необходимо за успешната подготовка на ученици и кандидат-студенти.
                </div>

            </div>

        </article>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
@endsection
