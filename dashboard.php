<?php
session_start();

if(!isset($_SESSION['login'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard SPK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

            display:flex;
            flex-direction:column;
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

        .navbar-custom h3{
            margin:0;
            color:#0f172a;
            font-weight:bold;
        }

        .profile{
            background:#14b8a6;
            color:white;
            padding:10px 18px;
            border-radius:12px;
            font-weight:bold;
        }

        .card-dashboard{
            border:none;
            border-radius:25px;
            padding:30px;
            color:white;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card-dashboard:hover{
            transform:translateY(-5px);
        }

        .bg1{
            background:linear-gradient(to right,#0f172a,#1e293b);
        }

        .bg2{
            background:linear-gradient(to right,#14b8a6,#0f766e);
        }

        .bg3{
            background:linear-gradient(to right,#2563eb,#1d4ed8);
        }

        .card-dashboard i{
            font-size:45px;
            margin-bottom:15px;
        }

        .card-dashboard h2{
            font-size:38px;
            font-weight:bold;
        }

        .section-title{
            margin-top:40px;
            margin-bottom:20px;
            color:#0f172a;
            font-weight:bold;
        }

        .menu-card{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            text-align:center;
            transition:0.3s;

            height:100%;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }

        .menu-card:hover{
            transform:translateY(-5px);
        }

        .menu-card i{
            font-size:45px;
            margin-bottom:15px;
            color:#14b8a6;
        }

        .menu-card a{
            text-decoration:none;
            color:#0f172a;
            font-weight:bold;
        }

        .logout-btn{
            margin-top:auto;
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
            Dashboard
        </h3>

        <div class="profile">
            Admin
        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card-dashboard bg1">

                <i class="bi bi-people-fill"></i>

                <h5>Total Mahasiswa</h5>

                <h2>31</h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-dashboard bg2">

                <i class="bi bi-award-fill"></i>

                <h5>Metode</h5>

                <h2>SAW</h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-dashboard bg3">

                <i class="bi bi-check-circle-fill"></i>

                <h5>Status Sistem</h5>

                <h2>Active</h2>

            </div>

        </div>

    </div>

    <h3 class="section-title">
        Menu Utama
    </h3>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="menu-card">

                <i class="bi bi-person-lines-fill"></i>

                <h5>Data Mahasiswa</h5>

                <p>
                    Kelola data mahasiswa penerima beasiswa
                </p>

                <a href="index.php" class="btn btn-dark text-white">
                    Masuk
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="menu-card">

                <i class="bi bi-bar-chart-line-fill"></i>

                <h5>Hasil Ranking SAW</h5>

                <p>
                    Lihat hasil perhitungan metode SAW
                </p>

                <a href="perhitungan.php" class="btn btn-success text-white">
                    Lihat
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="menu-card">

                <i class="bi bi-printer-fill"></i>

                <h5>Cetak Laporan</h5>

                <p>
                    Cetak hasil rekomendasi penerima
                </p>

                <a href="#" class="btn btn-primary text-white">
                    Print
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>