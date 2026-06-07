<?php
session_start();

if(!isset($_SESSION['login'])) {
    header("Location: login.php");
}

include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");

$hasil_ml = [];

while($row = mysqli_fetch_assoc($data)) {

    // =========================
    // KONVERSI NILAI
    // =========================

    // IPK
    if($row['ipk'] >= 3.85){
        $ipk = 5;
    } elseif($row['ipk'] >= 3.75){
        $ipk = 4;
    } elseif($row['ipk'] >= 3.50){
        $ipk = 3;
    } elseif($row['ipk'] >= 3.25){
        $ipk = 2;
    } else {
        $ipk = 1;
    }

    // PENGHASILAN
    if($row['penghasilan'] <= 1000000){
        $penghasilan = 5;
    } elseif($row['penghasilan'] <= 2000000){
        $penghasilan = 4;
    } elseif($row['penghasilan'] <= 3000000){
        $penghasilan = 3;
    } elseif($row['penghasilan'] <= 4000000){
        $penghasilan = 2;
    } else {
        $penghasilan = 1;
    }

    // TANGGUNGAN
    if($row['tanggungan'] >= 5){
        $tanggungan = 5;
    } elseif($row['tanggungan'] == 4){
        $tanggungan = 4;
    } elseif($row['tanggungan'] == 3){
        $tanggungan = 3;
    } elseif($row['tanggungan'] == 2){
        $tanggungan = 2;
    } else {
        $tanggungan = 1;
    }

    // PRESTASI
    switch($row['prestasi']){

        case 'Internasional':
            $prestasi = 5;
            break;

        case 'Nasional':
            $prestasi = 4;
            break;

        case 'Provinsi':
            $prestasi = 3;
            break;

        case 'Kabupaten':
            $prestasi = 2;
            break;

        default:
            $prestasi = 1;
    }

    // =========================
    // KIRIM KE API PYTHON
    // =========================

    $postData = json_encode([

        'ipk' => $ipk,
        'penghasilan' => $penghasilan,
        'tanggungan' => $tanggungan,
        'prestasi' => $prestasi

    ]);

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $response = curl_exec($ch);

    curl_close($ch);

    $result = json_decode($response, true);

    $hasil_ml[] = [

        'nama' => $row['nama'],
        'prediksi' => $result['prediksi']

    ];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Prediksi ML</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f1f5f9;
        }

        .sidebar{
            width:260px;
            height:100vh;
            background:#0f172a;
            position:fixed;
            padding-top:30px;
        }

        .logo{
            color:white;
            text-align:center;
            font-size:28px;
            font-weight:bold;
            margin-bottom:40px;
        }

        .sidebar a{
            display:block;
            color:#cbd5e1;
            text-decoration:none;
            padding:16px 30px;
            transition:0.3s;
            font-size:17px;
        }

        .sidebar a:hover{
            background:#1e293b;
            color:white;
            border-left:5px solid #14b8a6;
        }

        .sidebar i{
            margin-right:12px;
        }

        .main{
            margin-left:260px;
            padding:30px;
        }

        .navbar-custom{
            background:white;
            padding:20px 30px;
            border-radius:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        .profile{
            background:#14b8a6;
            color:white;
            padding:10px 18px;
            border-radius:12px;
            font-weight:bold;
        }

        .content-card{
            background:white;
            padding:30px;
            border-radius:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .page-title{
            font-weight:bold;
            color:#0f172a;
        }

        .table{
            margin-top:25px;
            border-radius:20px;
            overflow:hidden;
        }

        .table thead{
            background:#0f172a;
            color:white;
        }

        .table tbody tr:hover{
            background:#f8fafc;
        }

        .badge-layak{
            background:#14b8a6;
            color:white;
            padding:8px 14px;
            border-radius:10px;
            font-size:14px;
        }

        .badge-tidak{
            background:#facc15;
            color:black;
            padding:8px 14px;
            border-radius:10px;
            font-size:14px;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <div class="logo">
        SPK Beasiswa
    </div>

    <a href="dashboard.php">
        <i class="bi bi-house-door-fill"></i>
        Dashboard
    </a>

    <a href="index.php">
        <i class="bi bi-people-fill"></i>
        Data Mahasiswa
    </a>

    <a href="kriteria.php">
        <i class="bi bi-list-check"></i>
        Data Kriteria
    </a>

    <a href="perhitungan.php">
        <i class="bi bi-bar-chart-fill"></i>
        Hasil SAW
    </a>

    <a href="prediksi_ml.php">
        <i class="bi bi-cpu-fill"></i>
        Prediksi ML
    </a>

    <a href="logout.php">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>

<div class="main">

    <div class="navbar-custom">

        <h3>
            Prediksi Machine Learning
        </h3>

        <div class="profile">
            Admin
        </div>

    </div>

    <div class="content-card">

        <h2 class="page-title mb-4">
            Hasil Prediksi KNN
        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>Prediksi ML</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            foreach($hasil_ml as $h){
            ?>

                <tr>

                    <td>
                        <?= $no++; ?>
                    </td>

                    <td>
                        <?= $h['nama']; ?>
                    </td>

                    <td>

                        <?php if($h['prediksi'] == "Layak"){ ?>

                            <span class="badge-layak">
                                Layak
                            </span>

                        <?php } else { ?>

                            <span class="badge-tidak">
                                Tidak Layak
                            </span>

                        <?php } ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>