<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <!-- Bootstrab-->
    <link rel="icon" type="image/png" href="{{ asset('storage/uploads/images/dna.png') }}?v=3">
    <title>
        DNA</title>

</head>

<body>

    <header>
        @auth
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <a class="navbar-brand">ДНК <i class="fa-sharp-duotone fa-solid fa-dna fa-flip"
                        style="--fa-primary-color: rgb(51, 26, 123); --fa-secondary-color: rgb(183, 158, 255); --fa-secondary-opacity: 1;"></i></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                    aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item active">
                            <a class="nav-link" style="color: #FCF1D0;" href="/">Начало </a>
                        </li>

                        <li class="nav-item dropdown" style="color: #FCF1D0;">
                            <a class="nav-link dropdown-toggle" style="color: #FCF1D0;" href="#"
                                id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                Учи
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <a class="dropdown-item" href="/topic_display">Всички теми</a>
                                <a class="dropdown-item" href="/flashcards">Списък с термини</a>

                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="color: #FCF1D0;" href="/contacts">Контакти</a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item dropdown" style="color: #FCF1D0;">
                                <a class="nav-link dropdown-toggle" style="color: #FCF1D0;" href="#"
                                    id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    Добави
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                    <a class="dropdown-item" href="/topics">Теми</a>
                                    <a class="dropdown-item" href="/tests">Тестове</a>
                                    <a class="dropdown-item" href="/addflashcards">Термини</a>
                                </div>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" style="color: #FCF1D0;" href="#"
                                    id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    Редактирай
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                    <a class="dropdown-item" href="/topics_update">Теми</a>
                                    <a class="dropdown-item" href="{{ route('update_tests.list') }}">Тестове</a>
                                    <a class="dropdown-item" href="#">Термини</a>
                                </div>
                            <li class="nav-item">
                                <a class="nav-link" style="color: #FCF1D0;"href="/models">Модели</a>
                            </li>
                            </li>
                        @endif
                    </ul>
                </div>
                <div class="nav-link">
                    @php
                        $user = Auth::user();
                    @endphp
                    <div style="display: flex;">
                        <p style="margin-top:10px; ">{{ $user['username'] }}</p>

                    </div>
                    <a href="/user">
                        <button class="img_button"
                            style=" border-radius: 50%; width: 50px; height:50px;overflow: hidden; padding:0%!important;cursor: pointer; ">
                            <img style="width: 3rem; height:3rem; object-fit: cover;display: block; "
                                src="{{ $user['user_image'] }}" alt=""></button>
                    </a>
                    <form action="/logout" method="POST">
                        @csrf
                        <button class="logout" style="width: 50px; height:50px; border-radius: 50%">
                            <i class="fa-solid fa-right-from-bracket logout-icon"></i>
                        </button>
                    </form>

                </div>
            </nav>


        </header>
        <main>
            @yield('content')
        </main>

        <header>
        @elseguest
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <a class="navbar-brand">ДНК</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                    aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item active">
                            <a class="nav-link" style="color: #FCF1D0;" href="/">Начало</span></a>
                        </li>
                        <li class="nav-item">
                            <a style="color: #FCF1D0;" class="nav-link" href="#">Теми</a>
                        </li>
                        <li class="nav-item">
                            <a style="color: #FCF1D0;" class="nav-link" href="/contacts">Контакти</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <a style="color: #FCF1D0; background-color:#22396F" href="/login"><button
                            style="color: #FCF1D0;">Вход</button></a>
                    <a style="color: #FCF1D0; background-color:#22396F" href="/registration"><button
                            style="color: #FCF1D0;">Регистрация</button></a>
                </div>
            </nav>
        </header>
        <main>
            @yield('content')
        </main>


    @endauth
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
</body>

</html>
