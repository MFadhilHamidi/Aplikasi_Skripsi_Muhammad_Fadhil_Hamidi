<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../inc/koneksi.php";

// CHECK LOGIN
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='../../login.php';</script>";
    exit;
}

function getCount($koneksi, $table) {
    try {
        $res = $koneksi->query("SELECT COUNT(*) FROM $table");
        if ($res) {
            $row = $res->fetch_array();
            return $row[0];
        }
    } catch (Exception $e) {
        // Abaikan
    }
    return 0;
}

$c_bnikah = getCount($koneksi, 'tb_data_bnikah');
$c_mampu = getCount($koneksi, 'tb_data_mampu');
$c_mati = getCount($koneksi, 'tb_data_mati');
$c_rumah = getCount($koneksi, 'tb_data_rumah');
$total_surat = $c_bnikah + $c_mampu + $c_mati + $c_rumah;

$c_pengaduan = getCount($koneksi, 'tb_pengaduan');
$c_pengumuman = getCount($koneksi, 'tb_pengumuman');
$c_kegiatan = getCount($koneksi, 'tb_kegiatan');
$c_arsip = getCount($koneksi, 'tb_arsip');
$c_penduduk = getCount($koneksi, 'tb_penduduk');

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Aktivitas Sistem - Kelurahan Alalak Selatan</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #000;
            background: #fff;
        }
        .kop-surat {
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            position: relative;
        }
        .kop-surat::after {
            content: "";
            position: absolute;
            bottom: -6px;
            left: 0;
            right: 0;
            border-bottom: 1px solid #000;
        }
        .kop-teks {
            text-align: center;
        }
        .kop-teks h3, .kop-teks h4, .kop-teks p {
            margin: 0;
            line-height: 1.3;
        }
        .kop-teks h3 { font-size: 20px; font-weight: normal; }
        .kop-teks h4 { font-size: 22px; font-weight: bold; }
        .kop-teks p { font-size: 15px; }
        
        .judul-laporan {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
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
        
        .rekap-title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 14px;
            vertical-align: middle;
        }
        .table-data th {
            text-align: center;
            font-weight: bold;
            font-size: 15px;
            background-color: #f2f2f2;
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
                size: auto;
                margin: 0mm;
            }
            body {
                margin: 10mm;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" class="btn btn-primary"><i class="fa fa-print"></i> Cetak Laporan</button>
        <button onclick="window.close()" class="btn btn-default"><i class="fa fa-times"></i> Tutup</button>
    </div>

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
        LAPORAN AKTIVITAS SISTEM
    </div>
    
    <div class="deskripsi-laporan">
        Laporan ini menyajikan hasil pelayanan administrasi untuk berbagai layanan yang diberikan oleh Pemerintah Kota Banjarmasin, Kecamatan Banjarmasin Utara, khususnya wilayah Kelurahan Alalak Selatan. Laporan ini didasarkan pada data yang terkumpul selama masa pelayanan yang diakses langsung dan diolah menjadi rekapan informasi secara sistem.
    </div>

    <div class="sub-judul">
        Hasil Terperinci
    </div>

    <div class="rekap-title">
        Rekapitulasi Data Aktivitas Sistem
    </div>

    <table class="table-data">
        <thead>
            <tr>
                <th width="50">NO</th>
                <th>JENIS AKTIVITAS / KEGIATAN</th>
                <th width="200">JUMLAH (KALI/DATA)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">1</td>
                <td>Pelayanan Surat Keterangan</td>
                <td align="center"><b><?= $total_surat ?></b></td>
            </tr>
            <tr>
                <td align="center">2</td>
                <td>Pengaduan Masyarakat yang Dibuat</td>
                <td align="center"><b><?= $c_pengaduan ?></b></td>
            </tr>
            <tr>
                <td align="center">3</td>
                <td>Pengumuman yang Dibuat</td>
                <td align="center"><b><?= $c_pengumuman ?></b></td>
            </tr>
            <tr>
                <td align="center">4</td>
                <td>Kegiatan Kelurahan yang Dilaksanakan</td>
                <td align="center"><b><?= $c_kegiatan ?></b></td>
            </tr>
            <tr>
                <td align="center">5</td>
                <td>Arsip Surat Masuk/Keluar yang Dikelola</td>
                <td align="center"><b><?= $c_arsip ?></b></td>
            </tr>
            <tr>
                <td align="center">6</td>
                <td>Data Penduduk yang Terdaftar</td>
                <td align="center"><b><?= $c_penduduk ?></b></td>
            </tr>
        </tbody>
    </table>

    <hr style="border: 0; border-top: 1px solid #000; margin-bottom: 20px;">
    
    <div class="deskripsi-laporan">
        Hasil ini menunjukkan tingkat pelayanan yang sesuai terhadap program dan fasilitas yang diberikan. Dengan performa yang terukur ini, diharapkan pelayanan Kelurahan dapat terus ditingkatkan agar senantiasa memenuhi harapan masyarakat. Kami berkomitmen untuk terus mendengarkan masukan dari masyarakat dan menggunakan data laporan ini untuk merancang langkah-langkah perbaikan yang diperlukan. Terima kasih atas partisipasi aktif masyarakat dalam mewujudkan kepemerintahan yang baik.
    </div>

    <div class="ttd-section">
        <p>Banjarmasin, <?= date('d F Y') ?></p>
        <p>Lurah Alalak Selatan,</p>
        
                <?php
        $qr_path = '';
        if (isset($_GET['qr_id'])) {
            $qr_id = (int)$_GET['qr_id'];
            $q_qr = mysqli_query($koneksi, "SELECT file_qr FROM tb_laporan_qr WHERE id_qr = '$qr_id'");
            if ($q_qr && mysqli_num_rows($q_qr) > 0) {
                $data_qr = mysqli_fetch_assoc($q_qr);
                $qr_path = __DIR__ . '/../../' . $data_qr['file_qr'];
            }
        }
        
        if ($qr_path != '' && file_exists($qr_path) && !is_dir($qr_path)):
            $qr_data = base64_encode(file_get_contents($qr_path));
        ?>
            <img src="data:image/png;base64,<?= $qr_data ?>" style="width: 80px; margin: 10px 0;">
        <?php else: ?>
            <br><br><br><br><br>
        <?php endif; ?>
<p class="ttd-nama">Muhammad Liga Syuhada, S.STP</p>
        <p>NIP. 19911121 201507 1 001</p>
    </div>

</body>
</html>
