<?php

// ============================================================

// âœ… SESSION & SECURITY

// ============================================================

if (session_status() === PHP_SESSION_NONE) session_start();

include "inc/koneksi.php";



if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {

    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='login.php';</script>";

    exit;

}



$user_level = $_SESSION['ses_level'];

$id_user    = $_SESSION['ses_id'];

$nama_user  = $_SESSION['ses_nama'] ?? '';



// ============================================================

// âœ… VALIDATE ID_MATI

// ============================================================

if (!isset($_GET['id'])) {

    echo "<script>alert('ID Mati tidak ditemukan!');window.location='?page=MyApp/data_mati';</script>";

    exit;

}

$id_mati = htmlspecialchars(trim($_GET['id']), ENT_QUOTES, 'UTF-8');







// ============================================================

// âœ… CHECK DATABASE EXISTENCE

// ============================================================

$cek = mysqli_query($koneksi, "SELECT * FROM tb_data_mati WHERE id_mati='$id_mati'");

if (mysqli_num_rows($cek) === 0) {

    $file = "history_mati_{$id_mati}.json";

    if (file_exists($file)) unlink($file);

    echo "<script>alert('âš ï¸ Data mati ini sudah dihapus.');window.location='?page=MyApp/data_mati';</script>";

    exit;

}

$db_data = mysqli_fetch_assoc($cek);



// ============================================================

// âœ… LOAD JSON HISTORY

// ============================================================

$history_file = "history_mati_{$id_mati}.json";

$latest_data = [];



if (file_exists($history_file)) {

    $data = json_decode(file_get_contents($history_file), true);

    if (is_array($data) && !empty($data)) $latest_data = end($data);

}

$form_state = $latest_data['form_state'] ?? 'draft';

$form_state = $latest_data['form_state'] ?? 'new';



// ============================================================

// âœ… FETCH PENDUDUK DATA UNTUK AUTOFILL

// ============================================================

$id_pengguna_mati = $db_data['id_pengguna'] ?? '';

$auto_data = [];

if (!empty($id_pengguna_mati)) {

    $q_penduduk = mysqli_query($koneksi, "SELECT p.*, u.nama_pengguna FROM tb_pengguna u LEFT JOIN tb_penduduk p ON u.nik = p.nik WHERE u.id_pengguna = '$id_pengguna_mati'");

    if ($q_penduduk && mysqli_num_rows($q_penduduk) > 0) {

        $auto_data = mysqli_fetch_assoc($q_penduduk);

    }

}



$default_pelapor = $db_data['pemohon'] ?? $auto_data['nama_pengguna'] ?? $auto_data['nama'] ?? '';
$default_hubungan = $db_data['keperluan'] ?? '';

// ============================================================
// âœ… FORCE PERSONAL DATA FROM DATABASE (MENGATASI DATA LAMA DI JSON)
// ============================================================
if (empty($latest_data['nik']) && !empty($default_pelapor)) $latest_data['nik'] = $default_pelapor;
if (empty($latest_data['keterangan']) && !empty($default_hubungan)) $latest_data['keterangan'] = $default_hubungan;





// ðŸ”’ Lock all forms for Pengunjung once they've pressed Simpan (draft or final)

$is_locked = (!in_array($user_level, ['Administrator', 'Petugas', 'Lurah']) && $form_state !== 'new');







// changed from status to form_state



// ============================================================

// âœ… HANDLE FORM SUBMISSION

// ============================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? 'save';

    $new_state = ($action === 'finalize') ? 'final' : 'draft';



    // Handle barcode (Automatis dari file system)
    $barcode_file = 'images/QR Code.png';



    $entry = [

        'id_mati'      => $id_mati,

        'nomor_surat'   => htmlspecialchars($_POST['nomor_surat'] ?? '', ENT_QUOTES),

        'tanggal_surat' => (in_array($user_level, ['Administrator', 'Petugas', 'Lurah']))

            ? htmlspecialchars($_POST['tanggal_surat'] ?? date('Y-m-d'), ENT_QUOTES)

            : ($latest_data['tanggal_surat'] ?? date('Y-m-d')),

        'nama'          => htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES),

        'ttl'           => htmlspecialchars($_POST['ttl'] ?? '', ENT_QUOTES),

        'jenkel'        => htmlspecialchars($_POST['jenkel'] ?? '', ENT_QUOTES),

        'suku'          => htmlspecialchars($_POST['suku'] ?? 'Indonesia', ENT_QUOTES),

        'agama'         => htmlspecialchars($_POST['agama'] ?? '', ENT_QUOTES),

        'status'        => htmlspecialchars($_POST['status'] ?? date('Y-m-d'), ENT_QUOTES),

        'pekerjaan'     => htmlspecialchars($_POST['pekerjaan'] ?? '', ENT_QUOTES),

        'nik'           => htmlspecialchars($_POST['nik'] ?? '', ENT_QUOTES),

        'alamat'        => htmlspecialchars($_POST['alamat'] ?? '', ENT_QUOTES),

        'keterangan'    => htmlspecialchars($_POST['keterangan'] ?? '', ENT_QUOTES),

        'keperluan'     => htmlspecialchars($_POST['keperluan'] ?? '', ENT_QUOTES),

        'barcode'       => $barcode_file,

        'created_at'    => date('d-F-Y H:i:s'),

        'form_state'    => $new_state

    ];



    $entries = file_exists($history_file)

        ? (json_decode(file_get_contents($history_file), true) ?: [])

        : [];

    $entries[] = $entry;

    file_put_contents($history_file, json_encode($entries, JSON_PRETTY_PRINT));



    // âœ… Simpan nomor surat ke database (agar auto increment berlanjut)

    if (!empty($_POST['nomor_surat'])) {

        $nomor_surat = mysqli_real_escape_string($koneksi, $_POST['nomor_surat']);

        mysqli_query($koneksi, "UPDATE tb_data_mati SET no_surat='$nomor_surat' WHERE id_mati='$id_mati'");

    }





    // ============================================================

    // âœ… UPDATE STATUS DI DATABASE (PETUGAS & ADMIN)

    // ============================================================

    if ($new_state === 'final') {

        $update_status = mysqli_query($koneksi, "UPDATE tb_data_mati SET status='pelayanan_cetak' WHERE id_mati='$id_mati'");

        if (!$update_status) {

            error_log("Gagal update status final untuk id_mati $id_mati: " . mysqli_error($koneksi));

        } else {
            kirim_notif_wa($koneksi, 'tb_data_mati', 'id_mati', $id_mati);
            kirim_notif_telegram($koneksi, 'tb_data_mati', 'id_mati', $id_mati);
            kirim_notif_email($koneksi, 'tb_data_mati', 'id_mati', $id_mati);
        }

    } elseif ($action === 'save') {

        if ($db_data['status'] === 'verified') {

            mysqli_query($koneksi, "UPDATE tb_data_mati SET status='accepted' WHERE id_mati='$id_mati'");

        }

    }



    $msg = ($new_state === 'final') ? 'âœ… Data final disimpan. File siap untuk di cetak!' : 'ðŸ’¾ Data sementara disimpan.';

    $redirect = "?page=MyApp/data_mati";

    echo "<script>alert('$msg');window.location='$redirect';</script>";

    exit;

}


// ============================================================
// âœ… PRINT MODE
// ============================================================
if (isset($_GET['print']) && $form_state === 'final') {
    $defaults = [
        'nomor_surat' => '', 'tanggal_surat' => date('Y-m-d'), 'nama' => '', 
        'jenkel' => '', 'alamat' => '', 'ttl' => '', 'suku' => '', 
        'agama' => '', 'status' => '', 'pekerjaan' => '', 'nik' => '', 
        'keterangan' => '', 'barcode' => ''
    ];
    extract(array_merge($defaults, $latest_data));
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Cetak Surat Kematian</title>
        <style>
            @page {
                size: A4;
                margin: 0;
            }

            body {
                font-family: "Times New Roman", serif;
                font-size: 11pt;
                margin: 30px 70px;
                line-height: 1.5;
                color: #000;
            }

            .header {
                text-align: center;
                line-height: 1.1;
                margin-bottom: 2px;
                position: relative;
            }

            .header img {
                position: absolute;
                top: -15px;
                left: 10px;
                width: 75px;
                height: auto;
            }

            .header b {
                display: block;
            }


            .double-underline {
                border-bottom: 3px double black;
                margin: 10px auto 2px auto;
                width: 100%;
            }

            .judul {
                font-weight: bold;
                text-decoration: underline;
                text-align: center;
                font-size: 13pt;
                margin-top: 15px;
                margin-bottom: 5px;
            }

            .nomor {
                text-align: center;
                margin-bottom: 25px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-left: 30px;
                margin-bottom: 15px;
            }

            td {
                vertical-align: bottom;
                padding: 4px 0;
            }
            
            .dotted-cell {
                border-bottom: 2px dotted #000;
            }

            .right {
                text-align: right;
            }

            .signature {
                float: right;
                width: 300px;
                text-align: center;
                margin-top: 40px;
                margin-right: 20px;
            }

            .signature u {
                font-weight: bold;
            }

            .footer {
                clear: both;
                font-size: 9pt;
                font-weight: bold;
                text-align: center;
                margin-top: 50px;
                color: #000;
            }

            /* Sembunyikan scrollbar agar tidak ikut tercetak */
            ::-webkit-scrollbar { display: none; }
            body { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    </head>

    <body onload="window.print();" onafterprint="if(window.history.length > 1) { window.history.back(); } else { window.close(); }">

        <div class="header">
            <img src="dist/img/logo kelurahan.png" alt="Logo Kelurahan">
            <b style="font-size: 14pt;">PEMERINTAH KOTA BANJARMASIN</b>
            <b style="font-size: 14pt;">KECAMATAN BANJARMASIN UTARA</b>
            <b style="font-size: 18pt;">KELURAHAN ALALAK SELATAN</b>
            <div style="font-size: 11pt; margin-top: 4px;">Komp. Dasamaya II RT.14 RW.02</div>
            <div class="double-underline"></div>
            <div style="border-bottom: 1px solid black; margin-top: 2px; margin-bottom: 15px;"></div>
        </div>

        <div class="judul">SURAT KEMATIAN</div>
        <div class="nomor">Nomor : <?= $nomor_surat ?></div>

        <p style="font-weight: bold; text-indent: 0; margin-bottom: 15px;">Yang bertanda tangan di bawah ini menerangkan bahwa :</p>

        <table>
            <tr>
                <td width="30%" style="padding-left: 30px; font-weight: bold;">Nama</td>
                <td width="5%" style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $nama ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold;">Jenis Kelamin</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $jenkel ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; vertical-align: top; padding-top: 6px; font-weight: bold;">Alamat</td>
                <td style="text-align: center; vertical-align: top; padding-top: 6px;">:</td>
                <td class="dotted-cell" style="line-height: 1.5;"><?= nl2br($alamat) ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold;">Umur</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $ttl ?></td>
            </tr>
            <tr>
                <td colspan="3" style="font-weight: bold; padding-top: 15px; padding-bottom: 5px;">
                    Telah meninggal dunia pada
                </td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold;">Hari</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $suku ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold;">Tanggal</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $status ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold;">Di</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $agama ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; vertical-align: top; padding-top: 6px; font-weight: bold;">Disebabkan karena</td>
                <td style="text-align: center; vertical-align: top; padding-top: 6px;">:</td>
                <td class="dotted-cell" style="line-height: 1.5;"><?= nl2br($pekerjaan) ?></td>
            </tr>
            <tr>
                <td colspan="3" style="font-weight: bold; padding-top: 15px; padding-bottom: 5px;">
                    Surat Keterangan ini dibuat atas dasar yang sebenarnya,
                </td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold;">Nama Pelapor</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $nik ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; font-weight: bold; line-height: 1.2;">Hubungan dengan yang<br>meninggal</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $keterangan ?></td>
            </tr>
        </table>

        <p style="font-weight: bold; margin-top: 25px;">Demikian keterangan ini diberikan agar dapat dipergunakan sebagaimana mestinya.</p>

        <div class="signature">
            <div style="margin-bottom: 5px;">Banjarmasin, <?= strftime('%d %B %Y', strtotime($tanggal_surat)) ?></div>
            <div style="font-weight: bold; margin-bottom: 10px;">Lurah,</div>
            
        <?php
        $qr_path = __DIR__ . '/../../images/QR Code.png';
        if (file_exists($qr_path)):
            $qr_data = base64_encode(file_get_contents($qr_path));
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $qr_path);
            finfo_close($finfo);
            $img_src = "data:$mime;base64,$qr_data";
        ?>
            <img src="<?= $img_src ?>" style="width: 80px; margin: 10px 0;">
        <?php else: ?>
            <br><br><br><br><br>
        <?php endif; ?>
            
            <div style="font-weight: bold; text-decoration: underline;">Muhammad Liga Syuhada, S.STP</div>
            <div style="font-weight: bold;">NIP. 19911121 201507 1 001</div>
        </div>

        <div class="footer">
            Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh<br>
            Balai Sertifikat Elektronik (BSrE), Badan Siber dan Sandi Negara.
        </div>
    </body>

    </html>
<?php exit;
} ?>

<!-- ============================================================
ðŸ”¹ MAIN FORM (PREMIUM UI)
============================================================ -->
<style>
    .stepper-wrapper { display: flex; justify-content: space-between; margin-bottom: 30px; position: relative; padding: 0 50px; }
    .stepper-wrapper::before { content: ''; position: absolute; top: 15px; left: 80px; right: 80px; height: 2px; background: #e0e0e0; z-index: 1; }
    .step { display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2; }
    .step-circle { width: 32px; height: 32px; border-radius: 50%; background: #fff; border: 2px solid #ccc; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; font-weight: bold; color: #ccc; }
    .step.active .step-circle { border-color: #3c8dbc; color: #3c8dbc; }
    .step.completed .step-circle { background: #3c8dbc; border-color: #3c8dbc; color: white; }
    .step-label { font-size: 12px; color: #888; font-weight: 600; text-align: center; }
    .step.active .step-label { color: #333; }
    
    .main-card { background: #fff; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 30px; border-top: 4px solid #3c8dbc; }
    .section-title { font-size: 16px; font-weight: 700; color: #333; margin-bottom: 20px; border-left: 4px solid #3c8dbc; padding-left: 10px; }
    .form-group label { font-size: 13px; color: #666; font-weight: 600; margin-bottom: 5px; }
    .form-control { border-radius: 6px; border: 1px solid #ddd; box-shadow: none; padding: 10px 12px; height: auto; }
    .form-control:focus { border-color: #3c8dbc; }
    
    .btn-custom { border-radius: 6px; font-weight: 600; padding: 10px 20px; transition: all 0.3s; }
    .btn-info-custom { background: #00c0ef; color: white; border: none; }
    .btn-info-custom:hover { background: #00acd6; color: white; }
    .btn-save { background: #00c0ef; color: white; border: none; }
    .btn-save:hover { background: #00acd6; color: white; }
    .btn-final { background: #00a65a; color: white; border: none; }
    .btn-final:hover { background: #008d4c; color: white; }
    .btn-cancel { background: #dd4b39; color: white; border: none; }
    .btn-cancel:hover { background: #d73925; color: white; }
    
    .readonly .form-control { background-color: #f9f9f9; pointer-events: none; }
</style>

    <div class="container" style="padding-top: 20px;">

        <!-- Stepper -->

        <div class="stepper-wrapper">

            <div class="step completed">

                <div class="step-circle"><i class="fa fa-check"></i></div>

                <div class="step-label">Proses Petugas</div>

            </div>

            <div class="step active">

                <div class="step-circle">2</div>

                <div class="step-label">Finalisasi Data</div>

            </div>

            <div class="step <?= ($form_state === 'final') ? 'active' : '' ?>">

                <div class="step-circle">3</div>

                <div class="step-label">Siap Cetak</div>

            </div>

        </div>



        <form method="POST" enctype="multipart/form-data" class="<?= ($is_locked ? 'readonly' : '') ?>">

            

            <?php if ($user_level === 'Petugas' || $user_level === 'Administrator' || $user_level === 'Lurah'): ?>

            <div class="main-card">

                <h4 style="margin-top:0; font-weight: 700; color: #3c8dbc; margin-bottom: 25px;"><i class="fa fa-folder-open"></i> Berkas Pemohon</h4>

                <div class="row">

                    <?php 

                    $files = [

                        'fotocopy_ktp' => 'KTP Alm',

                        'fotocopy_kk'  => 'KK Alm',

                        'surat_rt'     => 'Surat RT',

                        'ktp_pelapor'  => 'KTP Pelapor',

                        'saksi_1'      => 'KK Pelapor'

                    ];

                    foreach ($files as $col => $label): 

                        if (!empty($db_data[$col])):

                    ?>

                    <div class="col-md-4 text-center">

                        <div style="border: 1px solid #ddd; padding: 10px; border-radius: 8px; margin-bottom: 15px;">

                            <p style="font-weight: bold; margin-bottom: 10px;"><?= $label ?></p>

                            <?php 

                            $ext = strtolower(pathinfo($db_data[$col], PATHINFO_EXTENSION));

                            if (in_array($ext, ['jpg','jpeg','png','gif'])): 

                            ?>

                                <img src="uploads/<?= $db_data[$col] ?>" style="max-width: 100%; height: auto; border-radius: 4px; max-height: 250px; cursor: pointer;" onclick="window.open(this.src, '_self')">

                            <?php else: ?>

                                <a href="uploads/<?= $db_data[$col] ?>" target="_self" class="btn btn-info btn-sm"><i class="fa fa-download"></i> Lihat Berkas</a>

                            <?php endif; ?>

                        </div>

                    </div>

                    <?php 

                        endif;

                    endforeach; 

                    ?>

                </div>

            </div>

            <?php endif; ?>



            <div class="main-card">

                <?php if ($user_level === 'Administrator'): ?>

                <h4 style="margin-top:0; font-weight: 700; color: #3c8dbc; margin-bottom: 25px;"><i class="fa fa-cogs"></i> Konfigurasi Admin</h4>



                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Nomor Surat</label>
                            <div class="input-group">
                                <input type="text" id="no_surat" name="nomor_surat" class="form-control" value="<?= htmlspecialchars($latest_data['nomor_surat'] ?? '') ?>" placeholder="401/0002/RAH-ASN/2026">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info-custom btn-custom" onclick="generateNoSurat()"><i class="fa fa-magic"></i> Auto</button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Surat</label>
                            <div class="input-group">
                                <input type="date" name="tanggal_surat" class="form-control" value="<?= htmlspecialchars($latest_data['tanggal_surat'] ?? date('Y-m-d')) ?>">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <hr style="border-top: 1px dashed #eee; margin: 30px 0;">
                <?php endif; ?>

                <div class="row">
                    <!-- Kiri: Data Orang Meninggal -->

                    <div class="col-md-6">

                        <div class="section-title">Data Orang Meninggal</div>

                        

                        <div class="form-group">

                            <label>Nama Lengkap</label>

                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($latest_data['nama'] ?? '') ?>" required>

                        </div>

                        <div class="form-group">

                            <label>Umur / Tempat Tgl Lahir</label>

                            <input type="text" name="ttl" class="form-control" value="<?= htmlspecialchars($latest_data['ttl'] ?? '') ?>" required>

                        </div>

                        <div class="form-group">

                            <label>Jenis Kelamin</label>

                            <select name="jenkel" class="form-control" required>

                                <option value="">-- Pilih --</option>

                                <option value="Laki-laki" <?= (($latest_data['jenkel'] ?? '') === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>

                                <option value="Perempuan" <?= (($latest_data['jenkel'] ?? '') === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label>Alamat Lengkap</label>

                            <textarea name="alamat" class="form-control" rows="3" style="resize:vertical;"><?= htmlspecialchars($latest_data['alamat'] ?? '') ?></textarea>

                        </div>

                    </div>



                    <!-- Kanan: Waktu Meninggal & Pelapor -->

                    <div class="col-md-6">

                        <div class="section-title">Waktu & Tempat Meninggal</div>

                        

                        <div class="row">

                            <div class="col-xs-6">

                                <div class="form-group">

                                    <label>Hari</label>

                                    <select name="suku" class="form-control" required>

                                        <option value="">-- Pilih --</option>

                                        <option value="Senin" <?= (($latest_data['suku'] ?? '') === 'Senin') ? 'selected' : '' ?>>Senin</option>

                                        <option value="Selasa" <?= (($latest_data['suku'] ?? '') === 'Selasa') ? 'selected' : '' ?>>Selasa</option>

                                        <option value="Rabu" <?= (($latest_data['suku'] ?? '') === 'Rabu') ? 'selected' : '' ?>>Rabu</option>

                                        <option value="Kamis" <?= (($latest_data['suku'] ?? '') === 'Kamis') ? 'selected' : '' ?>>Kamis</option>

                                        <option value="Jumat" <?= (($latest_data['suku'] ?? '') === 'Jumat') ? 'selected' : '' ?>>Jum'at</option>

                                        <option value="Sabtu" <?= (($latest_data['suku'] ?? '') === 'Sabtu') ? 'selected' : '' ?>>Sabtu</option>

                                        <option value="Minggu" <?= (($latest_data['suku'] ?? '') === 'Minggu') ? 'selected' : '' ?>>Minggu</option>

                                    </select>

                                </div>

                            </div>

                            <div class="col-xs-6">

                                <div class="form-group">

                                    <label>Tanggal</label>

                                    <input type="date" name="status" class="form-control" value="<?= htmlspecialchars($latest_data['status'] ?? date('Y-m-d')) ?>">

                                </div>

                            </div>

                        </div>

                        <div class="form-group">

                            <label>Wilayah / Tempat Meninggal</label>

                            <input type="text" name="agama" class="form-control" value="<?= htmlspecialchars($latest_data['agama'] ?? '') ?>">

                        </div>

                        <div class="form-group">

                            <label>Penyebab Kematian</label>

                            <input type="text" name="pekerjaan" class="form-control" value="<?= htmlspecialchars($latest_data['pekerjaan'] ?? '') ?>">

                        </div>

                    </div>

                </div>



                <hr style="border-top: 1px dashed #eee; margin: 20px 0;">



                <div class="row">

                    <div class="col-md-12">

                        <div class="section-title">Data Pelapor</div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Nama Pelapor</label>
                                    <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars(!empty($latest_data['nik']) ? $latest_data['nik'] : $default_pelapor) ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Hubungan Dengan Yang Meninggal</label>
                                    <input type="text" name="keterangan" class="form-control" value="<?= htmlspecialchars(!empty($latest_data['keterangan']) ? $latest_data['keterangan'] : $default_hubungan) ?>">
                                </div>
                            </div>

                        </div>

                    </div>

                </div>



                <div class="text-center" style="margin-top: 30px;">

                    <?php if ($user_level === 'Administrator' || $user_level === 'Petugas'): ?>

                        <button type="submit" name="action" value="save" class="btn btn-save btn-custom"><i class="fa fa-save"></i> Simpan Data</button>

                        <?php if ($user_level === 'Administrator'): ?>

                            <button type="submit" name="action" value="finalize" class="btn btn-final btn-custom"><i class="fa fa-check-circle"></i> Simpan Cetak</button>

                            <a href="admin/mati/deny_mati.php?id=<?= $id_mati ?>" class="btn btn-cancel btn-custom" onclick="return confirm('Apakah Anda yakin ingin menolak berkas ini?')"><i class="fa fa-times"></i> Tolak</a>

                        <?php endif; ?>

                    <?php endif; ?>

                    <button type="button" onclick="history.back()" class="btn btn-cancel btn-custom"><i class="fa fa-arrow-left"></i> Kembali</button>

                    

                    <?php if ($form_state === 'final'): ?>

                        <a href="?page=MyApp/form_cetak_mati&id=<?= $id_mati ?>&print=true" class="btn btn-success btn-custom" style="background:#28a745; border:none;"><i class="fa fa-print"></i> Pratinjau Surat</a>

                    <?php endif; ?>

                </div>



            </div>

        </form>

    </div>



    <script>

        function generateNoSurat() {

            fetch('admin/mati/generate_surat_mati.php')

                .then(response => {

                    if (!response.ok) throw new Error('Network response was not ok');

                    return response.text();

                })

                .then(noSurat => {

                    document.getElementById('no_surat').value = noSurat.trim();

                })

                .catch(() => alert('âš ï¸ Gagal membuat nomor surat otomatis.'));

        }

    </script>





