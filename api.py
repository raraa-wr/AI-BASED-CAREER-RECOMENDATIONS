# ai-career/src/api.py
from flask import Flask, request, jsonify
from flask_cors import CORS
import os
import joblib
import pandas as pd

app = Flask(__name__)
CORS(app)

# ==============================
# SETUP PATH (otomatis, tahan terhadap working dir)
# ==============================
THIS_FILE = os.path.abspath(__file__)
SRC_DIR = os.path.dirname(THIS_FILE)
AI_CAREER_DIR = os.path.dirname(SRC_DIR)
PROJECT_ROOT = os.path.dirname(AI_CAREER_DIR)

MODELS_DIR = os.path.join(AI_CAREER_DIR, "models")
MODEL_PATH = os.path.join(MODELS_DIR, "career_model.joblib")
ENCODER_PATH = os.path.join(MODELS_DIR, "label_encoders.joblib")

# ==============================
# VALIDASI FILE MODEL/ENCODER
# ==============================
if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError(f"Model tidak ditemukan: {MODEL_PATH}\nJalankan train_model.py dulu.")
if not os.path.exists(ENCODER_PATH):
    raise FileNotFoundError(f"Encoder tidak ditemukan: {ENCODER_PATH}\nJalankan preprocess.py dulu.")

# Load model & encoders
model = joblib.load(MODEL_PATH)
encoders = joblib.load(ENCODER_PATH)

# ==============================
# ROUTE HEALTHCHECK
# ==============================
@app.route("/", methods=["GET"])
def home():
    return jsonify({"status": "ok", "msg": "Career AI API is running"})

# ==============================
# ROUTE PREDICT
# ==============================
@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json() or {}

    try:
        # Ambil field
        interests = data.get("interests")
        skills = data.get("skills")
        education = data.get("education")

        if interests is None or skills is None or education is None:
            return jsonify({"status": "error", "message": "Missing fields: interests, skills, education required"}), 400

        # Encode input (akan raise ValueError jika value tidak ada di encoder)
        interests_encoded = encoders["Interests"].transform([interests])[0]
        skills_encoded = encoders["Skills"].transform([skills])[0]
        education_encoded = encoders["Education"].transform([education])[0]

        # Prepare DataFrame sesuai kolom training
        input_data = pd.DataFrame([[
            interests_encoded,
            skills_encoded,
            education_encoded
        ]], columns=["Interests", "Skills", "Education"])

        # Predict & decode
        prediction = model.predict(input_data)
        career_result = encoders["Recommended_Career"].inverse_transform(prediction)[0]

        return jsonify({"status": "success", "recommended_career": career_result})

    except ValueError as ve:
        # biasanya karena input user tidak ada di label encoder
        return jsonify({"status": "error", "message": f"Invalid input value: {ve}"}), 400
    except Exception as e:
        return jsonify({"status": "error", "message": str(e)}), 500


# ==============================
# RUN
# ==============================
if __name__ == "__main__":
    # debug=False di production
    app.run(host="127.0.0.1", port=5000, debug=True)
