<?php
include "inc/koneksi.php"; // pastikan path ini benar ke koneksi database kamu

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tangkap semua input
    $wali_nama      = $_POST['wali_nama'];
    $wali_ttl       = $_POST['wali_ttl'];
    $wali_agama     = $_POST['wali_agama'];
    $wali_pekerjaan = $_POST['wali_pekerjaan'];
    $wali_alamat    = $_POST['wali_alamat'];
    $hubungan       = $_POST['hubungan'];

    $nama           = $_POST['nama'];
    $ttl            = $_POST['ttl'];
    $agama          = $_POST['agama'];
    $pekerjaan      = $_POST['pekerjaan'];
    $alamat         = $_POST['alamat'];

    $keperluan      = $_POST['keperluan'];
    $saksi1         = $_POST['saksi1'];
    $saksi2         = $_POST['saksi2'];
    $ketua_rt       = $_POST['ketua_rt'];
    $nomor          = $_POST['nomor'];
    $tanggal        = $_POST['tanggal'];

    // Simpan ke tabel tb_form_dokumen
    $sql = "INSERT INTO tb_form_dokumen 
            (wali_nama, wali_ttl, wali_agama, wali_pekerjaan, wali_alamat, hubungan, 
             nama, ttl, agama, pekerjaan, alamat, keperluan, saksi1, saksi2, ketua_rt, nomor, tanggal)
            VALUES (
            '$wali_nama', '$wali_ttl', '$wali_agama', '$wali_pekerjaan', '$wali_alamat', '$hubungan',
            '$nama', '$ttl', '$agama', '$pekerjaan', '$alamat', '$keperluan', 
            '$saksi1', '$saksi2', '$ketua_rt', '$nomor', '$tanggal')";

    if ($koneksi->query($sql)) {
        echo "<script>alert('Form berhasil dikirim ke admin.'); window.location.href='index.php?page=MyApp/data_form_dokumen';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . $koneksi->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Pengajuan Dokumen</title>
    <style>


        h2,
        h3 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 6px;
            margin-top: 3px;
            font-size: 13pt;
            border: 1px solid #aaa;
            border-radius: 6px;
        }

        textarea {
            resize: vertical;
            height: 70px;
        }

        button {
            margin-top: 25px;
            padding: 10px 25px;
            background-color: #007bff;
            color: white;
            font-size: 14pt;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        form {
            max-width: 850px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.2);
        }

        hr {
            border: 0;
            border-top: 2px solid #ccc;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <h2>Form Pengajuan Dokumen</h2>
    <form method="POST">
        <h3>Data Orang Tua / Wali</h3>
        <label>Nama</label><input type="text" name="wali_nama" required>
        <label>Tempat / Tanggal Lahir (Umur)</label><input type="text" name="wali_ttl">
        <label>Agama</label><input type="text" name="wali_agama">
        <label>Pekerjaan</label><input type="text" name="wali_pekerjaan">
        <label>Alamat</label><textarea name="wali_alamat"></textarea>
        <label>Hubungan keluarga dengan yang diterangkan</label><input type="text" name="hubungan">

        <hr>
        <h3>Data yang Diterangkan</h3>
        <label>Nama dan Bin / Binti</label><input type="text" name="nama">
        <label>Tempat / Tanggal Lahir (Umur)</label><input type="text" name="ttl">
        <label>Agama</label><input type="text" name="agama">
        <label>Pekerjaan</label><input type="text" name="pekerjaan">
        <label>Alamat</label><textarea name="alamat"></textarea>

        <hr>
        <h3>Lainnya</h3>
        <label>Untuk keperluan</label><textarea name="keperluan"></textarea>
        <label>Saksi 1</label><input type="text" name="saksi1">
        <label>Saksi 2</label><input type="text" name="saksi2">
        <label>Ketua RT</label><input type="text" name="ketua_rt">
        <label>Nomor</label><input type="text" name="nomor">
        <label>Tanggal</label><input type="date" name="tanggal">

        <button type="submit">Kirim Dokumen</button>
    </form>
</body>
</html>
