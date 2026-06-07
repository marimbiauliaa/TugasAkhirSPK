<?php
session_start();

if(!isset($_SESSION['login'])) {
    header("Location: login.php");
}

include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");

$hasil = [];

while($row = mysqli_fetch_assoc($data)) {

    // =========================
    // KONVERSI NILAI KRITERIA
    // =========================

    // IPK
    if($row['ipk'] >= 3.85){
        $nilai_ipk = 5;
    } elseif($row['ipk'] >= 3.75){
        $nilai_ipk = 4;
    } elseif($row['ipk'] >= 3.50){
        $nilai_ipk = 3;
    } elseif($row['ipk'] >= 3.25){
        $nilai_ipk = 2;
    } else {
        $nilai_ipk = 1;
    }

    // PENGHASILAN
    if($row['penghasilan'] <= 1000000){
        $nilai_penghasilan = 5;
    } elseif($row['penghasilan'] <= 2000000){
        $nilai_penghasilan = 4;
    } elseif($row['penghasilan'] <= 3000000){
        $nilai_penghasilan = 3;
    } elseif($row['penghasilan'] <= 4000000){
        $nilai_penghasilan = 2;
    } else {
        $nilai_penghasilan = 1;
    }

    // TANGGUNGAN
    if($row['tanggungan'] >= 5){
        $nilai_tanggungan = 5;
    } elseif($row['tanggungan'] == 4){
        $nilai_tanggungan = 4;
    } elseif($row['tanggungan'] == 3){
        $nilai_tanggungan = 3;
    } elseif($row['tanggungan'] == 2){
        $nilai_tanggungan = 2;
    } else {
        $nilai_tanggungan = 1;
    }

    // PRESTASI
    switch($row['prestasi']){

        case 'Internasional':
            $nilai_prestasi = 5;
            break;

        case 'Nasional':
            $nilai_prestasi = 4;
            break;

        case 'Provinsi':
            $nilai_prestasi = 3;
            break;

        case 'Kabupaten':
            $nilai_prestasi = 2;
            break;

        default:
            $nilai_prestasi = 1;
    }

    // =========================
    // NORMALISASI SAW
    // =========================

    $r_ipk = $nilai_ipk / 5;
    $r_penghasilan = $nilai_penghasilan / 5;
    $r_tanggungan = $nilai_tanggungan / 5;
    $r_prestasi = $nilai_prestasi / 5;

    // =========================
    // PERHITUNGAN SAW
    // =========================

    $nilai_saw =
        ($r_ipk * 0.35) +
        ($r_penghasilan * 0.30) +
        ($r_tanggungan * 0.20) +
        ($r_prestasi * 0.15);

    // =========================
    // SIMPAN HASIL
    // =========================

    $hasil[] = [

        'nama' => $row['nama'],
        'nilai' => round($nilai_saw, 2)

    ];
}

// =========================
// SORTING RANKING
// =========================

usort($hasil, function($a, $b){

    return $b['nilai'] <=> $a['nilai'];

});

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Hasil SAW</title>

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

        .btn-dashboard,
        .btn-print{

            border:none;
            border-radius:10px;
            padding:10px 18px;
            font-weight:600;
            text-decoration:none;
            font-size:15px;

            display:inline-flex;
            align-items:center;
            gap:8px;

            transition:0.3s;
        }

        .btn-dashboard{

            background:#0f172a;
            color:white;
        }

        .btn-dashboard:hover{

            background:#1e293b;
            color:white;
        }

        .btn-print{

            background:#2563eb;
            color:white;
        }

        .btn-print:hover{

            background:#1d4ed8;
            color:white;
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

        .badge-top{
            background:#14b8a6;
            color:white;
            padding:8px 14px;
            border-radius:10px;
            font-size:14px;
        }

        .badge-cadangan{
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

    <a href="logout.php"
    onclick="return confirm('Yakin ingin logout?')">

        <i class="bi bi-box-arrow-right"></i>
        Logout

    </a>

</div>

<div class="main">

    <div class="navbar-custom">

        <h3>
            Hasil Ranking SAW
        </h3>

        <div class="profile">
            Admin
        </div>

    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="page-title">
                Ranking Penerima Beasiswa
            </h2>

            <div>

                <a href="dashboard.php"
                class="btn-dashboard">

                    <i class="bi bi-arrow-left"></i>
                    Dashboard

                </a>

                <button onclick="window.print()"
                class="btn-print">

                    <i class="bi bi-printer-fill"></i>
                    Print

                </button>

            </div>

        </div>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>Ranking</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nilai SAW</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $ranking = 1;

            foreach($hasil as $h){
            ?>

                <tr>

                    <td>
                        <?= $ranking; ?>
                    </td>

                    <td>
                        <?= $h['nama']; ?>
                    </td>

                    <td>
                        <?= $h['nilai']; ?>
                    </td>

                    <td>

                        <?php if($ranking <= 5){ ?>

                            <span class="badge-top">
                                Direkomendasikan
                            </span>

                        <?php } else { ?>

                            <span class="badge-cadangan">
                                Cadangan
                            </span>

                        <?php } ?>

                    </td>

                </tr>

            <?php
            $ranking++;
            }
            ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>