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

# Връзка към базата данни на Laravel
db_user = os.getenv('DB_USERNAME', 'root')
db_password = os.getenv('DB_PASSWORD', '')
db_host = os.getenv('DB_HOST', '127.0.0.1')
db_name = os.getenv('DB_DATABASE', 'dna_app')

engine = create_engine(f"mysql+pymysql://{db_user}:{db_password}@{db_host}/{db_name}")

try:
    # 1. Изтегляне на суровите данни от таблицата с отговори на потребителите
    query = "SELECT user_id, topic_id, is_correct, time_spent_sec, attempt_number FROM user_answers"
    df_raw = pd.read_sql(query, con=engine)
except Exception as e:
    print(f"Грешка при четене от базата данни: {e}")
    sys.exit(1)

if df_raw.empty:
    print("Няма достатъчно данни за обучение в таблицата user_answers.")
    sys.exit(1)

# 2. Агрегиране на суровите редове по потребител и тема
df = df_raw.groupby(['user_id', 'topic_id']).agg(
    success_rate=('is_correct', 'mean'),             # Среден процент успеваемост (0.0 до 1.0)
    avg_time_per_question=('time_spent_sec', 'mean'),# Средно време на въпрос
    max_attempts=('attempt_number', 'max')           # Максимален брой опити
).reset_index()

if df.empty:
    print("След групирането няма данни за обучение.")
    sys.exit(1)

# 3. Дефиниране на целевата променлива (target)
df['passed_exam'] = (df['success_rate'] >= 0.80).astype(int)

X = df[['topic_id', 'success_rate', 'avg_time_per_question', 'max_attempts']].values
y = df['passed_exam'].values

# Разделяне на данни (80% тренировъчни, 20% тестови)
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Нормализиране
scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train)
X_test_scaled = scaler.transform(X_test)

# Превръщане в PyTorch тензори
X_train_t = torch.tensor(X_train_scaled, dtype=torch.float32)
y_train_t = torch.tensor(y_train, dtype=torch.float32).unsqueeze(1)
X_test_t = torch.tensor(X_test_scaled, dtype=torch.float32)
y_test_t = torch.tensor(y_test, dtype=torch.float32).unsqueeze(1)

# Архитектура на невронната мрежа
class BiologyNeuralNetwork(nn.Module):
    def __init__(self):
        super(BiologyNeuralNetwork, self).__init__()
        self.layer1 = nn.Linear(4, 50)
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

# Цикъл на обучение (Epochs)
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

# Оценка на точността
model.eval()
with torch.no_grad():
    test_preds = model(X_test_t)
    predicted_classes = (test_preds >= 0.5).float()
    accuracy = (predicted_classes.eq(y_test_t).sum() / float(y_test_t.shape[0])) * 100

print(f"\nТочност на PyTorch модела върху тестовите данни: {accuracy:.2f}%")

# Създаване на папката за модели в Laravel ако не съществува и запис
os.makedirs('storage/app/ml_models', exist_ok=True)
torch.save(model.state_dict(), 'storage/app/ml_models/pytorch_biology_model.pth')
joblib.dump(scaler, 'storage/app/ml_models/pytorch_scaler.pkl')
print("Обучението завърши успешно! Моделът и скалерът са записани в storage/app/ml_models/")