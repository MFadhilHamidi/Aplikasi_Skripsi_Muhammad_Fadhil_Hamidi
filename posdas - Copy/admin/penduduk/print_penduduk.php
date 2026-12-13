<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ✅ CHECK LOGIN
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='../../login.php';</script>";
    exit;
}

$query = "SELECT * FROM tb_penduduk ORDER BY id_penduduk DESC";
$sql = $koneksi->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Penduduk - Kelurahan Alalak Selatan</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #000;
            background: #fff;
            margin: 20px;
        }
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .kop-surat img {
            width: 80px;
            height: auto;
        }
        .kop-teks {
            flex-grow: 1;
            text-align: center;
        }
        .kop-teks h3, .kop-teks h4, .kop-teks p {
            margin: 0;
            line-height: 1.3;
        }
        .kop-teks h3 { font-size: 18px; font-weight: bold; }
        .kop-teks h4 { font-size: 22px; font-weight: bold; }
        .kop-teks p { font-size: 14px; }
        
        .judul-laporan {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 13px;
        }
        .table-data th {
            text-align: center;
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .ttd-section {
            width: 300px;
            float: right;
            text-align: center;
            margin-top: 30px;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" class="btn btn-primary"><i class="fa fa-print"></i> Cetak Laporan</button>
        <button onclick="window.close()" class="btn btn-default"><i class="fa fa-times"></i> Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <img src="dist/img/logo kelurahan.png" alt="Logo">
        <div class="kop-teks">
            <h3>PEMERINTAH KOTA BANJARMASIN</h3>
            <h3>KECAMATAN BANJARMASIN UTARA</h3>
            <h4>KELURAHAN ALALAK SELATAN</h4>
            <p>Alamat : Jl. Alalak Selatan RT. 04 RW. 01 No. 01 Banjarmasin Kode Pos 70126</p>
        </div>
    </div>

    <div class="judul-laporan">
        Laporan Data Penduduk<br>
    </div>

    <table class="table-data">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>NIK</th>
                <th>Nama Lengkap</th>
                <th width="100">Jenis Kelamin</th>
                <th width="70">RT / RW</th>
                <th>Pekerjaan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if ($sql->num_rows > 0) {
                while($data = $sql->fetch_assoc()) {
                    $jk = ($data['jenis_kelamin'] == 'Laki-laki') ? 'Laki-laki' : 'Perempuan';
            ?>
            <tr>
                <td align="center"><?= $no++ ?></td>
                <td align="center"><?= $data['nik'] ?></td>
                <td><?= $data['nama'] ?></td>
                <td align="center"><?= $jk ?></td>
                <td align="center"><?= $data['rt'] ?> / <?= $data['rw'] ?></td>
                <td><?= $data['pekerjaan'] ?></td>
                <td align="center"><?= $data['status_penduduk'] ?></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='7' align='center'>Data penduduk tidak tersedia.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="ttd-section">
        <p>Banjarmasin, <?= date('d F Y') ?></p>
        <p>Lurah Alalak Selatan</p>
        <br><br><br><br>
        <p><b>_________________________</b></p>
    </div>

</body>
</html>