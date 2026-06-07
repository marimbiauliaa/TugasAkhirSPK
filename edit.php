<?php

session_start();

if(!isset($_SESSION['login'])) {
    header("Location: login.php");
}

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM mahasiswa WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])) {

    $id = $_GET['id'];

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $ipk = $_POST['ipk'];
    $penghasilan = $_POST['penghasilan'];
    $tanggungan = $_POST['tanggungan'];
    $prestasi = $_POST['prestasi'];

    mysqli_query($conn, "UPDATE mahasiswa SET
    nim='$nim',
    nama='$nama',
    ipk='$ipk',
    penghasilan='$penghasilan',
    tanggungan='$tanggungan',
    prestasi='$prestasi'
    WHERE id='$id'
    ");

    header("Location: index.php?pesan=edit");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Edit Data</title>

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
        }

        .page-title{
            font-weight:bold;
            color:#0f172a;
            margin-bottom:30px;
        }

        .form-control,
        .form-select{

            border-radius:12px;
            padding:14px;
        }

        .form-label{
            font-weight:600;
            margin-bottom:10px;
        }

        .btn-update{

            background:#14b8a6;
            color:white;
            border:none;
            padding:12px 22px;
            border-radius:12px;
            font-weight:bold;
        }

        .btn-update:hover{
            background:#0f766e;
        }

        .btn-kembali{

            background:#0f172a;
            color:white;
            border:none;
            padding:12px 22px;
            border-radius:12px;
            font-weight:bold;
            text-decoration:none;
        }

        .btn-kembali:hover{
            background:#1e293b;
            color:white;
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
            Edit Data Mahasiswa
        </h3>

        <div class="profile">
            Admin
        </div>

    </div>

    <div class="content-card">

        <h2 class="page-title">

            Edit Data Mahasiswa

        </h2>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    NIM
                </label>

                <input type="text"
                name="nim"
                class="form-control"
                value="<?= $row['nim']; ?>"
                required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama Mahasiswa
                </label>

                <input type="text"
                name="nama"
                class="form-control"
                value="<?= $row['nama']; ?>"
                required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    IPK
                </label>

                <input type="number"
                step="0.01"
                name="ipk"
                class="form-control"
                value="<?= $row['ipk']; ?>"
                required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Penghasilan Orang Tua
                </label>

                <input type="number"
                name="penghasilan"
                class="form-control"
                value="<?= $row['penghasilan']; ?>"
                required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jumlah Tanggungan
                </label>

                <input type="number"
                name="tanggungan"
                class="form-control"
                value="<?= $row['tanggungan']; ?>"
                required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Prestasi
                </label>

                <select name="prestasi"
                class="form-select">

                    <option value="Internasional"
                    <?= $row['prestasi'] == 'Internasional' ? 'selected' : ''; ?>>

                        Internasional

                    </option>

                    <option value="Nasional"
                    <?= $row['prestasi'] == 'Nasional' ? 'selected' : ''; ?>>

                        Nasional

                    </option>

                    <option value="Provinsi"
                    <?= $row['prestasi'] == 'Provinsi' ? 'selected' : ''; ?>>

                        Provinsi

                    </option>

                    <option value="Kabupaten"
                    <?= $row['prestasi'] == 'Kabupaten' ? 'selected' : ''; ?>>

                        Kabupaten

                    </option>

                    <option value="Tidak Ada"
                    <?= $row['prestasi'] == 'Tidak Ada' ? 'selected' : ''; ?>>

                        Tidak Ada

                    </option>

                </select>

            </div>

            <div class="d-flex gap-3">

                <button type="submit"
                name="update"
                class="btn-update">

                    <i class="bi bi-check-circle"></i>
                    Update Data

                </button>

                <a href="index.php"
                class="btn-kembali">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>