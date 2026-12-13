<?php
session_start();
if (isset($_SESSION["ses_username"]) && $_SESSION["ses_username"] != "") {
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Landing Page - POSDAS Kelurahan Alalak Selatan</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="icon" href="dist/img/logo kelurahan.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
        }
        .navbar-custom {
            background-color: #00a65a;
            border: none;
            border-radius: 0;
            margin-bottom: 0;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-nav > li > a {
            color: #fff;
        }
        .navbar-brand img {
            display: inline-block;
            height: 30px;
            margin-top: -5px;
            margin-right: 10px;
        }
        .hero {
            background: linear-gradient(rgba(0, 166, 90, 0.8), rgba(0, 166, 90, 0.8)), url('dist/img/bg pkl 1.jpeg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
        }
        .btn-custom {
            background-color: #fff;
            color: #00a65a;
            font-size: 18px;
            padding: 10px 30px;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 5px;
        }
        .btn-custom:hover {
            background-color: #f39c12;
            color: #fff;
            text-decoration: none;
        }
        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-weight: bold;
            color: #333;
        }
        .service-card {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s;
            height: 250px;
        }
        .service-card:hover {
            transform: translateY(-5px);
        }
        .service-card i {
            font-size: 50px;
            color: #00a65a;
            margin-bottom: 20px;
        }
        .service-card h4 {
            font-weight: bold;
            margin-bottom: 15px;
        }
        .req-box {
            background: #fff;
            padding: 20px;
            border-left: 5px solid #00a65a;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            height: 100%;
        }
        .req-box h4 {
            font-weight: bold;
            color: #00a65a;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .req-box ul {
            padding-left: 20px;
        }
        .req-box ul li {
            margin-bottom: 5px;
        }
        footer {
            background: #222;
            color: #ccc;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
        }
        .row-eq-height {
            display: flex;
            flex-wrap: wrap;
        }
        .row-eq-height > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-custom">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar" style="background-color: #fff;"></span>
                    <span class="icon-bar" style="background-color: #fff;"></span>
                    <span class="icon-bar" style="background-color: #fff;"></span>
                </button>
                <a class="navbar-brand" href="landing.php">
                    <img src="dist/img/logo kelurahan.png" alt="Logo"> POSDAS Alalak Selatan
                </a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#persyaratan">Persyaratan</a></li>
                    <li><a href="login.php" style="font-weight: bold; background: rgba(255,255,255,0.2); border-radius: 5px; padding: 10px 15px; margin-top: 5px; margin-left: 10px;">Login</a></li>
                    <li><a href="register.php" style="font-weight: bold; margin-top: 5px;">Daftar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Pelayanan Online Surat Desa dan Kelurahan (POSDAS)</h1>
            <p>Memudahkan masyarakat Kelurahan Alalak Selatan dalam mengurus surat menyurat secara online dengan cepat, mudah, dan transparan.</p>
            <a href="login.php" class="btn btn-custom">Ajukan Surat Sekarang</a>
            <a href="#persyaratan" class="btn btn-custom" style="background: transparent; border: 2px solid #fff; color: #fff;">Lihat Persyaratan</a>
        </div>
    </div>

    <!-- Layanan Kami -->
    <div class="container" id="layanan">
        <h2 class="section-title">Layanan Apa Saja Yang Ada?</h2>
        <div class="row row-eq-height">
            <div class="col-md-3 col-sm-6 mb-4" style="margin-bottom: 20px;">
                <div class="service-card">
                    <i class="fa fa-home"></i>
                    <h4>Surat Rumah</h4>
                    <p>Pembuatan Surat Keterangan Belum Memiliki Rumah untuk berbagai keperluan administrasi.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" style="margin-bottom: 20px;">
                <div class="service-card">
                    <i class="fa fa-file-text-o"></i>
                    <h4>Surat SKTM</h4>
                    <p>Pembuatan Surat Keterangan Tidak Mampu sebagai syarat bantuan atau keringanan biaya.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" style="margin-bottom: 20px;">
                <div class="service-card">
                    <i class="fa fa-heart"></i>
                    <h4>Surat Belum Nikah</h4>
                    <p>Pembuatan Surat Keterangan Belum Pernah Nikah untuk keperluan administrasi pernikahan, dll.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" style="margin-bottom: 20px;">
                <div class="service-card">
                    <i class="fa fa-file-archive-o"></i>
                    <h4>Surat Kematian</h4>
                    <p>Pembuatan Surat Keterangan Kematian untuk kepengurusan administrasi seperti ahli waris.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Persyaratan -->
    <div class="container" id="persyaratan">
        <h2 class="section-title">Persyaratan Setiap Layanan</h2>
        <div class="row row-eq-height">
            <div class="col-md-6" style="margin-bottom: 20px;">
                <div class="req-box">
                    <h4><i class="fa fa-home"></i> Surat Keterangan Belum Memiliki Rumah</h4>
                    <ul>
                        <li>Surat Pengantar RT / RW</li>
                        <li>Fotocopy Kartu Tanda Penduduk (KTP) Pemohon</li>
                        <li>Fotocopy Kartu Keluarga (KK) Pemohon</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6" style="margin-bottom: 20px;">
                <div class="req-box">
                    <h4><i class="fa fa-file-text-o"></i> Surat Keterangan Tidak Mampu (SKTM)</h4>
                    <ul>
                        <li>Surat Pengantar RT Tidak Mampu</li>
                        <li>Fotocopy KTP Orang Tua</li>
                        <li>Fotocopy KK Orang Tua</li>
                        <li>Surat Pengantar Keterangan Miskin</li>
                        <li>Fotocopy KTP Saksi 1</li>
                        <li>Fotocopy KTP Saksi 2</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6" style="margin-bottom: 20px;">
                <div class="req-box">
                    <h4><i class="fa fa-heart"></i> Surat Keterangan Belum Pernah Nikah</h4>
                    <ul>
                        <li>Surat Pengantar RT Belum Nikah</li>
                        <li>Fotocopy KTP Orang Tua</li>
                        <li>Fotocopy KK Orang Tua</li>
                        <li>Fotocopy KTP Bersangkutan</li>
                        <li>Fotocopy KK Bersangkutan</li>
                        <li>Fotocopy KTP Saksi 1</li>
                        <li>Fotocopy KTP Saksi 2</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6" style="margin-bottom: 20px;">
                <div class="req-box">
                    <h4><i class="fa fa-file-archive-o"></i> Surat Keterangan Kematian</h4>
                    <ul>
                        <li>Surat Pengantar Kematian dari RT</li>
                        <li>Fotocopy KTP yang Meninggal</li>
                        <li>Fotocopy Kartu Keluarga yang Meninggal</li>
                        <li>Fotocopy KTP Pelapor</li>
                        <li>Fotocopy Kartu Keluarga Pelapor</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Kelurahan Alalak Selatan. All Rights Reserved.</p>
            <p>Jl. Alalak Selatan, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan</p>
        </div>
    </footer>

    <script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
