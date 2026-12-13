<?php
// ========================
// 🔹 Fungsi bantu
// ========================
function isiAtauTitik($teks, $panjang = 0)
{
    return !empty(trim($teks)) ? htmlspecialchars($teks) : str_repeat(".", $panjang);
}

// ========================
// 🔹 Proses saat form dikirim
// ========================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor_surat   = isiAtauTitik($_POST['nomor_surat']);
    $tanggal_surat = !empty($_POST['tanggal_surat']) ? date('d F Y', strtotime($_POST['tanggal_surat'])) : str_repeat(".", 20);
    $nama          = isiAtauTitik($_POST['nama']);
    $ttl           = isiAtauTitik($_POST['ttl']);
    $jenkel        = isiAtauTitik($_POST['jenkel']);
    $suku          = isiAtauTitik($_POST['suku']);
    $agama         = isiAtauTitik($_POST['agama']);
    $status        = isiAtauTitik($_POST['status']);
    $pekerjaan     = isiAtauTitik($_POST['pekerjaan']);
    $nik           = isiAtauTitik($_POST['nik']);
    $alamat        = isiAtauTitik($_POST['alamat']);
    $keterangan    = ($_POST['keterangan']);
    $keperluan     = ($_POST['keperluan']);
    $barcode_file  = isset($_FILES['barcode']['tmp_name']) && $_FILES['barcode']['tmp_name'] != '' ? $_FILES['barcode']['tmp_name'] : null;

    // 🔹 Simpan ke file JSON sebagai riwayat
    $history_file = 'history_rumah.json';
    $new_entry = [
        'nomor_surat'   => $nomor_surat,
        'tanggal_surat' => $tanggal_surat,
        'nama'          => $nama,
        'ttl'           => $ttl,
        'jenkel'        => $jenkel,
        'suku'          => $suku,
        'agama'         => $agama,
        'status'        => $status,
        'pekerjaan'     => $pekerjaan,
        'nik'           => $nik,
        'alamat'        => $alamat,
        'keperluan'     => $keperluan,
        'keterangan'    => $keterangan,
        'created_at'    => date('Y-m-d H:i:s')
    ];

    $history_data = [];
    if (file_exists($history_file)) {
        $json_data = file_get_contents($history_file);
        $history_data = json_decode($json_data, true);
        if (!is_array($history_data)) $history_data = [];
    }
    $history_data[] = $new_entry;
    file_put_contents($history_file, json_encode($history_data, JSON_PRETTY_PRINT));
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Cetak Surat Keterangan Belum Memiliki Rumah</title>
        <style>
            @page {
                size: A4;
                margin: 0;
            }

            body {
                font-family: "Times New Roman", serif;
                font-size: 11pt;
                margin: 25px 70px;
                line-height: 1.6;
            }

            .header {
                text-align: center;
                line-height: 1.2;
                margin-bottom: 5px;
            }

            .header img {
                position: absolute;
                top: -3px;
                left: -4px;
                width: 120px;
                height: 160px;
            }

            .header b {
                display: block;
            }


            .double-underline {
                border-bottom: 3px double black;
                margin: 6px auto 4px auto;
                width: 100%;
            }

            .judul {
                font-weight: bold;
                text-decoration: underline;
                text-align: center;
                font-size: 13pt;
                margin-top: 0;
            }

            .nomor {
                text-align: center;
                margin-bottom: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            td {
                vertical-align: top;
                padding: 2px 0;
            }

            .right {
                text-align: right;
            }

            .barcode {
                position: absolute;
                right: 90px;
                bottom: 120px;
                width: 120px;
            }

            .signature {
                text-align: right;
                margin-top: 30px;
                margin-right: 60px;
            }

            .signature u {
                font-weight: bold;
            }

            .footer {
                font-size: 9pt;
                font-weight: bold;
                text-align: center;
                margin-top: 20px;
                color: #444;
            }
        </style>
    </head>

    <body onload="window.print(); setTimeout(function(){ window.location.href='?page=MyApp/cetak_surat_rumah'; }, 1000);">

        <div class="header">
            <img src="dist/img/logo-fotocopy.png" alt="Logo Kelurahan">
            <b style="font-size: 14pt;">PEMERINTAH KOTA BANJARMASIN</b>
            <b style="font-size: 14pt;">KECAMATAN BANJARMASIN UTARA</b>
            <b style="font-size: 18pt;">KELURAHAN ALALAK SELATAN</b>
            <b style="margin-top: 8px;"></b>
            <div style="font-size: 11pt;">Komp. Dasamaya II RT.14 RW.02</div>
            <div class="double-underline"></div>
            <br>
        </div>

        <div class="judul">SURAT KETERANGAN BELUM MEMILIKI RUMAH</div>
        <div class="nomor">Nomor : <?= $nomor_surat ?></div>

        <p>Yang bertanda tangan di bawah ini Lurah Alalak Selatan menerangkan bahwa :</p>

        <table>
            <tr>
                <td width="35%" style="padding-left: 40px;">Nama</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $nama ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Tempat/Tanggal Lahir</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $ttl ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Jenis Kelamin</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $jenkel ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Suku / Bangsa</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $suku ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Agama</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $agama ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Status</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $status ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Pekerjaan</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $pekerjaan ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Nomor KTP / SIM</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $nik ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 40px;">Alamat</td>
                <td style="padding-left: 40px;">:
                    <span style="display: inline-block; border-bottom: 1px dotted black; width: 350px;  line-height: 1.2; "><?= $alamat ?></span>
                </td>
            </tr>
        </table>

        <p></p>
        <p style="font-weight: bold;">Diterangkan bahwa nama tersebut di atas :</p>
        <p style="margin-top: -10px;"><?= $keterangan ?></p>
        <p></p>

        <p style="font-weight: bold;">Surat keterangan ini diberikan untuk keperluan:</p>
        <p style="margin-top: -10px;"><?= $keperluan ?></p>
        <p></p>

        <p style="font-weight: bold; margin-top: 40px;">Demikian keterangan ini diberikan agar dapat dipergunakan sebagaimana mestinya.</p>

        <div class="signature">
            <p>Banjarmasin, <?= $tanggal_surat ?></p>
            <p style="margin-right: 60px; font-weight: bold;">Lurah,</p>
            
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
<p style="margin-right: -25px; font-weight: bold;  text-decoration: underline;">Muhammad Liga Syuhada, S.STP</p>
            <p style="margin-top: -15px; font-weight: bold;"> NIP. 19911121 201507 1 001</p>
        </div>

        <?php if ($barcode_file): ?>
            <div class="barcode">
                <img src="data:image/png;base64,<?= base64_encode(file_get_contents($barcode_file)) ?>" width="120">
            </div>
        <?php endif; ?>

        <div class="footer">
            Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh<br>
            Balai Sertifikat Elektronik (BSrE), Badan Siber dan Sandi Negara.
        </div>
    </body>

    </html>
<?php
    // ========================
    // 🔹 Jika tidak POST (Form Input)
    // ========================
} else {
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Form Surat Keterangan Belum Memiliki Rumah</title>
        <style>
            body {
                font-family: Arial, sans-serif;
            }

            h2 {
                text-align: center;
            }

            label {
                display: block;
                margin-top: 10px;
                font-weight: bold;
            }

            input,
            textarea,
            select {
                width: 100%;
                padding: 7px;
                border: 1px solid #ccc;
                border-radius: 4px;
            }

            button {
                margin-top: 15px;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                background-color: #007bff;
                color: white;
                cursor: pointer;
            }

            button:hover {
                background-color: #0056b3;
            }

            .btn-history {
                display: inline-block;
                background: #28a745;
                color: white;
                padding: 10px 20px;
                text-decoration: none;
                border-radius: 5px;
                margin-top: 10px;
            }

            .btn-history:hover {
                background: #1e7e34;
            }
        </style>
    </head>

    <body>
        <form method="POST" enctype="multipart/form-data">
            <h2>Cetak Surat Keterangan Belum Memiliki Rumah</h2>

            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat">

            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat">

            <label>Nama</label>
            <input type="text" name="nama">

            <label>Tempat / Tanggal Lahir</label>
            <input type="text" name="ttl">

            <label>Jenis Kelamin</label>
            <select name="jenkel">
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <label>Suku / Bangsa</label>
            <input type="text" name="suku" value="Indonesia">

            <label>Agama</label>
            <input type="text" name="agama">

            <label>Status</label>
            <input type="text" name="status">

            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan">

            <label>Nomor KTP / SIM</label>
            <input type="text" name="nik">

            <label>Alamat</label>
            <textarea name="alamat" rows="3"></textarea>

            <label>Keterangan Tambahan</label>
            <textarea name="keterangan" rows="3" placeholder="Contoh: benar warga RT.06 RW.01 ..."></textarea>

            <label>Keperluan</label>
            <textarea name="keperluan" rows="2" placeholder="Contoh: pengajuan KPR di Bank BTN"></textarea>

            <label>Unggah Barcode</label>
            <input type="file" name="barcode" accept="image/png, image/jpeg">

            <button type="submit">🖨️ Cetak Surat</button>
            <a href="?page=MyApp/history_rumah" class="btn-history">📜 Lihat Riwayat</a>
        </form>
    </body>

    </html>
<?php } ?>