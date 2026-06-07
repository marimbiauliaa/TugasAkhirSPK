<?php

session_start();

if(!isset($_SESSION['login'])) {
    header("Location: login.php");
}

include 'koneksi.php';

$keyword = '';

if(isset($_GET['search'])) {

    $keyword = $_GET['search'];

    $query = "SELECT * FROM mahasiswa 
              WHERE nama LIKE '%$keyword%' 
              OR nim LIKE '%$keyword%'";

    $data = mysqli_query($conn, $query);

} else {

    $data = mysqli_query($conn, 
    "SELECT * FROM mahasiswa");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa</title>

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

        .content-card{
            background:white;
            padding:30px;
            border-radius:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .btn-custom{
            border:none;
            border-radius:12px;
            padding:12px 20px;
            font-weight:bold;
        }

        .btn-tambah{
            background:#14b8a6;
            color:white;
        }

        .btn-tambah:hover{
            background:#0f766e;
            color:white;
        }

        .btn-saw{
            background:#2563eb;
            color:white;
        }

        .btn-saw:hover{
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

        .btn-edit{
            background:#facc15;
            color:black;
            border:none;
            border-radius:10px;
            padding:8px 14px;
            font-weight:bold;
            text-decoration:none;
        }

        .btn-hapus{
            background:#ef4444;
            color:white;
            border:none;
            border-radius:10px;
            padding:8px 14px;
            font-weight:bold;
            text-decoration:none;
        }

        .aksi-btn{
            display:flex;
            gap:10px;
            align-items:center;
        }
        
        .page-title{
            font-weight:bold;
            color:#0f172a;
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
            Data Mahasiswa
        </h3>

        <div class="profile">
            Admin
        </div>

    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="page-title">
                Data Mahasiswa SPK Beasiswa
            </h2>

            <a href="dashboard.php" class="btn btn-dark btn-custom">
                <i class="bi bi-arrow-left"></i>
                Dashboard
            </a>

        </div>

<form method="GET" class="mb-4">

    <div class="row">

        <div class="col-md-4">

            <input type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama atau NIM mahasiswa..."
            value="<?= $keyword; ?>">

        </div>

        <div class="col-md-2">

            <button type="submit"
            class="btn btn-dark w-100">

                <i class="bi bi-search"></i>
                Cari

            </button>

        </div>

    </div>

</form>

        <div class="mb-3">

            <a href="tambah.php" class="btn btn-tambah btn-custom">

                <i class="bi bi-plus-circle"></i>
                Tambah Data

            </a>

            <a href="perhitungan.php" class="btn btn-saw btn-custom">

                <i class="bi bi-bar-chart-line"></i>
                Hasil SAW

            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>IPK</th>
                        <th>Penghasilan</th>
                        <th>Tanggungan</th>
                        <th>Prestasi</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data)) {
                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $row['nim']; ?></td>

                        <td><?= $row['nama']; ?></td>

                        <td><?= $row['ipk']; ?></td>

                        <td>Rp <?= number_format($row['penghasilan']); ?></td>

                        <td><?= $row['tanggungan']; ?></td>

                        <td><?= $row['prestasi']; ?></td>

                        <td>

                            <div class="aksi-btn">

                                <a href="edit.php?id=<?= $row['id']; ?>"
                                class="btn-edit">

                                    Edit

                                </a>

                                <a href="hapus.php?id=<?= $row['id']; ?>"
                                class="btn-hapus"
                                onclick="return confirm('Yakin ingin menghapus data?')">

                                    Hapus

                                </a>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>