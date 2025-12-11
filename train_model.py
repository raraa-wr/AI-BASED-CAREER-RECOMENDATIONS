import os
import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score
import joblib

# ==============================
# SETUP PATH OTOMATIS
# ==============================

THIS_FILE = os.path.abspath(__file__)
SRC_DIR = os.path.dirname(THIS_FILE)
AI_CAREER_DIR = os.path.dirname(SRC_DIR)
PROJECT_ROOT = os.path.dirname(AI_CAREER_DIR)

DATA_DIR = os.path.join(PROJECT_ROOT, "data")
MODELS_DIR = os.path.join(AI_CAREER_DIR, "models")

PROCESSED_DATA_PATH = os.path.join(DATA_DIR, "processed_dataset.csv")
MODEL_PATH = os.path.join(MODELS_DIR, "career_model.joblib")

os.makedirs(MODELS_DIR, exist_ok=True)

# ==============================
# TRAINING MODEL
# ==============================

def train_model():
    print("===================================")
    print("TRAINING MODEL DIMULAI...")
    print("===================================")

    print("Mencari dataset di:")
    print(PROCESSED_DATA_PATH)

    if not os.path.exists(PROCESSED_DATA_PATH):
        raise FileNotFoundError("❌ processed_dataset.csv tidak ditemukan!")

    df = pd.read_csv(PROCESSED_DATA_PATH)
    print(" Dataset berhasil dimuat!")
    print("Kolom:", df.columns.tolist())

    # ==============================
    # HAPUS KOLOM STRING (NAMA, ID, DLL)
    # ==============================
    for col in df.columns:
        if df[col].dtype == "object":
            print(f" Menghapus kolom non-numerik: {col}")
            df = df.drop(col, axis=1)

    print("Kolom setelah dibersihkan:", df.columns.tolist())

    # ==============================
    # FEATURE & TARGET
    # ==============================
    X = df.drop("Recommended_Career", axis=1)
    y = df["Recommended_Career"]

    # ==============================
    # SPLIT DATA
    # ==============================
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42
    )

    print("Data berhasil di-split:")
    print("Train:", X_train.shape)
    print("Test :", X_test.shape)

    # ==============================
    # TRAIN MODEL
    # ==============================
    model = RandomForestClassifier(
        n_estimators=200,
        random_state=42
    )

    model.fit(X_train, y_train)

    # ==============================
    # EVALUASI
    # ==============================
    y_pred = model.predict(X_test)
    acc = accuracy_score(y_test, y_pred)

    print("\n Akurasi Model:", acc)

    # ==============================
    # SIMPAN MODEL
    # ==============================
    joblib.dump(model, MODEL_PATH)

    print("\n MODEL DISIMPAN DI:")
    print(MODEL_PATH)

    print("\n===================================")
    print("TRAINING SELESAI TANPA ERROR")
    print("===================================")


if __name__ == "__main__":
    train_model()
