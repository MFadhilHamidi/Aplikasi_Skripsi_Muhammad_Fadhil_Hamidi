<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$level          = $_SESSION['ses_level'];
$id_user        = $_SESSION['ses_id'];
$nama_pengguna  = $_SESSION['ses_nama'];

function is_admin_or_petugas($level) {
    return in_array($level, ['Administrator', 'Petugas', 'Lurah']);
}

// Stats for Header (Admin/Petugas only)
$stats = ['total' => 0, 'waiting' => 0, 'ready' => 0];
if (is_admin_or_petugas($level)) {
    $res = $koneksi->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status IN ('pending', 'menunggu') THEN 1 ELSE 0 END) as waiting,
        SUM(CASE WHEN status IN ('accepted', 'pelayanan_cetak', 'pelayanan_pending') THEN 1 ELSE 0 END) as ready
        FROM tb_data_rumah WHERE status != 'selesai'");
    $stats = $res->fetch_assoc();
} else {
    // === PROSES SIMPAN DATA (Pemohon) ===
    if (isset($_POST['simpan_pengajuan'])) {
        $carikode = $koneksi->query("SELECT id_rumah FROM tb_data_rumah ORDER BY id_rumah DESC LIMIT 1");
        $datakode = $carikode->fetch_assoc();
        if ($datakode) {
            $kode = (int)substr($datakode['id_rumah'], 1) + 1;
            $id_rumah = "D" . str_pad($kode, 3, "0", STR_PAD_LEFT);
        } else {
            $id_rumah = "D001";
        }

        $folderUpload = "uploads/";
        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0777, true);
        }

        if (!function_exists('uploadFileRumah')) {
            function uploadFileRumah($fileInput, $prefix, $folder)
            {
                if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
                    return false;
                }
                $fileTmp  = $_FILES[$fileInput]['tmp_name'];
                $fileName = basename($_FILES[$fileInput]['name']);
                $fileSize = $_FILES[$fileInput]['size'];
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
                if (!in_array($ext, $allowed)) return false;
                if ($fileSize > 2 * 1024 * 1024) return false;

                $newName = time() . "_{$prefix}_" . uniqid() . "." . $ext;
                $destination = $folder . $newName;

                return move_uploaded_file($fileTmp, $destination) ? $newName : false;
            }
        }

        $suratRTName = uploadFileRumah('surat_rt', 'RT', $folderUpload);
        $ktpName     = uploadFileRumah('fotocopy_ktp', 'KTP', $folderUpload);
        $kkName      = uploadFileRumah('fotocopy_kk', 'KK', $folderUpload);

        if (!$suratRTName || !$ktpName || !$kkName) {
            echo "<script>alert('Upload file gagal! Pastikan format dan ukuran benar (Maks 2MB, PDF/JPG/PNG).');</script>";
        } else {
            $nama_user_safe = mysqli_real_escape_string($koneksi, $nama_pengguna);
            $pemohon_safe   = mysqli_real_escape_string($koneksi, $nama_pengguna);
            $bank_safe      = mysqli_real_escape_string($koneksi, $_POST['keperluan'] ?? '');
            $tujuan_keperluan_val = $_POST['tujuan_keperluan'];
            if ($tujuan_keperluan_val === 'Lainnya') {
                $tujuan_keperluan_val = $_POST['tujuan_keperluan_lainnya'];
            }
            $tujuan_keperluan_safe = mysqli_real_escape_string($koneksi, $tujuan_keperluan_val);
            $kondisi_safe   = mysqli_real_escape_string($koneksi, $_POST['kondisi']);

            $sql_insert = $koneksi->query("
                INSERT INTO tb_data_rumah 
                (id_rumah, nama, pemohon, keperluan, tujuan_keperluan, kondisi, fotocopy_ktp, fotocopy_kk, surat_rt, status, file_acc, id_pengguna)
                VALUES
                ('$id_rumah', '$nama_user_safe', '$pemohon_safe', '$bank_safe', '$tujuan_keperluan_safe', '$kondisi_safe',
                '$ktpName', '$kkName', '$suratRTName', 'pending', '', '$id_user')
            ");

            if ($sql_insert) {
                echo "<script>alert('Pengajuan berhasil dikirim!'); window.location='?page=MyApp/data_rumah';</script>";
                exit;
            } else {
                echo "<script>alert('Gagal menyimpan pengajuan ke database!');</script>";
            }
        }
    }

    // Stats for Pemohon
    $res_p = $koneksi->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status IN ('pending', 'menunggu') THEN 1 ELSE 0 END) as proses,
        SUM(CASE WHEN status IN ('accepted', 'pelayanan_cetak', 'pelayanan_pending', 'selesai') THEN 1 ELSE 0 END) as selesai
        FROM tb_data_rumah WHERE id_pengguna = '$id_user'");
    $stats_p = $res_p->fetch_assoc();

    // Latest status for progress tracker
    $res_latest = $koneksi->query("SELECT status FROM tb_data_rumah WHERE id_pengguna = '$id_user' ORDER BY id_rumah DESC LIMIT 1");
    $latest = $res_latest->fetch_assoc();
    $latest_status = $latest ? $latest['status'] : '';

    $step1 = $step2 = $step3 = $step4 = '';
    if ($latest_status) {
        $step1 = 'active'; 
        if (in_array($latest_status, ['menunggu', 'accepted', 'pelayanan_cetak', 'pelayanan_pending'])) {
            $step2 = 'active';
        }
        if (in_array($latest_status, ['pelayanan_cetak', 'pelayanan_pending', 'accepted'])) {
            $step3 = 'active';
        }
        if (in_array($latest_status, ['accepted', 'pelayanan_cetak', 'selesai'])) {
            $step4 = 'active';
        }
    }
}
?>

<style>
    /* Global & Admin Styles */
    .v-header {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
        color: #333;
    }
    .v-header i { font-size: 30px; color: #3c8dbc; }
    .v-header h3 { font-weight: 700; margin: 0; text-transform: uppercase; letter-spacing: 1px; }

    .stats-container { display: flex; gap: 20px; margin-bottom: 30px; }
    .stat-box-v {
        flex: 1;
        background: #fff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        position: relative;
        overflow: hidden;
    }
    .stat-box-v .icon-v {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin-right: 20px;
    }
    .stat-box-v .info-v h4 { margin: 0; font-size: 13px; font-weight: 700; color: #777; text-transform: uppercase; }
    .stat-box-v .info-v h3 { margin: 5px 0 0; font-size: 28px; font-weight: 800; color: #333; }
    .bg-v-total { background: #00c0ef; }
    .bg-v-waiting { background: #f39c12; }
    .bg-v-ready { background: #00a65a; }

    /* Pemohon Premium Styles */
    .progress-tracker-container {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid #e0e0e0;
    }
    .tracker {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 20px;
        padding: 0 20px;
    }
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
    }
    .step-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #ccc;
        font-size: 18px;
        transition: all 0.3s;
    }
    .step.active .step-icon {
        border-color: #28a745;
        color: #28a745;
    }
    .step-label {
        margin-top: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #888;
    }
    .step.active .step-label {
        color: #28a745;
    }
    .step-line {
        flex: 1;
        height: 4px;
        background: #ccc;
        margin: 0 -20px;
        position: relative;
        top: -15px;
        z-index: 1;
        transition: all 0.3s;
    }
    .step-line.active {
        background: #28a745;
    }

    .stat-card-p {
        border-radius: 12px;
        display: flex;
        align-items: center;
        padding: 20px;
        color: white;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .stat-card-p .icon-p {
        font-size: 40px;
        margin-right: 20px;
        opacity: 0.8;
    }
    .stat-card-p .label-p { font-size: 12px; font-weight: 700; opacity: 0.9; letter-spacing: 1px; }
    .stat-card-p .value-p { font-size: 32px; font-weight: 800; line-height: 1; margin-top: 5px; }
    .bg-p-blue { background: linear-gradient(135deg, #00c6ff, #0072ff); }
    .bg-p-orange { background: linear-gradient(135deg, #f6d365, #fda085); }
    .bg-p-green { background: linear-gradient(135deg, #11998e, #38ef7d); }

    .form-container-p {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid #e0e0e0;
        margin-bottom: 30px;
        overflow: hidden;
    }
    .form-header-p {
        background: #f8f9fa;
        padding: 15px 25px;
        font-weight: 700;
        font-size: 16px;
        color: #333;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .input-p {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px 15px;
        height: auto;
    }
    .file-upload-group { display: flex; gap: 10px; flex-wrap: wrap; }
    .file-upload-wrapper {
        flex: 1;
        min-width: 120px;
        background: #f8f9fa;
        border: 1px dashed #ccc;
        border-radius: 8px;
        padding: 10px;
        text-align: center;
        position: relative;
    }
    .file-upload-wrapper input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }
    .file-upload-wrapper .text-muted { font-weight: 600; font-size: 12px; display: block; margin-top: 5px; }
    
    .btn-submit-p {
        background: #3c8dbc;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 16px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-submit-p:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(60, 141, 188, 0.4);
    }

    /* Table Styles */
    .table-container-v {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 25px;
        border-top: 5px solid #3c8dbc;
    }
    .badge-id {
        background: #f0f0f0;
        padding: 5px 12px;
        border-radius: 6px;
        font-family: 'Courier New', Courier, monospace;
        font-weight: 700;
        font-size: 12px;
        color: #555;
    }
    .pemohon-info { display: flex; flex-direction: column; align-items: flex-start; }
    .pemohon-info b { font-size: 14px; color: #333; }
    .pemohon-info span { font-size: 12px; color: #888; display: flex; align-items: center; gap: 4px; }
    .file-icons { display: flex; gap: 6px; justify-content: center; }
    .file-icon {
        width: 30px;
        height: 30px;
        background: #34495e;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        font-size: 12px;
        transition: transform 0.2s;
    }
    .file-icon:hover { transform: scale(1.1); color: #fff; }
    .file-missing { background: #bdc3c7; }
    .status-pill {
        display: inline-block;
        padding: 8px 18px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
        color: white;
        text-transform: capitalize;
    }
    .pill-waiting { background: #f39c12; box-shadow: 0 3px 8px rgba(243, 156, 18, 0.3); }
    .pill-ready { background: #00c0ef; box-shadow: 0 3px 8px rgba(0, 192, 239, 0.3); }
    .pill-done { background: #00a65a; box-shadow: 0 3px 8px rgba(0, 166, 90, 0.3); }
    .pill-denied { background: #dd4b39; box-shadow: 0 3px 8px rgba(221, 75, 57, 0.3); }

    .action-btn-v {
        width: 32px; height: 32px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; color: white; border: none; font-size: 14px; transition: all 0.2s; margin: 0 2px;
    }
    .btn-v-approve { background: #3c8dbc; }
    .btn-v-reject { background: #dd4b39; }
    .btn-v-print { background: #3c8dbc; }
    .btn-v-edit { background: #f39c12; }
    .action-btn-v:hover { opacity: 0.8; color: white; transform: translateY(-2px); }
</style>

<section class="content">
    
    <!-- Header Page -->
    <div class="v-header">
        <i class="fa fa-home"></i>
        <h3>PELAYANAN SURAT BELUM MEMILIKI RUMAH</h3>
    </div>

    <?php if (is_admin_or_petugas($level)): ?>
        <!-- Statistics Dashboard Admin -->
        <div class="stats-container">
            <div class="stat-box-v">
                <div class="icon-v bg-v-total"><i class="fa fa-home"></i></div>
                <div class="info-v">
                    <h4>TOTAL DATA</h4>
                    <h3><?= $stats['total'] ?></h3>
                </div>
            </div>
            <div class="stat-box-v">
                <div class="icon-v bg-v-waiting"><i class="fa fa-clock-o"></i></div>
                <div class="info-v">
                    <h4>MENUNGGU VERIFIKASI</h4>
                    <h3><?= $stats['waiting'] ?></h3>
                </div>
            </div>
            <div class="stat-box-v">
                <div class="icon-v bg-v-ready"><i class="fa fa-print"></i></div>
                <div class="info-v">
                    <h4>SIAP CETAK</h4>
                    <h3><?= $stats['ready'] ?></h3>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Progress Tracker Pemohon -->
        <div class="progress-tracker-container">
            <div class="text-center mb-3">
                <h5 style="font-weight: 700; color: #555;"><i class="fa fa-map-marker"></i> Melacak Pengajuan Terakhir Anda</h5>
            </div>
            <div class="tracker">
                <div class="step <?= $step1 ?>">
                    <div class="step-icon">1</div>
                    <div class="step-label">Pengajuan</div>
                </div>
                <div class="step-line <?= $step2 ?>"></div>
                <div class="step <?= $step2 ?>">
                    <div class="step-icon">2</div>
                    <div class="step-label">Verifikasi</div>
                </div>
                <div class="step-line <?= $step3 ?>"></div>
                <div class="step <?= $step3 ?>">
                    <div class="step-icon">3</div>
                    <div class="step-label">Pencetakan</div>
                </div>
                <div class="step-line <?= $step4 ?>"></div>
                <div class="step <?= $step4 ?>">
                    <div class="step-icon">4</div>
                    <div class="step-label">Siap Cetak</div>
                </div>
            </div>
        </div>

        <!-- Stats Pemohon -->
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card-p bg-p-blue">
                    <div class="icon-p"><i class="fa fa-files-o"></i></div>
                    <div class="info-p">
                        <div class="label-p">TOTAL PENGAJUAN</div>
                        <div class="value-p"><?= $stats_p['total'] ?: 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-p bg-p-orange">
                    <div class="icon-p"><i class="fa fa-hourglass-half"></i></div>
                    <div class="info-p">
                        <div class="label-p">SEDANG DIPROSES</div>
                        <div class="value-p"><?= $stats_p['proses'] ?: 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-p bg-p-green">
                    <div class="icon-p"><i class="fa fa-check-circle"></i></div>
                    <div class="info-p">
                        <div class="label-p">SELESAI / SESUAI</div>
                        <div class="value-p"><?= $stats_p['selesai'] ?: 0 ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pengajuan Pemohon -->
        <div class="form-container-p">
            <div class="form-header-p">
                <i class="fa fa-pencil-square-o"></i> Form Pengajuan Baru
            </div>
            <form method="POST" enctype="multipart/form-data" style="padding: 25px;">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Form input Nama Pemohon dihapus (Otomatis dari login) -->
                        <div class="form-group">
                            <label>Keperluan</label>
                            <select name="tujuan_keperluan" id="tujuan_keperluan" class="form-control input-p" required onchange="checkKeperluan(this)">
                                <option value="">-- Pilih Keperluan --</option>
                                <option value="Bank">Bank</option>
                                <option value="Kampus">Kampus</option>
                                <option value="BPJS">BPJS</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group" id="keperluan_lainnya_group" style="display: none;">
                            <label>Sebutkan Keperluannya</label>
                            <input type="text" name="tujuan_keperluan_lainnya" id="tujuan_keperluan_lainnya" class="form-control input-p" placeholder="Sebutkan Keperluannya: ...................">
                        </div>
                        <div class="form-group">
                            <label>Bank / Lembaga (Opsional)</label>
                            <select name="keperluan" class="form-control input-p">
                                <option value="">-- Pilih Lembaga --</option>
                                <option value="Bank BTN">Bank BTN</option>
                                <option value="Bank BSI">Bank BSI</option>
                                <option value="Bank BRI">Bank BRI</option>
                                <option value="Bank Mandiri">Bank Mandiri</option>
                                <option value="Bank Mega Syariah">Bank Mega Syariah</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kondisi Tempat Tinggal</label>
                            <select name="kondisi" class="form-control input-p" required>
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Tidak Memiliki Rumah">Tidak Memiliki Rumah</option>
                                <option value="Menumpang di Rumah Orang Tua">Menumpang di Rumah Orang Tua</option>
                                <option value="Mengontrak">Mengontrak</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Lampiran Berkas (PDF/JPG/PNG)</label>
                            <div class="file-upload-group">
                                <div class="file-upload-wrapper">
                                    <input type="file" name="surat_rt" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">Pilih File</small>
                                </div>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="fotocopy_ktp" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">Pilih File</small>
                                </div>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="fotocopy_kk" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">Pilih File</small>
                                </div>
                            </div>
                            <small style="color: #888; margin-top: 5px; display: block;">*Wajib: Pengantar RT, KTP, dan KK</small>
                        </div>
                    </div>
                </div>
                <div class="text-center" style="margin-top: 20px;">
                    <button type="submit" name="simpan_pengajuan" class="btn-submit-p">
                        <i class="fa fa-paper-plane"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <div class="table-container-v">
        <?php 
        $check_verified = $koneksi->query("SELECT id_rumah FROM tb_data_rumah WHERE status = 'verified' LIMIT 1");
        $has_verified = $check_verified->num_rows > 0;
        if (is_admin_or_petugas($level) && $level !== 'Lurah' && $has_verified): 
        ?>
            <div style="margin-bottom: 15px; text-align: right;">
                <a href="admin/rumah/print_lurah_rumah.php?action=all" target="_blank" class="btn btn-primary" style="background: #3c8dbc; border: none; font-weight: bold; padding: 8px 15px; border-radius: 5px; color: white; text-decoration: none;">
                    <i class="fa fa-print"></i> Cetak Semua Data Menunggu Persetujuan
                </a>
            </div>
        <?php endif; ?>
        <div class="table-responsive">
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th width="120">ID Berkas</th>
                        <th>Pemohon</th>
                        <th width="180">Kelengkapan Berkas</th>
                        <th width="150">Status Pelayanan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = (is_admin_or_petugas($level))
                        ? $koneksi->query("SELECT p.*, u.username FROM tb_data_rumah p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.status != 'selesai' ORDER BY p.id_rumah DESC")
                        : $koneksi->query("SELECT p.*, u.username FROM tb_data_rumah p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.id_pengguna='$id_user' ORDER BY p.id_rumah DESC");

                    while ($data = $sql->fetch_assoc()):
                        $status = $data['status'];
                    ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><span class="badge-id"><?= $data['id_rumah']; ?></span></td>
                            <td>
                                <div class="pemohon-info">
                                    <b><?= htmlspecialchars($data['pemohon']); ?></b>
                                    <span><i class="fa fa-user"></i> Akun: <?= htmlspecialchars($data['username'] ?: $data['nama']); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="file-icons">
                                    <?php 
                                    $files = [
                                        'fotocopy_ktp' => 'fa-credit-card',
                                        'fotocopy_kk' => 'fa-users',
                                        'surat_rt' => 'fa-file-text'
                                    ];
                                    foreach ($files as $col => $icon): 
                                        $exists = !empty($data[$col]);
                                    ?>
                                        <a href="<?= $exists ? 'uploads/'.$data[$col] : '#' ?>" 
                                           class="file-icon <?= $exists ? '' : 'file-missing' ?>"
                                           title="<?= str_replace('_', ' ', $col) ?>">
                                            <i class="fa <?= $icon ?>"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td align="center">
                                <?php
                                switch ($status) {
                                    case 'accepted':
                                        echo "<span class='status-pill' style='background-color: #f39c12; color: white;'>Disetujui Lurah</span>";
                                        break;
                                    case 'pelayanan_pending':
                                    case 'pelayanan_cetak':
                                        echo "<span class='status-pill pill-ready'>Siap Cetak</span>";
                                        break;
                                    case 'menunggu_admin':
                                        echo "<span class='status-pill' style='background-color: #f39c12; color: white;'>Menunggu Finalisasi Admin</span>";
                                        break;
                                    case 'verified':
                                        echo "<span class='status-pill' style='background-color: #39cccc; color: white;'>Menunggu Persetujuan Fisik Lurah</span>";
                                        break;
                                    case 'selesai':
                                        echo "<span class='status-pill pill-done'>Selesai</span>";
                                        break;
                                    case 'denied':
                                        echo "<span class='status-pill pill-denied'>Ditolak</span>";
                                        break;
                                    case '':
                                    case 'pending':
                                    case 'menunggu':
                                    default:
                                        echo "<span class='status-pill pill-waiting'>Menunggu Verifikasi Petugas</span>";
                                }
                                ?>
                            </td>
                            <td align="center">
                                <?php if (is_admin_or_petugas($level)): ?>
                                    <?php if ($level === 'Lurah'): ?>
                                        <span class="text-muted" style="font-size:12px;"><i class="fa fa-eye"></i> Hanya Lihat</span>
                                    <?php elseif (in_array($status, ['', 'pending', 'menunggu'])): ?>
                                        <a href="admin/rumah/verifikasi_rumah.php?id=<?= $data['id_rumah']; ?>" class="action-btn-v btn-v-approve" title="Verifikasi"><i class="fa fa-check"></i></a>
                                        <a href="javascript:void(0);" onclick="rejectData('admin/rumah/tolak_rumah.php?id=<?= $data['id_rumah']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                    <?php elseif ($status === 'verified'): ?>
                                        <?php if ($level === 'Petugas' || $level === 'Administrator'): ?>
                                            <a href="admin/rumah/print_lurah_rumah.php?id=<?= $data['id_rumah']; ?>" target="_blank" class="action-btn-v btn-v-print" title="Print Laporan"><i class="fa fa-print"></i></a>
                                            <a href="?page=MyApp/form_cetak_rumah&id=<?= $data['id_rumah']; ?>" class="action-btn-v btn-v-approve" title="Setujui"><i class="fa fa-check"></i></a>
                                            <a href="javascript:void(0);" onclick="rejectData('admin/rumah/tolak_rumah.php?id=<?= $data['id_rumah']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;"><i class="fa fa-clock-o"></i> Proses Petugas</span>
                                        <?php endif; ?>
                                    <?php elseif ($status === 'menunggu_admin' || $status === 'accepted'): ?>
                                        <?php if ($level === 'Administrator'): ?>
                                            <a href="?page=MyApp/form_cetak_rumah&id=<?= $data['id_rumah']; ?>" class="action-btn-v btn-v-approve" title="Finalisasi"><i class="fa fa-check"></i></a>
                                            <a href="javascript:void(0);" onclick="rejectData('admin/rumah/tolak_rumah.php?id=<?= $data['id_rumah']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;"><i class="fa fa-clock-o"></i> Proses Admin</span>
                                        <?php endif; ?>
                                    <?php elseif (in_array($status, ['pelayanan_cetak', 'pelayanan_pending'])): ?>
                                        <a href="?page=MyApp/form_cetak_rumah&id=<?= $data['id_rumah']; ?>&print=true" class="action-btn-v btn-v-print" title="Form Cetak"><i class="fa fa-print"></i></a>
                                        <a href="?page=MyApp/form_cetak_rumah&id=<?= $data['id_rumah']; ?>" class="action-btn-v btn-v-edit" style="background:#f39c12; color:white;" title="Edit Data Cetak"><i class="fa fa-edit"></i></a>
                                        <a href="admin/rumah/arsip_rumah.php?id=<?= $data['id_rumah']; ?>" class="action-btn-v btn-v-approve" style="background:#8a6d3b; color:white;" title="Arsipkan"><i class="fa fa-archive"></i></a>
                                    <?php else: ?>
                                        <?php if ($status === 'denied'): ?>
                                            <a href="admin/rumah/delete_rumah.php?id=<?= $data['id_rumah']; ?>" onclick="return confirm('Apakah anda yakin ingin menghapus berkas yang ditolak ini?')" class="action-btn-v btn-v-reject" title="Hapus Berkas"><i class="fa fa-trash"></i></a>
                                        <?php elseif ($level === 'Administrator'): ?>
                                            <a href="javascript:void(0);" onclick="rejectData('admin/rumah/tolak_rumah.php?id=<?= $data['id_rumah']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php else: // Pemohon ?>
                                    <?php if ($status === 'denied'): ?>
                                        <a href="?page=MyApp/edit_rumah&id=<?= $data['id_rumah']; ?>" class="btn btn-warning btn-sm" style="margin-bottom: 5px;">Perbaiki</a>
                                        <div style="color:#dd4b39; font-size:11px; font-weight:bold; line-height:1.2; text-align:left; margin-top:4px;">
                                            Alasan Tolak:<br><?= htmlspecialchars($data['reject_reason']); ?>
                                        </div>
                                    <?php elseif ($status === 'pelayanan_cetak' || $status === 'selesai'): ?>
                                        <a href="?page=MyApp/form_cetak_rumah&id=<?= $data['id_rumah']; ?>&print=true" class="btn btn-success btn-sm"><i class="fa fa-print"></i> Cetak</a>
                                        <?php 
                                        $id_trx = $data['id_rumah'];
                                        $cek_review = $koneksi->query("SELECT id_survey FROM tb_survey WHERE id_transaksi = '$id_trx'");
                                        if ($cek_review->num_rows == 0):
                                        ?>
                                        <a href="?page=MyApp/survey_form&trx=<?= $id_trx; ?>&jenis=Belum Memiliki Rumah" class="btn btn-info btn-sm" style="margin-left: 5px;"><i class="fa fa-star"></i> Beri Ulasan</a>
                                        <?php else: ?>
                                        <span class="badge bg-green" style="margin-left: 5px;"><i class="fa fa-check"></i> Sudah Diulas</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted"><i class="fa fa-lock"></i></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.file-upload-wrapper input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            let wrapper = this.closest('.file-upload-wrapper');
            let icon = wrapper.querySelector('i');
            let text = wrapper.querySelector('small');
            
            if (this.files && this.files.length > 0) {
                let fileName = this.files[0].name;
                wrapper.style.borderColor = '#00a65a';
                wrapper.style.backgroundColor = '#f4fbf5';
                icon.className = 'fa fa-check-circle';
                icon.style.color = '#00a65a';
                icon.classList.remove('text-muted');
                text.textContent = fileName.length > 20 ? fileName.substring(0, 18) + '...' : fileName;
                text.style.color = '#00a65a';
                text.classList.remove('text-muted');
            } else {
                wrapper.style.borderColor = '#ddd';
                wrapper.style.backgroundColor = '#fafafa';
                icon.className = 'fa fa-upload text-muted';
                icon.style.color = '';
                text.textContent = 'Pilih File';
                text.style.color = '';
                text.classList.add('text-muted');
            }
        });
    });
});

function checkKeperluan(selectElement) {
    const lainnyaGroup = document.getElementById('keperluan_lainnya_group');
    const lainnyaInput = document.getElementById('tujuan_keperluan_lainnya');
    if (selectElement.value === 'Lainnya') {
        lainnyaGroup.style.display = 'block';
        lainnyaInput.setAttribute('required', 'required');
    } else {
        lainnyaGroup.style.display = 'none';
        lainnyaInput.removeAttribute('required');
    }
}

function rejectData(url) {
    window.location.href = "?page=MyApp/tolak_pelayanan&target=" + encodeURIComponent(url);
}
</script>