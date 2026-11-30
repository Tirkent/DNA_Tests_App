<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class TrainBiologyModel extends Command
{
    protected $signature = 'model:train-biology';
    protected $description = 'Генерира и стартира обучението на PyTorch модела за биология чрез Python';

    public function handle()
    {
        $this->info('Подготовка на Python скрипта...');

        // Път до временния Python файл в папка storage, която със сигурност съществува и има права
        $scriptDir = storage_path('app/ml_models');
        if (!file_exists($scriptDir)) {
            mkdir($scriptDir, 0777, true);
        }

        $scriptPath = $scriptDir . '/train_model.py';

        // Python кодът, записан директно чрез PHP
        $pythonCode = <<<'PYTHON'
import torch
import torch.nn as nn
import torch.optim as optim
import pandas as pd
import numpy as np
import joblib
import sys
import os
from sqlalchemy import create_engine
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler

db_user = os.getenv('DB_USERNAME', 'root')
db_password = os.getenv('DB_PASSWORD', '')
db_host = os.getenv('DB_HOST', '127.0.0.1')
db_name = os.getenv('DB_DATABASE', 'dna_app')

engine = create_engine(f"mysql+pymysql://{db_user}:{db_password}@{db_host}/{db_name}")

try:
    query = "SELECT user_id, topic_id, is_correct, time_spent_sec, attempt_number FROM user_answers"
    df_raw = pd.read_sql(query, con=engine)
except Exception as e:
    print(f"Грешка при четене от базата данни: {e}")
    sys.exit(1)

if df_raw.empty:
    print("Няма достатъчно данни за обучение в таблицата user_answers.")
    sys.exit(1)

df = df_raw.groupby(['user_id', 'topic_id']).agg(
    success_rate=('is_correct', 'mean'),
    avg_time_per_question=('time_spent_sec', 'mean'),
    max_attempts=('attempt_number', 'max')
).reset_index()

if df.empty:
    print("След групирането няма данни за обучение.")
    sys.exit(1)

df['passed_exam'] = (df['success_rate'] >= 0.80).astype(int)

X = df[[ 'success_rate', 'avg_time_per_question', 'max_attempts']].values
y = df['passed_exam'].values

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train)
X_test_scaled = scaler.transform(X_test)

X_train_t = torch.tensor(X_train_scaled, dtype=torch.float32)
y_train_t = torch.tensor(y_train, dtype=torch.float32).unsqueeze(1)
X_test_t = torch.tensor(X_test_scaled, dtype=torch.float32)
y_test_t = torch.tensor(y_test, dtype=torch.float32).unsqueeze(1)

class BiologyNeuralNetwork(nn.Module):
    def __init__(self):
        super(BiologyNeuralNetwork, self).__init__()
        self.layer1 = nn.Linear(3, 50)
        self.relu1 = nn.ReLU()
        self.layer2 = nn.Linear(50, 25)
        self.relu2 = nn.ReLU()
        self.output = nn.Linear(25, 1)
        self.sigmoid = nn.Sigmoid()

    def forward(self, x):
        x = self.layer1(x)
        x = self.relu1(x)
        x = self.layer2(x)
        x = self.relu2(x)
        x = self.output(x)
        x = self.sigmoid(x)
        return x

model = BiologyNeuralNetwork()
criterion = nn.BCELoss()
optimizer = optim.Adam(model.parameters(), lr=0.01)

epochs = 300
print("Започва обучение на PyTorch модела с данни от базата...\n")

for epoch in range(epochs):
    model.train()
    predictions = model(X_train_t)
    loss = criterion(predictions, y_train_t)
    optimizer.zero_grad()
    loss.backward()
    optimizer.step()
    
    if (epoch + 1) % 50 == 0:
        print(f"Епоха [{epoch+1}/{epochs}], Грешка (Loss): {loss.item():.4f}")

model.eval()
with torch.no_grad():
    test_preds = model(X_test_t)
    predicted_classes = (test_preds >= 0.5).float()
    accuracy = (predicted_classes.eq(y_test_t).sum() / float(y_test_t.shape[0])) * 100

print(f"\nТочност на PyTorch модела върху тестовите данни: {accuracy:.2f}%")

torch.save(model.state_dict(), os.path.join(r'storage/app/ml_models', 'pytorch_biology_model.pth'))
joblib.dump(scaler, os.path.join(r'storage/app/ml_models', 'pytorch_scaler.pkl'))
print("Обучението завърши успешно! Моделът и скалерът са записани в storage/app/ml_models/")
PYTHON;

        // Записваме кода автоматично във файл чрез PHP
        file_put_contents($scriptPath, $pythonCode);

        $this->info('Стартиране на Python скрипта за обучение...');

        $pythonPath = 'C:\\Anaconda\\python.EXE';
        $process = new Process([$pythonPath, $scriptPath], base_path());
        $process->setTimeout(300);

        try {
            $process->run(function ($type, $buffer) {
                $this->output->write($buffer);
            });

            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            $this->info('Моделът е обучен и записан успешно в Laravel!');
        } catch (\Exception $e) {
            $this->error('Възникна грешка при обучението: ' . $e->getMessage());
        }
    }
}
