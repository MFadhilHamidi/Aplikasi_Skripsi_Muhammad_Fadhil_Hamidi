<?php
include "inc/koneksi.php";

// Set header for download if requested, otherwise display HTML for printing
if (isset($_GET['download']) && $_GET['download'] == 'doc') {
    header("Content-Type: application/vnd.ms-word");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("content-disposition: attachment;filename=" . date('d-m-Y') . "_laporan_data_rumah.doc");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelayanan Belum Memiliki Rumah</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            -webkit-print-color-adjust: exact;
        }

        .header {
            text-align: center;
            line-height: 1.2;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
            border-bottom: 3px double black;
        }

        .header img {
            position: absolute;
            top: 5px;
            left: 20px;
            width: 70px;
            height: auto;
        }

        .judul {
            font-weight: bold;
            text-align: center;
            font-size: 14pt;
            margin-top: 20px;
            margin-bottom: 20px;
            text-transform: uppercase;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .signature {
            float: right;
            text-align: center;
            margin-top: 30px;
            margin-right: 20px;
            width: 250px;
        }
        
        .no-print {
            display: none;
        }

        @media print {
            .no-print {
                display: none;
            }
            button {
                display: none;
            }
        }
    </style>
</head>

<body>
    
    <!-- Tombol Print (Hanya tampil di layar) -->
    <div style="text-align: right; margin-bottom: 20px;" class="no-print">
         <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 5px;">
            <i class="fa fa-print"></i> Cetak Laporan
        </button>
    </div>

    <!-- Header Sesuai Contoh -->
    <div class="header">
        <img src="dist/img/logo kelurahan.png" alt="Logo">
        <div style="font-size: 14pt; font-weight: bold;">PEMERINTAH KOTA BANJARMASIN</div>
        <div style="font-size: 14pt; font-weight: bold;">KECAMATAN BANJARMASIN UTARA</div>
        <div style="font-size: 18pt; font-weight: bold;">KELURAHAN ALALAK SELATAN</div>
        <div style="font-size: 11pt;">Komp. Dasamaya II RT.14 RW.02, Banjarmasin</div>
    </div>

    <div class="judul">LAPORAN DATA PELAYANAN BELUM MEMILIKI RUMAH</div>
    <div style="text-align: left; margin-bottom: 20px;">Laporan ini menyajikan jumlah pelayanan Surat Belum Memiliki Rumah yang telah di datakan</div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="100">ID Rumah</th>
                <th width="150">Nama Pemohon</th>
                <th width="100">NIK</th>
                <th>Alamat</th>
                <th width="120">Keperluan</th>
                <th width="120">Keperluan Bank</th>
                <th width="80">Status</th>
                <th width="80">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // Ambil semua data rumah, urutkan terbaru, join dengan tb_pengguna untuk ambil NIK
            $sql = $koneksi->query("SELECT r.*, p.nik as user_nik FROM tb_data_rumah r LEFT JOIN tb_pengguna p ON r.id_pengguna = p.id_pengguna ORDER BY r.id_rumah DESC");
            while ($data = $sql->fetch_assoc()) {
                
                // Konversi status jadi bahasa indonesia yang rapi
                $status_label = "";
                if ($data['status'] == "accepted") $status_label = "Diterima";
                elseif ($data['status'] == "denied") $status_label = "Ditolak";
                elseif ($data['status'] == "pending") $status_label = "Menunggu";
                elseif ($data['status'] == "pelayanan_cetak") $status_label = "Selesai Cetak";
                else $status_label = ucfirst($data['status']);

                // Gunakan NIK dari tabel pengguna (user_nik) jika ada, jika tidak gunakan fallback ke nik di tabel rumah kalau ada
                $nik_tampil = !empty($data['user_nik']) ? $data['user_nik'] : ($data['nik'] ?? '-');
            ?>
                <tr>
                    <td align="center"><?= $no++; ?></td>
                    <td align="center"><?= $data['id_rumah']; ?></td>
                    <td><?= htmlspecialchars($data['pemohon']); ?></td>
                    <td align="center"><?= htmlspecialchars($nik_tampil); ?></td>
                    <td><?= htmlspecialchars($data['kondisi']); // Kondisi/Alamat ?></td>
                    <td><?= htmlspecialchars($data['tujuan_keperluan'] ?? '-'); ?></td>
                    <td><?= !empty($data['keperluan']) ? htmlspecialchars($data['keperluan']) : 'Tidak ada' ?></td>
                    <td align="center"><?= $status_label; ?></td>
                    <td align="center"><?= date('d-m-Y'); // Tanggal Cetak ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="signature">
        <p>Banjarmasin, <?= date('d F Y'); ?></p>
        <p>Mengetahui,</p>
        <p><b>Lurrah Alalak Selatan</b></p>
        
        <?php
        // Mencari path qr code berdasarkan root index.php atau langsung
        $qr_path = __DIR__ . '/../../uploads_barcode/qr_lurah.png';
        if (!file_exists($qr_path)) {
            $qr_path = __DIR__ . '/../uploads_barcode/qr_lurah.png'; // Jika directory kedalaman 1
        }
        if (file_exists($qr_path)):
            $qr_data = base64_encode(file_get_contents($qr_path));
        ?>
            <img src="data:image/png;base64,<?= $qr_data ?>" style="width: 80px; margin: 10px 0;">
        <?php else: ?>
            <br><br><br><br><br>
        <?php endif; ?>
<p><b style="text-decoration: underline;">Muhammad Liga Syuhada, S.STP</b></p>
        <p>NIP. 19911121 201507 1 001</p>
    </div>

    <script>
        // Auto print saat load, lalu redirect setelah 1 detik agar dialog print sempat muncul
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.location.href = 'index.php?page=admin';
            }, 1000);
        }
    </script>
</body>

</html>
