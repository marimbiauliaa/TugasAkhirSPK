<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,
        "SELECT * FROM users
        WHERE username='$username'
        AND password='$password'"
    );

    if(mysqli_num_rows($cek) > 0) {

        $_SESSION['login'] = true;

        header("Location: dashboard.php");

    } else {

        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPK Beasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Poppins;
        }

        body{
            background:#e2e8f0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .container-login{
            width:900px;
            height:550px;
            background:white;
            border-radius:30px;
            overflow:hidden;
            display:flex;
            box-shadow:0 15px 40px rgba(0,0,0,0.2);
        }

        .left{
            width:50%;
            padding:60px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .right{
            width:50%;
            background:linear-gradient(to bottom right,#0f172a,#14b8a6);
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            text-align:center;
            padding:40px;
            border-radius:120px 0 0 120px;
        }

        .title{
            font-size:48px;
            font-weight:bold;
            margin-bottom:20px;
            color:#0f172a;
        }

        .subtitle{
            color:#64748b;
            margin-bottom:30px;
        }

        .form-control{
            height:50px;
            border-radius:12px;
            margin-bottom:20px;
            background:#f1f5f9;
            border:none;
        }

        .btn-login{
            background:#14b8a6;
            border:none;
            height:50px;
            border-radius:12px;
            color:white;
            font-weight:bold;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#0f766e;
        }

        .icon-group{
            margin-bottom:25px;
        }

        .icon-group i{
            font-size:20px;
            margin:0 10px;
            color:#0f172a;
        }

        .right h1{
            font-size:42px;
            margin-bottom:20px;
        }

        .right p{
            font-size:18px;
            line-height:1.6;
        }

        .alert{
            border-radius:12px;
        }

    </style>

</head>

<body>

<div class="container-login">

    <div class="left">

        <h1 class="title">
            Sign In
        </h1>

        <div class="icon-group">

            <i class="bi bi-mortarboard-fill"></i>

            <i class="bi bi-award-fill"></i>

            <i class="bi bi-bar-chart-fill"></i>

        </div>

        <p class="subtitle">
            Login untuk mengakses sistem SPK beasiswa
        </p>

        <?php if(isset($error)) { ?>

            <div class="alert alert-danger">
                <?= $error; ?>
            </div>

        <?php } ?>

        <form method="POST">

            <input 
                type="text"
                name="username"
                class="form-control"
                placeholder="Username"
                required
            >

            <input 
                type="password"
                name="password"
                class="form-control"
                placeholder="Password"
                required
            >

            <button 
                type="submit"
                name="login"
                class="btn btn-login w-100">

                LOGIN

            </button>

        </form>

    </div>

    <div class="right">

        <h1>
            Sistem Pendukung Keputusan
        </h1>

        <p>
            Penentuan Penerima Beasiswa
            Menggunakan Metode SAW
        </p>

    </div>

</div>

</body>
</html>