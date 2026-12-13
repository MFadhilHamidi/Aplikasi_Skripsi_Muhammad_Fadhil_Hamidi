<?php
include "inc/koneksi.php";

// Pastikan parameter id dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data berdasarkan id_form
    $sql = $koneksi->query("SELECT * FROM tb_form_dokumen WHERE id_form='$id'");
    $data = $sql->fetch_assoc();

    if (!$data) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-danger'>ID form tidak ditemukan!</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Form Dokumen</title>
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        p strong {
            display: inline-block;
            width: 250px;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h2 class="text-center">Detail Data Form Dokumen</h2>

        <div class="card">
            <div class="card-body">
                <h4>Data Orang Tua / Wali</h4>
                <p><strong>Nama:</strong> <?= htmlspecialchars($data['wali_nama']); ?></p>
                <p><strong>Tempat / Tanggal Lahir:</strong> <?= htmlspecialchars($data['wali_ttl']); ?></p>
                <p><strong>Agama:</strong> <?= htmlspecialchars($data['wali_agama']); ?></p>
                <p><strong>Pekerjaan:</strong> <?= htmlspecialchars($data['wali_pekerjaan']); ?></p>
                <p><strong>Alamat:</strong> <?= htmlspecialchars($data['wali_alamat']); ?></p>
                <p><strong>Hubungan Keluarga:</strong> <?= htmlspecialchars($data['hubungan']); ?></p>

                <hr>
                <h4>Data yang Diterangkan</h4>
                <p><strong>Nama dan Bin / Binti:</strong> <?= htmlspecialchars($data['nama']); ?></p>
                <p><strong>Tempat / Tanggal Lahir:</strong> <?= htmlspecialchars($data['ttl']); ?></p>
                <p><strong>Agama:</strong> <?= htmlspecialchars($data['agama']); ?></p>
                <p><strong>Pekerjaan:</strong> <?= htmlspecialchars($data['pekerjaan']); ?></p>
                <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']); ?></p>

                <hr>
                <h4>Keterangan Lainnya</h4>
                <p><strong>Untuk Keperluan:</strong> <?= htmlspecialchars($data['keperluan']); ?></p>
                <p><strong>Saksi 1:</strong> <?= htmlspecialchars($data['saksi1']); ?></p>
                <p><strong>Saksi 2:</strong> <?= htmlspecialchars($data['saksi2']); ?></p>
                <p><strong>Ketua RT:</strong> <?= htmlspecialchars($data['ketua_rt']); ?></p>
                <p><strong>Nomor:</strong> <?= htmlspecialchars($data['nomor']); ?></p>
                <p><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($data['tanggal'])); ?></p>
            </div>
        </div>

        <div class="mt-3 text-center">
            <a href="?page=MyApp/data_form_dokumen" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>

</html>