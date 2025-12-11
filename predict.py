import os
import joblib
import pandas as pd

# ==============================
# SETUP PATH OTOMATIS
# ==============================

THIS_FILE = os.path.abspath(__file__)
SRC_DIR = os.path.dirname(THIS_FILE)
AI_CAREER_DIR = os.path.dirname(SRC_DIR)
PROJECT_ROOT = os.path.dirname(AI_CAREER_DIR)

MODELS_DIR = os.path.join(AI_CAREER_DIR, "models")
DATA_DIR = os.path.join(PROJECT_ROOT, "data")

MODEL_PATH = os.path.join(MODELS_DIR, "career_model.joblib")
ENCODER_PATH = os.path.join(MODELS_DIR, "label_encoders.joblib")

# ==============================
# LOAD MODEL & ENCODER
# ==============================

if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError("❌ Model belum ditemukan! Jalankan train_model.py dulu!")

if not os.path.exists(ENCODER_PATH):
    raise FileNotFoundError("❌ Encoder belum ditemukan! Jalankan preprocess.py dulu!")

model = joblib.load(MODEL_PATH)
encoders = joblib.load(ENCODER_PATH)

# ==============================
# INPUT DARI USER
# ==============================

print("\n===================================")
print(" SISTEM REKOMENDASI KARIER AI ")
print("===================================\n")

interests = input("Masukkan minat kamu: ")
skills = input("Masukkan skill utama kamu: ")
education = input("Masukkan pendidikan terakhir: ")

# ==============================
# ENCODING INPUT USER
# ==============================

try:
    interests_encoded = encoders["Interests"].transform([interests])[0]
    skills_encoded = encoders["Skills"].transform([skills])[0]
    education_encoded = encoders["Education"].transform([education])[0]
except ValueError:
    print("\n❌ INPUT TIDAK VALID!")
    print("Pastikan input kamu sesuai dengan data training!")
    print("Contoh isi: sesuai isi dataset (ejaan harus sama)")
    exit()

# ==============================
# PREDIKSI
# ==============================

input_data = pd.DataFrame([[
    interests_encoded,
    skills_encoded,
    education_encoded
]], columns=["Interests", "Skills", "Education"])

prediction = model.predict(input_data)

career_result = encoders["Recommended_Career"].inverse_transform(prediction)

# ==============================
# OUTPUT HASIL
# ==============================

print("\n===================================")
print(" 🎯 HASIL REKOMENDASI KARIER KAMU ")
print("===================================")
print("✅ Karier yang direkomendasikan:", career_result[0])
print("===================================\n")

