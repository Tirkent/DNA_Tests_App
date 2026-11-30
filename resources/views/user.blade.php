@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">

    <div class="container">
        <form class="container" action='update_user' method="post" enctype="multipart/form-data">
            <div class="form1">
                @csrf
                <h1>МОЯТ ПРОФИЛ</h1>
                <label for="name">Три имена</label>
                <input name="name" type="text" value="{{ $user['name'] }}">
                <label for="username">Потребителско име</label>
                <input name="username" type="text" value="{{ $user['username'] }}">
                <label for="email">Имейл</label>
                <input name="email" type="text"value="{{ $user['email'] }}">
                <button type="submit">Запази промените</button>
            </div>
            <div>
                <div class="form2">
                    <h1>Статус</h1>
                    <div class="profile-status-wrapper">
                        <input name="user_image" type="file" id="upload-profile-image" accept="image/*"
                            style="display: none;" onchange="previewImage(event)">

                        <!-- Видима профилна снимка със строги стилове за размери и центриране -->
                        <img id="imageprofill" alt="Профилна снимка" src="{{ $user['user_image'] }}">
                        <!-- Диаграма -->
                        <div id="canva"
                            onclick="document.getElementById('upload-profile-image').click(); return false;">
                            <canvas id="successChart"></canvas>
                        </div>
                    </div>
                    <p>Общ резултат до момента на обучението за всички теми <span>{{ $avgstats }}%</span></p>
                </div>
                <div class="form2">
                    <h3>Правени спрямо ненаправени теми</h3>
                    <canvas id="topicsBarChart"></canvas>
                </div>
            </div>
        </form>
    </div>
    </div>
    <div class="form">
        <div class="predictcard">
            <div class="card-header">Прогнози за изпит по теми</div>
            <div class="card-body">
                @if (isset($predictions) && count($predictions) > 0)
                    @foreach ($predictions as $topicId => $data)
                        <div class="border-bottom pb-3 mb-3">
                            <p><strong>Тема ID:</strong> {{ $topicId }}</p>
                            <p>Успеваемост до момента: {{ round($data['stats']->success_rate * 100, 1) }}%</p>

                            @if (isset($data['prediction']))
                                {{-- Проверяваме дали прогнозата е 80% или повече --}}
                                @if ($data['prediction'] >= 80)
                                    <h4 style="color: green;">
                                        Прогноза: <strong>Ще го минеш!</strong>
                                        <!-- <span class="text-muted fs-6">({{ $data['prediction'] }}%)</span> -->
                                    </h4>
                                @else
                                    <h4 style="color: red;">
                                        Прогноза: <strong>Няма да го минеш</strong> (реши още тестове)
                                        <!-- <span class="text-muted fs-6">({{ $data['prediction'] }}%)</span>-->
                                    </h4>
                                @endif
                            @else
                                <p class="text-danger">Генерирането на прогноза за тази тема не успя.</p>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Все още нямаш достатъчно данни от решени тестове, за да изготвим прогнози.</p>
                @endif
            </div>
        </div>
    </div>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Взимаме данните от PHP и ги предаваме на JavaScript безопасно с json_encode
        const correctAnswers = {{ json_encode($sumstats) }};
        const wrongAnswers = {{ json_encode($wrongstats) }};

        const ctx = document.getElementById('successChart').getContext('2d');

        const successChart = new Chart(ctx, {
            type: 'doughnut', // Може да бъде и 'doughnut' за кръгова с дупка в средата
            data: {
                labels: ['Верни отговори', 'Грешни отговори'],
                datasets: [{
                    data: [correctAnswers, wrongAnswers],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)', // Зелено за верни
                        'rgba(220, 53, 69, 0.7)' // Червено за грешни
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 1,
                    cutout: '75%'
                }]
            },

            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false // Скриваме вградената легенда, за да не измества центъра
                    },
                    title: {
                        display: true,
                        text: 'Статистика на отговорите'
                    }
                }
            }

        });

        //barchart
        const completedTopics = {{ json_encode($completedTopicsCount) }};
        const uncompletedTopics = {{ json_encode($uncompletedTopicsCount) }};

        const barCtx = document.getElementById('topicsBarChart').getContext('2d');

        const topicsBarChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Направени теми', 'Ненаправени теми'],
                datasets: [{
                    label: 'Брой теми',
                    data: [completedTopics, uncompletedTopics],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)', // Зелено за направени
                        'rgba(108, 117, 125, 0.7)' // Сиво за ненаправени
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(108, 117, 125, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1 // Показва цели числа (1, 2, 3...), а не дробни теми
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Статус на темите'
                    }
                }
            }
        });
    </script>
    <script src="{{ asset('js/test.js') }}"></script>

@endsection
