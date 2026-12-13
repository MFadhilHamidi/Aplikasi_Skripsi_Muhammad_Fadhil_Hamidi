<?php
// Ambil data dari form
$wali_nama    = $_POST['wali_nama'] ?? '';
$wali_ttl     = $_POST['wali_ttl'] ?? '';
$wali_agama   = $_POST['wali_agama'] ?? '';
$wali_pekerjaan = $_POST['wali_pekerjaan'] ?? '';
$wali_alamat  = $_POST['wali_alamat'] ?? '';
$hubungan     = $_POST['hubungan'] ?? '';

$nama         = $_POST['nama'] ?? '';
$ttl          = $_POST['ttl'] ?? '';
$agama        = $_POST['agama'] ?? '';
$pekerjaan    = $_POST['pekerjaan'] ?? '';
$alamat       = $_POST['alamat'] ?? '';

$keperluan    = $_POST['keperluan'] ?? '';
$saksi1       = $_POST['saksi1'] ?? '';
$saksi2       = $_POST['saksi2'] ?? '';
$ketua_rt     = $_POST['ketua_rt'] ?? '';

$nomor        = $_POST['nomor'] ?? '';
$tanggal      = $_POST['tanggal'] ?? '';

// Jika optional kosong, isi dengan titik-titik
function dot($val, $panjang = 40)
{
    return !empty(trim($val)) ? $val : str_repeat(".", $panjang);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Pernyataan</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 50px;
        }

        .center {
            text-align: center;
        }

        .justify {
            text-align: justify;
        }

        .ttd {
            width: 100%;
            margin-top: 50px;
        }

        .ttd td {
            vertical-align: top;
            text-align: center;
        }

        .materai {
            margin-top: 40px;
            text-align: center;
        }

        .btn-print {
            margin: 20px 0;
        }
    </style>
</head>

<body>

    <div class="btn-print">
        <button onclick="window.print()">🖨 Print Surat</button>
        <a href="index.php?page=MyApp/form_surat">
            <button type="button">⬅ Kembali</button>
        </a>
    </div>

    <h2 class="center">SURAT PERNYATAAN</h2>
    <p class="center">Nomor: <?= dot($nomor, 20) ?></p>

    <p class="justify">Yang bertanda tangan di bawah ini:</p>
    <table>
        <tr>
            <td width="200">Nama</td>
            <td>: <?= dot($wali_nama) ?></td>
        </tr>
        <tr>
            <td>Tempat/Tgl Lahir (Umur)</td>
            <td>: <?= dot($wali_ttl) ?></td>
        </tr>
        <tr>
            <td>Agama</td>
            <td>: <?= dot($wali_agama) ?></td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td>: <?= dot($wali_pekerjaan) ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: <?= dot($wali_alamat) ?></td>
        </tr>
        <tr>
            <td>Hubungan keluarga</td>
            <td>: <?= dot($hubungan) ?></td>
        </tr>
    </table>

    <p class="justify">Menyatakan dengan sesungguhnya bahwa anak / keluarga saya:</p>
    <table>
        <tr>
            <td width="200">Nama dan Bin/Binti</td>
            <td>: <?= dot($nama) ?></td>
        </tr>
        <tr>
            <td>Tempat/Tgl Lahir (Umur)</td>
            <td>: <?= dot($ttl) ?></td>
        </tr>
        <tr>
            <td>Agama</td>
            <td>: <?= dot($agama) ?></td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td>: <?= dot($pekerjaan) ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: <?= dot($alamat) ?></td>
        </tr>
    </table>

    <p class="justify">Dengan ini menyatakan bahwa benar yang bersangkutan belum pernah menikah.</p>

    <p class="justify">Surat pernyataan ini dibuat untuk keperluan: <?= dot($keperluan, 50) ?></p>

    <p class="justify">Demikian surat pernyataan ini dibuat dengan sebenar-benarnya, dan apabila di kemudian hari terdapat keterangan yang tidak benar, saya bersedia dituntut sesuai hukum yang berlaku.</p>

    <br><br>
    <table class="ttd">
        <tr>
            <td>
                Saksi I<br><br><br><br>
                (<?= dot($saksi1, 20) ?>)
            </td>
            <td>
                Saksi II<br><br><br><br>
                (<?= dot($saksi2, 20) ?>)
            </td>
            <td>
                Banjarmasin, <?= dot($tanggal, 20) ?><br>
                Yang Membuat Pernyataan<br><br><br><br>
                (<?= dot($nama, 20) ?>)
            </td>
        </tr>
    </table>

    <div class="materai">
        <p>Materai 10000</p>
    </div>

    <br><br>
    <div style="text-align:right;">
        Ketua RT<br><br><br><br>
        (<?= dot($ketua_rt, 20) ?>)
    </div>

</body>

</html>