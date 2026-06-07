from flask import Flask, request, jsonify
import pandas as pd
from sklearn.neighbors import KNeighborsClassifier

app = Flask(__name__)

# DATA TRAINING
data = {

    'ipk': [
        5,5,4,4,3,2,1,
        5,4,3,2,1
    ],

    'penghasilan': [
        5,4,4,3,2,1,1,
        5,4,3,2,1
    ],

    'tanggungan': [
        5,4,3,2,2,1,1,
        5,4,3,2,1
    ],

    'prestasi': [
        5,4,4,3,2,1,1,
        5,4,3,2,1
    ],

    'status': [

        'Layak',
        'Layak',
        'Layak',
        'Layak',
        'Layak',

        'Tidak Layak',
        'Tidak Layak',

        'Layak',
        'Layak',

        'Tidak Layak',
        'Tidak Layak',
        'Tidak Layak'
    ]
}

df = pd.DataFrame(data)

# FITUR
X = df[['ipk', 'penghasilan', 'tanggungan', 'prestasi']]

# TARGET
y = df['status']

# MODEL KNN
model = KNeighborsClassifier(n_neighbors=3)

# TRAINING
model.fit(X, y)

# API PREDIKSI
@app.route('/predict', methods=['POST'])
def predict():

    data = request.get_json()

    ipk = data['ipk']
    penghasilan = data['penghasilan']
    tanggungan = data['tanggungan']
    prestasi = data['prestasi']

    hasil = model.predict([[
        ipk,
        penghasilan,
        tanggungan,
        prestasi
    ]])

    return jsonify({

        'prediksi': hasil[0]

    })

# JALANKAN FLASK
if __name__ == '__main__':
    app.run(debug=True)