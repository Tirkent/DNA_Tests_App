<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class MlComparisonController extends Controller
{
    public function index()
    {
        $path = storage_path('app/ml_models/model_comparison.json');

        $data = File::exists($path)
            ? json_decode(File::get($path), true)
            : [
                'nn_epochs' => range(1, 10),
                'nn_loss_history' => [0.69, 0.64, 0.59, 0.55, 0.51, 0.48, 0.45, 0.43, 0.41, 0.39],
                'features' => ['success_rate', 'avg_time_per_question', 'max_attempts'],
                'models' => [
                    'Neural Network (PyTorch)' => [
                        'metrics' => ['accuracy' => 75.0, 'precision' => 72.0, 'recall' => 80.0, 'f1' => 75.8],
                        'weights_or_importance' => [0.85, 0.40, 0.25],
                    ],
                    'Logistic Regression' => [
                        'metrics' => ['accuracy' => 78.0, 'precision' => 76.0, 'recall' => 79.0, 'f1' => 77.5],
                        'weights_or_importance' => [0.6706, 0.7773, 0.0],
                    ],
                    'Random Forest' => [
                        'metrics' => ['accuracy' => 82.0, 'precision' => 81.0, 'recall' => 83.0, 'f1' => 82.0],
                        'weights_or_importance' => [0.4857, 0.5143, 0.0],
                    ],
                ],
            ];

        return view('models', compact('data'));
    }
}
