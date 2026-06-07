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

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Data Kriteria</title>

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

        .logout-btn{
            margin-top:0px;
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
            padding:35px;
            border-radius:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        .page-title{
            font-weight:bold;
            color:#0f172a;
            margin-bottom:25px;
        }

        .table{
            border-radius:20px;
            overflow:hidden;
        }

        .table thead{
            background:#0f172a;
            color:white;
        }

        .badge-benefit{
            background:#14b8a6;
            color:white;
            padding:8px 14px;
            border-radius:10px;
        }

        .badge-cost{
            background:#ef4444;
            color:white;
            padding:8px 14px;
            border-radius:10px;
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
    class="logout-btn"
    onclick="return confirm('Yakin ingin logout?')">

        <i class="bi bi-box-arrow-right"></i>
        Logout

    </a>

</div>

<div class="main">

    <div class="navbar-custom">

        <h3>
            Data Kriteria SAW
        </h3>

        <div class="profile">
            Admin
        </div>

    </div>

    <!-- KRITERIA UTAMA -->

    <div class="content-card">

        <h2 class="page-title">
            Kriteria Penilaian Beasiswa
        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kriteria</th>
                    <th>Bobot</th>
                    <th>Tipe</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>IPK</td>
                    <td>35%</td>
                    <td>
                        <span class="badge-benefit">
                            Benefit
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Penghasilan Orang Tua</td>
                    <td>30%</td>
                    <td>
                        <span class="badge-cost">
                            Cost
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Jumlah Tanggungan</td>
                    <td>20%</td>
                    <td>
                        <span class="badge-benefit">
                            Benefit
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Prestasi</td>
                    <td>15%</td>
                    <td>
                        <span class="badge-benefit">
                            Benefit
                        </span>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- IPK -->

    <div class="content-card">

        <h2 class="page-title">
            Konversi Nilai IPK
        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Rentang IPK</th>
                    <th>Nilai</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>3.75 - 4.00</td>
                    <td>5</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>3.50 - 3.74</td>
                    <td>4</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>3.00 - 3.49</td>
                    <td>3</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>2.75 - 2.99</td>
                    <td>2</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>< 2.75</td>
                    <td>1</td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- PENGHASILAN -->

    <div class="content-card">

        <h2 class="page-title">
            Konversi Nilai Penghasilan Orang Tua
        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Penghasilan</th>
                    <th>Nilai</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>< Rp 1.500.000</td>
                    <td>5</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Rp 1.500.000 - Rp 2.500.000</td>
                    <td>4</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Rp 2.500.001 - Rp 3.500.000</td>
                    <td>3</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Rp 3.500.001 - Rp 5.000.000</td>
                    <td>2</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>> Rp 5.000.000</td>
                    <td>1</td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- TANGGUNGAN -->

    <div class="content-card">

        <h2 class="page-title">
            Konversi Nilai Jumlah Tanggungan
        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Jumlah Tanggungan</th>
                    <th>Nilai</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>>= 5</td>
                    <td>5</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>4</td>
                    <td>4</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>3</td>
                    <td>3</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>2</td>
                    <td>2</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>1</td>
                    <td>1</td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- PRESTASI -->

    <div class="content-card">

        <h2 class="page-title">
            Konversi Nilai Prestasi
        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Tingkat Prestasi</th>
                    <th>Nilai</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Internasional</td>
                    <td>5</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Nasional</td>
                    <td>4</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Provinsi</td>
                    <td>3</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Kabupaten</td>
                    <td>2</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Tidak Ada</td>
                    <td>1</td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>