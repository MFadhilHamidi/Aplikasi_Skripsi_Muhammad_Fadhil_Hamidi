<?php
include "../../inc/koneksi.php";
session_start();

if (!isset($_SESSION['ses_id']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas', 'Lurah'])) {
    echo "<script>alert('Akses ditolak!'); window.location='../../login.php';</script>";
    exit;
}

$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if (!$id && $action !== 'all') {
    echo "<script>window.location='../../index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

if ($action === 'all') {
    $q = $koneksi->query("SELECT p.*, u.nik as nik_user FROM tb_data_bnikah p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.status = 'verified'");
} else {
    $q = $koneksi->query("SELECT p.*, u.nik as nik_user FROM tb_data_bnikah p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.id_bnikah = '$id'");
}

$data_rows = [];
while ($d = $q->fetch_assoc()) {
    $data_rows[] = $d;
}

if (empty($data_rows)) {
    echo "<script>alert('Tidak ada data untuk dicetak.'); window.close();</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print Laporan Persetujuan Lurah</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #000;
            background: #fff;
            margin: 20px 40px;
        }
        .kop-surat {
            padding-bottom: 5px;
            margin-bottom: 20px;
            border-bottom: 3px double #000;
        }
        .kop-teks {
            text-align: center;
        }
        .kop-teks h3, .kop-teks h4, .kop-teks p {
            margin: 0;
            line-height: 1.3;
        }
        .kop-teks h3 { font-size: 18px; font-weight: normal; text-transform: uppercase; }
        .kop-teks h4 { font-size: 22px; font-weight: bold; text-transform: uppercase; }
        .kop-teks p { font-size: 14px; }
        
        .judul-laporan {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .deskripsi-laporan {
            text-align: justify;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .sub-judul {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 6px 5px;
            font-size: 13px;
        }
        .table-data th {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        .ttd-section {
            width: 300px;
            float: right;
            text-align: center;
            margin-top: 30px;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }
        @media print {
            .no-print { display: none; }
            @page {
                size: A4 portrait;
                margin: 0; /* Mencegah tercetaknya teks header/footer bawaan browser seperti URL dan Tanggal */
            }
            body {
                margin: 15mm; /* Mengembalikan margin untuk konten utama */
            }
        }
    </style>
</head>
<body onload="window.print()" onafterprint="if(window.history.length > 1) { window.history.back(); } else { window.close(); }">

    <div class="kop-surat">
        <table width="100%">
            <tr>
                <td width="120" align="center" valign="middle">
                    <img src="../../dist/img/logo kelurahan.png" alt="Logo" style="width: 85px;">
                </td>
                <td align="center" valign="middle">
                    <div class="kop-teks">
                        <h3>PEMERINTAH KOTA BANJARMASIN</h3>
                        <h3>KECAMATAN BANJARMASIN UTARA</h3>
                        <h4>KELURAHAN ALALAK SELATAN</h4>
                        <p>Alalak Selatan, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan</p>
                    </div>
                </td>
                <td width="120"></td>
            </tr>
        </table>
    </div>

    <div class="judul-laporan">
        Laporan Persetujuan Surat Keterangan Belum Pernah Nikah
    </div>
    
    <div class="deskripsi-laporan">
        Laporan ini menyajikan hasil verifikasi berkas permohonan Surat Keterangan Belum Pernah Nikah.
    </div>

    <div class="sub-judul">
        Hasil Verifikasi
    </div>

    <table class="table-data">
        <thead>
            <tr>
                <th>NO</th>
                <th>NIK</th>
                <th>NAMA PEMOHON</th>
                <th>KET. RT</th>
                <th>KTP</th>
                <th>KK</th>
                <th>KTP CALON</th>
                <th>KK CALON</th>
                <th>SAKSI 1</th>
                <th>SAKSI 2</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($data_rows as $d): 
            ?>
            <tr>
                <td align="center"><?= $no++ ?></td>
                <td align="center"><?= htmlspecialchars($d['nik_user'] ?? '-') ?></td>
                <td><?= htmlspecialchars($d['pemohon']) ?></td>
                <td align="center"><?= !empty($d['surat_rt']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
                <td align="center"><?= !empty($d['fotocopy_ktp']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
                <td align="center"><?= !empty($d['fotocopy_kk']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
                <td align="center"><?= !empty($d['ktp_bersangkutan']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
                <td align="center"><?= !empty($d['kk_bersangkutan']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
                <td align="center"><?= !empty($d['saksi_1']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
                <td align="center"><?= !empty($d['saksi_2']) ? 'Lengkap' : 'Tidak Lengkap' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="ttd-section">
        Banjarmasin, <?= date('d F Y') ?><br>
        Lurah Alalak Selatan,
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
<span class="ttd-nama">Muhammad Liga Syuhada, S.STP</span><br>
        NIP. 19911121 201507 1 001
    </div>

</body>
</html>
