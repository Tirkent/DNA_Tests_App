@extends('layouts.app')
@section('content')
    <title>Сравнение на ML алгоритми</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/questionformstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chart.css') }}">

    <link rel="stylesheet" href="{{ asset('css/generalstyle.css') }}">


    <h1>Сравнение на алгоритми за класификация</h1>

    <div class="grid">
        <!-- 1. Крива на грешката (Loss Curve) -->
        <div class="card">
            <h2>1. Крива на грешката (Neural Network Loss)</h2>
            <canvas id="lossChart"></canvas>
        </div>

        <!-- 2. Сравнение на метриките -->
        <div class="card">
            <h2>2. Метрики по алгоритми (%)</h2>
            <canvas id="metricsChart"></canvas>
        </div>

        <!-- 3. Параметри / тегла / важност на признаците -->
        <div class="card">
            <h2>3. Тегла / Важност на признаците</h2>
            <canvas id="paramsChart"></canvas>
        </div>
    </div>

    <!-- Обобщаваща таблица -->
    <div class="card">
        <h2>Обобщение на резултатите</h2>
        <table>
            <thead>
                <tr>
                    <th>Алгоритъм</th>
                    <th>Accuracy (%)</th>
                    <th>Precision (%)</th>
                    <th>Recall (%)</th>
                    <th>F1-score (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['models'] as $name => $info)
                    <tr>
                        <td><strong>{{ $name }}</strong></td>
                        <td>{{ $info['metrics']['accuracy'] }}%</td>
                        <td>{{ $info['metrics']['precision'] }}%</td>
                        <td>{{ $info['metrics']['recall'] }}%</td>
                        <td>{{ $info['metrics']['f1'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        const mlData = @json($data);

        // 1. Крива на грешката
        new Chart(document.getElementById('lossChart'), {
            type: 'line',
            data: {
                labels: mlData.nn_epochs,
                datasets: [{
                    label: 'Loss (грешка)',
                    data: mlData.nn_loss_history,
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.15)',
                    tension: 0.3,
                    fill: true,
                    pointRadius: 1.5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e2e8f0'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#cbd5e1'
                        },
                        title: {
                            display: true,
                            text: 'Епоха',
                            color: '#cbd5e1'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#cbd5e1'
                        },
                        title: {
                            display: true,
                            text: 'Loss',
                            color: '#cbd5e1'
                        }
                    }
                }
            }
        });

        // 2. Сравнение на метриките
        const modelNames = Object.keys(mlData.models);
        const metricKeys = ['accuracy', 'precision', 'recall', 'f1'];
        const metricLabels = ['Accuracy', 'Precision', 'Recall', 'F1-score'];
        const palette = ['#38bdf8', '#4ade80', '#facc15', '#f472b6'];

        new Chart(document.getElementById('metricsChart'), {
            type: 'bar',
            data: {
                labels: modelNames,
                datasets: metricKeys.map((key, idx) => ({
                    label: metricLabels[idx],
                    data: modelNames.map(m => mlData.models[m].metrics[key]),
                    backgroundColor: palette[idx]
                }))
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e2e8f0'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#cbd5e1'
                        }
                    },
                    y: {
                        min: 0,
                        max: 100,
                        ticks: {
                            color: '#cbd5e1'
                        }
                    }
                }
            }
        });

        // 3. Сравнение на параметрите / теглата на признаците
        new Chart(document.getElementById('paramsChart'), {
            type: 'bar',
            data: {
                labels: mlData.features,
                datasets: modelNames.map((m, idx) => ({
                    label: m,
                    data: mlData.models[m].weights_or_importance,
                    backgroundColor: palette[idx]
                }))
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e2e8f0'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#cbd5e1'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#cbd5e1'
                        }
                    }
                }
            }
        });
    </script>
@endsection
