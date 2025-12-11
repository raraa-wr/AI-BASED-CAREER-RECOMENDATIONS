import os
import pandas as pd
from sklearn.preprocessing import LabelEncoder
import joblib

# ==============================
# SETUP PATH OTOMATIS (ANTI ERROR)
# ==============================

THIS_FILE = os.path.abspath(__file__)
SRC_DIR = os.path.dirname(THIS_FILE)
AI_CAREER_DIR = os.path.dirname(SRC_DIR)
PROJECT_ROOT = os.path.dirname(AI_CAREER_DIR)

DATA_DIR = os.path.join(PROJECT_ROOT, "data")
MODELS_DIR = os.path.join(AI_CAREER_DIR, "models")

DATASET_PATH = os.path.join(DATA_DIR, "career_dataset.csv")
PREPROCESSED_PATH = os.path.join(DATA_DIR, "processed_dataset.csv")
ENCODER_PATH = os.path.join(MODELS_DIR, "label_encoders.joblib")

# Buat folder jika belum ada
os.makedirs(DATA_DIR, exist_ok=True)
os.makedirs(MODELS_DIR, exist_ok=True)


# ==============================
# FUNGSI PREPROCESS
# ==============================

def preprocess():
    print("===================================")
    print("PREPROCESSING DATASET DIMULAI...")
    print("===================================")

    print("Mencari dataset di:")
    print(DATASET_PATH)

    # Cek apakah file ada
    if not os.path.exists(DATASET_PATH):
        raise FileNotFoundError(f"\n❌ DATASET TIDAK DITEMUKAN!\nLetakkan file di:\n{DATASET_PATH}")

    # Load dataset
    df = pd.read_csv(DATASET_PATH)
    print("\n✅ Dataset berhasil dimuat!")
    print("Jumlah data awal:", df.shape)

    # Hapus baris kosong
    df = df.dropna()
    print("Jumlah data setelah drop NA:", df.shape)

    # Kolom kategorikal SESUAI dataset kamu
    categorical_cols = ["Interests", "Skills", "Education", "Recommended_Career"]

    # Encoding kategori
    encoders = {}

    for col in categorical_cols:
        le = LabelEncoder()
        df[col] = le.fit_transform(df[col])
        encoders[col] = le
        print(f"✅ Encoding selesai untuk kolom: {col}")

    # Simpan dataset hasil preprocess
    df.to_csv(PREPROCESSED_PATH, index=False)
    print("\n✅ Dataset hasil preprocess disimpan di:")
    print(PREPROCESSED_PATH)

    # Simpan encoder untuk dipakai di predict
    joblib.dump(encoders, ENCODER_PATH)
    print("\n✅ Label encoder disimpan di:")
    print(ENCODER_PATH)

    print("\n===================================")
    print("✅ PREPROCESSING SELESAI TANPA ERROR")
    print("===================================")


# ==============================
# EKSEKUSI LANGSUNG
# ==============================
if __name__ == "__main__":
    preprocess()
