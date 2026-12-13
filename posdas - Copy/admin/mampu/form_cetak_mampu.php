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
// âœ… VALIDATE ID_MAMPU
// ============================================================
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Mampu tidak ditemukan!');window.location='?page=MyApp/data_mampu';</script>";
    exit;
}
$id_mampu = htmlspecialchars(trim($_GET['id']), ENT_QUOTES, 'UTF-8');



// ============================================================
// âœ… CHECK DATABASE EXISTENCE
// ============================================================
$cek = mysqli_query($koneksi, "SELECT * FROM tb_data_mampu WHERE id_mampu='$id_mampu'");
if (mysqli_num_rows($cek) === 0) {
    $file = "history_mampu_{$id_mampu}.json";
    if (file_exists($file)) unlink($file);
    echo "<script>alert('âš ï¸ Data mampu ini sudah dihapus.');window.location='?page=MyApp/data_mampu';</script>";
    exit;
}
$db_data = mysqli_fetch_assoc($cek);

// ============================================================
// âœ… LOAD JSON HISTORY
// ============================================================
$history_file = "history_mampu_{$id_mampu}.json";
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
$id_pengguna_mampu = $db_data['id_pengguna'] ?? '';
$auto_data = [];
if (!empty($id_pengguna_mampu)) {
    $q_penduduk = mysqli_query($koneksi, "SELECT p.*, u.nama_pengguna FROM tb_pengguna u LEFT JOIN tb_penduduk p ON u.nik = p.nik WHERE u.id_pengguna = '$id_pengguna_mampu'");
    if ($q_penduduk && mysqli_num_rows($q_penduduk) > 0) {
        $auto_data = mysqli_fetch_assoc($q_penduduk);
    }
}

$default_nama = $auto_data['nama_pengguna'] ?? $auto_data['nama'] ?? '';
$default_ttl = (!empty($auto_data['tempat_lahir']) && !empty($auto_data['tgl_lahir'])) ? $auto_data['tempat_lahir'] . ', ' . $auto_data['tgl_lahir'] : '';
$default_jenkel = $auto_data['jenis_kelamin'] ?? '';
$default_agama = $auto_data['agama'] ?? '';
$default_status = $auto_data['status_perkawinan'] ?? '';
$default_pekerjaan = $auto_data['pekerjaan'] ?? '';
$default_nik = $auto_data['nik'] ?? '';
$default_alamat = $auto_data['alamat'] ?? '';
$default_suku = 'Indonesia';

// ============================================================
// âœ… FORCE PERSONAL DATA FROM DATABASE (MENGATASI DATA LAMA DI JSON)
// ============================================================
if (!empty($default_nama)) $latest_data['nama'] = $default_nama;
if (!empty($default_ttl)) $latest_data['ttl'] = $default_ttl;
if (!empty($default_jenkel)) $latest_data['jenkel'] = $default_jenkel;
if (!empty($default_agama)) $latest_data['agama'] = $default_agama;
if (!empty($default_status)) $latest_data['status'] = $default_status;
if (!empty($default_pekerjaan)) $latest_data['pekerjaan'] = $default_pekerjaan;
if (!empty($default_nik)) $latest_data['nik'] = $default_nik;
if (!empty($default_alamat)) $latest_data['alamat'] = $default_alamat;
if (!empty($default_suku)) $latest_data['suku'] = $default_suku;
$default_suku = 'Indonesia';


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
        'id_mampu'      => $id_mampu,
        'nomor_surat'   => htmlspecialchars($_POST['nomor_surat'] ?? '', ENT_QUOTES),
        'tanggal_surat' => (in_array($user_level, ['Administrator', 'Petugas', 'Lurah']))
            ? htmlspecialchars($_POST['tanggal_surat'] ?? date('Y-m-d'), ENT_QUOTES)
            : ($latest_data['tanggal_surat'] ?? date('Y-m-d')),
        'nama'          => htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES),
        'ttl'           => htmlspecialchars($_POST['ttl'] ?? '', ENT_QUOTES),
        'jenkel'        => htmlspecialchars($_POST['jenkel'] ?? '', ENT_QUOTES),
        'suku'          => htmlspecialchars($_POST['suku'] ?? 'Indonesia', ENT_QUOTES),
        'agama'         => htmlspecialchars($_POST['agama'] ?? '', ENT_QUOTES),
        'status'        => htmlspecialchars($_POST['status'] ?? '', ENT_QUOTES),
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
        mysqli_query($koneksi, "UPDATE tb_data_mampu SET no_surat='$nomor_surat' WHERE id_mampu='$id_mampu'");
    }


    // ============================================================
    // âœ… UPDATE STATUS DI DATABASE (PETUGAS & ADMIN)
    // ============================================================
    if ($new_state === 'final') {
        $update_status = mysqli_query($koneksi, "UPDATE tb_data_mampu SET status='pelayanan_cetak' WHERE id_mampu='$id_mampu'");
        if (!$update_status) {
            error_log("Gagal update status final untuk id_mampu $id_mampu: " . mysqli_error($koneksi));
        } else {
            kirim_notif_wa($koneksi, 'tb_data_mampu', 'id_mampu', $id_mampu);
            kirim_notif_telegram($koneksi, 'tb_data_mampu', 'id_mampu', $id_mampu);
        }
    } elseif ($action === 'save') {
        if ($db_data['status'] === 'verified') {
            mysqli_query($koneksi, "UPDATE tb_data_mampu SET status='accepted' WHERE id_mampu='$id_mampu'");
        }
    }

    $msg = ($new_state === 'final') ? 'âœ… Data final disimpan. File siap untuk di cetak!' : 'ðŸ’¾ Data sementara disimpan.';
    $redirect = "?page=MyApp/data_mampu";
    echo "<script>alert('$msg');window.location='$redirect';</script>";
    exit;
}

// ============================================================
// âœ… PRINT MODE
// ============================================================
if (isset($_GET['print']) && $form_state === 'final') {
    $defaults = [
        'nomor_surat' => '', 'tanggal_surat' => date('Y-m-d'), 'nama' => '', 
        'ttl' => '', 'jenkel' => '', 'suku' => '', 'agama' => '', 'status' => '', 
        'pekerjaan' => '', 'nik' => '', 'alamat' => '', 'keterangan' => '', 
        'keperluan' => '', 'barcode' => ''
    ];
    extract(array_merge($defaults, $latest_data));
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Cetak Surat Keterangan Tidak Mampu (SKTM)</title>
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

        <div class="judul">SURAT KETERANGAN TIDAK MAMPU (SKTM)</div>
        <div class="nomor">Nomor : <?= $nomor_surat ?></div>

        <p style="text-indent: 0; margin-bottom: 15px;">Yang bertanda tangan di bawah ini Lurah Alalak Selatan menerangkan bahwa :</p>

        <table>
            <tr>
                <td width="30%" style="padding-left: 30px;">Nama</td>
                <td width="5%" style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $nama ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Tempat/Tanggal Lahir</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $ttl ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Jenis Kelamin</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $jenkel ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Suku / Bangsa</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $suku ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Agama</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $agama ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Status</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $status ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Pekerjaan</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $pekerjaan ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Nomor KTP / SIM</td>
                <td style="text-align: center;">:</td>
                <td class="dotted-cell"><?= $nik ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px; vertical-align: top; padding-top: 6px;">Alamat</td>

                <td style="text-align: center; vertical-align: top; padding-top: 6px;">:</td>
                <td class="dotted-cell" style="line-height: 1.5;"><?= nl2br($alamat) ?></td>
            </tr>
        </table>

        <p style="font-weight: bold; margin-bottom: 5px;">Diterangkan bahwa nama tersebut di atas :</p>
        <p style="margin-top: 0; text-align: justify; line-height: 1.6;"><?= $keterangan ?></p>

        <p style="font-weight: bold; margin-bottom: 5px; margin-top: 20px;">Surat keterangan ini diberikan untuk keperluan:</p>
        <p style="margin-top: 0; text-align: justify; line-height: 1.6;"><?= $keperluan ?></p>

        <p style="font-weight: bold; margin-top: 30px;">Demikian keterangan ini diberikan agar dapat dipergunakan sebagaimana mestinya.</p>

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
        .stepper-wrapper { display: flex; justify-content: space-between; margin-bottom: 30px; position: relative; padding: 0 50px; }
        .stepper-wrapper::before {
            content: ''; position: absolute; top: 15px; left: 80px; right: 80px; height: 2px; background: #e0e0e0; z-index: 1;
        }
        .step { position: relative; z-index: 2; text-align: center; width: 100px; }
        .step-circle {
            width: 35px; height: 35px; border-radius: 50%; background: #fff; border: 2px solid #e0e0e0; line-height: 31px;
            font-weight: bold; color: #aaa; margin: 0 auto 10px; font-size: 14px;
        }
        .step.active .step-circle { border-color: #3c8dbc; color: #3c8dbc; }
        .step.completed .step-circle { background: #3c8dbc; border-color: #3c8dbc; color: white; }
        .step-label { font-size: 12px; color: #888; font-weight: 600; }
        .step.active .step-label { color: #333; }
        
        .main-card {
            background: #fff; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 30px; border-top: 4px solid #3c8dbc;
        }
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
        <?php
        $step1_class = 'active';
        $step2_class = '';
        $step3_class = '';

        if ($db_data['status'] === 'accepted') {
            $step1_class = 'completed';
            $step2_class = 'active';
        } elseif ($db_data['status'] === 'pelayanan_cetak') {
            $step1_class = 'completed';
            $step2_class = 'completed';
            $step3_class = 'completed';
        } elseif ($db_data['status'] === 'verified') {
            $step1_class = 'active';
        }
        ?>
        <!-- Stepper -->
        <div class="stepper-wrapper">
            <div class="step <?= $step1_class ?>">
                <div class="step-circle"><?= ($step1_class === 'completed') ? '<i class="fa fa-check"></i>' : '1' ?></div>
                <div class="step-label">Proses Petugas</div>
            </div>
            <div class="step <?= $step2_class ?>">
                <div class="step-circle"><?= ($step2_class === 'completed') ? '<i class="fa fa-check"></i>' : '2' ?></div>
                <div class="step-label">Finalisasi Data</div>
            </div>
            <div class="step <?= $step3_class ?>">
                <div class="step-circle"><?= ($step3_class === 'completed') ? '<i class="fa fa-check"></i>' : '3' ?></div>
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
                        'fotocopy_ktp' => 'Fotocopy KTP',
                        'fotocopy_kk'  => 'Fotocopy KK',
                        'surat_rt'     => 'Surat Pengantar RT'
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
                <?php if ($user_level === 'Administrator' || $user_level === 'Lurah'): ?>
                <h4 style="margin-top:0; font-weight: 700; color: #3c8dbc; margin-bottom: 25px;"><i class="fa fa-cogs"></i> Konfigurasi Lurah</h4>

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
                    <!-- Kiri: Data Personal -->
                    <div class="col-md-6">
                        <div class="section-title">Data Personal</div>
                        
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($latest_data['nama'] ?? $default_nama) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tempat/Tgl Lahir</label>
                            <input type="text" name="ttl" class="form-control" value="<?= htmlspecialchars($latest_data['ttl'] ?? $default_ttl) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenkel" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" <?= (($latest_data['jenkel'] ?? $default_jenkel) === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= (($latest_data['jenkel'] ?? $default_jenkel) === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Suku / Bangsa</label>
                            <input type="text" name="suku" class="form-control" value="<?= htmlspecialchars($latest_data['suku'] ?? $default_suku) ?>">
                        </div>
                        <div class="form-group">
                            <label>Agama</label>
                            <input type="text" name="agama" class="form-control" value="<?= htmlspecialchars($latest_data['agama'] ?? $default_agama) ?>">
                        </div>
                    </div>

                    <!-- Kanan: Status & Alamat -->
                    <div class="col-md-6">
                        <div class="section-title">Status & Alamat</div>
                        
                        <div class="form-group">
                            <label>Status Perkawinan</label>
                            <select name="status" class="form-control" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Belum Kawin" <?= (($latest_data['status'] ?? $default_status) === 'Belum Kawin') ? 'selected' : '' ?>>Belum Kawin</option>
                                <option value="Kawin" <?= (($latest_data['status'] ?? $default_status) === 'Kawin') ? 'selected' : '' ?>>Kawin</option>
                                <option value="Cerai Hidup" <?= (($latest_data['status'] ?? $default_status) === 'Cerai Hidup') ? 'selected' : '' ?>>Cerai Hidup</option>
                                <option value="Cerai Mati" <?= (($latest_data['status'] ?? $default_status) === 'Cerai Mati') ? 'selected' : '' ?>>Cerai Mati</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control" value="<?= htmlspecialchars($latest_data['pekerjaan'] ?? $default_pekerjaan) ?>">
                        </div>
                        <div class="form-group">
                            <label>Nomor NIK/KTP</label>
                            <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($latest_data['nik'] ?? $default_nik) ?>">
                        </div>
                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="4" style="resize:vertical;"><?= htmlspecialchars($latest_data['alamat'] ?? $default_alamat) ?></textarea>
                        </div>
                    </div>
                </div>

                <hr style="border-top: 1px dashed #eee; margin: 20px 0;">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Keterangan Isi Surat</label>
                            <textarea name="keterangan" class="form-control" rows="2" style="resize:vertical;"><?= htmlspecialchars($latest_data['keterangan'] ?? 'Bahwa nama tersebut di atas benar adalah warga Kelurahan Alalak Selatan yang tergolong dalam keluarga Kurang Mampu / Tidak Mampu.') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Keperluan</label>
                            <textarea name="keperluan" class="form-control" rows="2" style="resize:vertical;"><?= htmlspecialchars($latest_data['keperluan'] ?? 'Sebagai persyaratan administrasi permohonan Bantuan Sosial / Biaya Pendidikan / Kesehatan.') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="text-center" style="margin-top: 30px;">
                    <?php if ($user_level === 'Administrator' || $user_level === 'Petugas'): ?>
                        <button type="submit" name="action" value="save" class="btn btn-save btn-custom"><i class="fa fa-save"></i> Simpan Data</button>
                        <?php if ($user_level === 'Administrator'): ?>
                            <button type="submit" name="action" value="finalize" class="btn btn-final btn-custom"><i class="fa fa-check-circle"></i> Simpan Cetak</button>
                            <a href="admin/mampu/deny_mampu.php?id=<?= $id_mampu ?>" class="btn btn-cancel btn-custom" onclick="return confirm('Apakah Anda yakin ingin menolak berkas ini?')"><i class="fa fa-times"></i> Tolak</a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <button type="button" onclick="history.back()" class="btn btn-cancel btn-custom"><i class="fa fa-arrow-left"></i> Kembali</button>
                    
                    <?php if ($form_state === 'final'): ?>
                        <a href="?page=MyApp/form_cetak_mampu&id=<?= $id_mampu ?>&print=true" class="btn btn-success btn-custom" style="background:#28a745; border:none;"><i class="fa fa-print"></i> Pratinjau Surat</a>
                    <?php endif; ?>
                </div>

            </div>
        </form>
    </div>

    <script>
        function generateNoSurat() {
            fetch('admin/mampu/generate_surat_mampu.php')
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


