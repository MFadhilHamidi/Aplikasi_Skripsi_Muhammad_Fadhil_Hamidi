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

// Stats logic
if (is_admin_or_petugas($level)) {
    $res = $koneksi->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status IN ('pending', 'menunggu') THEN 1 ELSE 0 END) as waiting,
        SUM(CASE WHEN status IN ('accepted', 'pelayanan_cetak', 'pelayanan_pending') THEN 1 ELSE 0 END) as ready
        FROM tb_data_mati WHERE status != 'selesai'");
    $stats = $res->fetch_assoc();
} else {
    // === PROSES SIMPAN DATA (Pemohon) ===
    if (isset($_POST['simpan_pengajuan'])) {
        $cek = $koneksi->query("SELECT id_mati FROM tb_data_mati ORDER BY id_mati DESC LIMIT 1");
        $row = $cek->fetch_assoc();
        $id_mati = $row ? "M" . str_pad(substr($row['id_mati'], 1) + 1, 3, "0", STR_PAD_LEFT) : "M001";

        $folderUpload = "uploads/";
        if (!is_dir($folderUpload)) mkdir($folderUpload, 0777, true);

        $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];
        $uploads = [];
        $valid = true;

        foreach (['surat_rt', 'fotocopy_ktp', 'fotocopy_kk', 'ktp_pelapor', 'saksi_1'] as $file_key) {
            if (!empty($_FILES[$file_key]['name'])) {
                $file_name = $_FILES[$file_key]['name'];
                $tmp_name  = $_FILES[$file_key]['tmp_name'];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed_ext)) {
                    $new_name = $file_key . "_" . time() . "_" . uniqid() . "." . $ext;
                    if (move_uploaded_file($tmp_name, $folderUpload . $new_name)) {
                        $uploads[$file_key] = $new_name;
                    } else {
                        $valid = false; break;
                    }
                } else {
                    $valid = false; break;
                }
            } else {
                $valid = false; break;
            }
        }

        if (!$valid) {
            echo "<script>alert('Upload file gagal! Pastikan semua file wajib diisi dan format benar (PDF/JPG/PNG).');</script>";
        } else {
            $pemohon_safe   = $koneksi->real_escape_string($_POST['pemohon']);
            $keperluan_safe = $koneksi->real_escape_string($_POST['keperluan']);

            $sql_insert = $koneksi->query("
                INSERT INTO tb_data_mati
                (id_mati, nama, pemohon, keperluan, saksi_1, fotocopy_ktp, fotocopy_kk, surat_rt, ktp_pelapor, status, file_acc, reject_reason, id_pengguna)
                VALUES
                ('$id_mati', '$nama_pengguna', '$pemohon_safe', '$keperluan_safe',
                '{$uploads['saksi_1']}', '{$uploads['fotocopy_ktp']}', '{$uploads['fotocopy_kk']}',
                '{$uploads['surat_rt']}', '{$uploads['ktp_pelapor']}',
                'pending', '', '', '$id_user')
            ");

            if ($sql_insert) {
                echo "<script>alert('Pengajuan berhasil dikirim!'); window.location='?page=MyApp/data_mati';</script>";
                exit;
            } else {
                echo "<script>alert('Gagal menyimpan pengajuan ke database!');</script>";
            }
        }
    }

    $res_p = $koneksi->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status IN ('pending', 'menunggu') THEN 1 ELSE 0 END) as proses,
        SUM(CASE WHEN status IN ('accepted', 'pelayanan_cetak', 'pelayanan_pending', 'selesai') THEN 1 ELSE 0 END) as selesai
        FROM tb_data_mati WHERE id_pengguna = '$id_user'");
    $stats_p = $res_p->fetch_assoc();

    $res_latest = $koneksi->query("SELECT status FROM tb_data_mati WHERE id_pengguna = '$id_user' ORDER BY id_mati DESC LIMIT 1");
    $latest = $res_latest->fetch_assoc();
    $latest_status = $latest ? $latest['status'] : '';

    $step1 = $step2 = $step3 = $step4 = '';
    if ($latest_status) {
        $step1 = 'active'; 
        if (in_array($latest_status, ['menunggu', 'accepted', 'pelayanan_cetak', 'pelayanan_pending'])) $step2 = 'active';
        if (in_array($latest_status, ['pelayanan_cetak', 'pelayanan_pending', 'accepted'])) $step3 = 'active';
        if (in_array($latest_status, ['accepted', 'pelayanan_cetak', 'selesai'])) $step4 = 'active';
    }
}
?>

<style>
    /* Global & Admin Styles */
    .v-header { display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 25px; color: #333; }
    .v-header i { font-size: 30px; color: #3c8dbc; }
    .v-header h3 { font-weight: 700; margin: 0; text-transform: uppercase; letter-spacing: 1px; }

    .stats-container { display: flex; gap: 20px; margin-bottom: 30px; }
    .stat-box-v { flex: 1; background: #fff; border-radius: 12px; display: flex; align-items: center; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); position: relative; overflow: hidden; }
    .stat-box-v .icon-v { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: white; margin-right: 20px; }
    .stat-box-v .info-v h4 { margin: 0; font-size: 13px; font-weight: 700; color: #777; text-transform: uppercase; }
    .stat-box-v .info-v h3 { margin: 5px 0 0; font-size: 28px; font-weight: 800; color: #333; }
    .bg-v-total { background: #00c0ef; } .bg-v-waiting { background: #f39c12; } .bg-v-ready { background: #00a65a; }

    /* Pemohon Premium Styles */
    .progress-tracker-container { background: #fff; border-radius: 15px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e0e0e0; }
    .tracker { display: flex; align-items: center; justify-content: space-between; margin-top: 20px; padding: 0 20px; }
    .step { display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2; }
    .step-icon { width: 45px; height: 45px; border-radius: 50%; background: #fff; border: 3px solid #ccc; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #ccc; font-size: 18px; transition: all 0.3s; }
    .step.active .step-icon { border-color: #28a745; color: #28a745; }
    .step-label { margin-top: 10px; font-size: 13px; font-weight: 600; color: #888; }
    .step.active .step-label { color: #28a745; }
    .step-line { flex: 1; height: 4px; background: #ccc; margin: 0 -20px; position: relative; top: -15px; z-index: 1; transition: all 0.3s; }
    .step-line.active { background: #28a745; }

    .stat-card-p { border-radius: 12px; display: flex; align-items: center; padding: 20px; color: white; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .stat-card-p .icon-p { font-size: 40px; margin-right: 20px; opacity: 0.8; }
    .stat-card-p .label-p { font-size: 12px; font-weight: 700; opacity: 0.9; letter-spacing: 1px; }
    .stat-card-p .value-p { font-size: 32px; font-weight: 800; line-height: 1; margin-top: 5px; }
    .bg-p-blue { background: linear-gradient(135deg, #00c6ff, #0072ff); }
    .bg-p-orange { background: linear-gradient(135deg, #f6d365, #fda085); }
    .bg-p-green { background: linear-gradient(135deg, #11998e, #38ef7d); }

    .page-title-custom { text-align: center; font-size: 18px; font-weight: bold; color: #333; margin-bottom: 20px; text-transform: uppercase; }
    .page-title-custom i { color: #555; margin-right: 5px; } 

    .stat-box-custom { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; margin-bottom: 20px; overflow: hidden; height: 90px; }
    .stat-box-custom .icon { width: 90px; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 35px; color: white; }
    .stat-box-custom .content { padding: 10px 20px; flex: 1; display: flex; flex-direction: column; justify-content: center; }
    .stat-box-custom .text { font-size: 11px; font-weight: 700; color: #555; text-transform: uppercase; margin-bottom: 5px; }
    .stat-box-custom .number { font-size: 20px; font-weight: bold; color: #333; }
    
    .bg-black-custom { background-color: #222 !important; color: white; }
    .bg-grey-custom { background-color: #d2d6de !important; color: #444 !important; }
    .stat-box-custom-grey { background-color: #e5e5e5; } /* Light grey box background for the middle stat */
    .bg-teal-custom { background-color: #39cccc !important; }

    .form-box-custom { background: #fff; border-radius: 8px; border: 1px solid #d2d6de; margin-bottom: 20px; box-shadow: 0 1px 1px rgba(0,0,0,0.1); }
    .form-box-header { padding: 15px; border-bottom: 1px solid #f4f4f4; font-weight: bold; font-size: 15px; color: #444; }
    .form-box-header i { margin-right: 5px; }
    .form-box-body { padding: 20px; }

    .file-upload-group { display: flex; gap: 10px; flex-wrap: wrap; }
    .file-upload-wrapper {
        position: relative; width: 110px; height: 80px; border: 2px dashed #ddd; border-radius: 8px; background: #fafafa;
        display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;
        cursor: pointer; transition: all 0.2s ease-in-out; overflow: hidden;
    }
    .file-upload-wrapper:hover { border-color: #3c8dbc; background: #f0f7fb; }
    .file-upload-wrapper input[type="file"] {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
    }
    .file-upload-wrapper .text-muted { font-weight: 600; font-size: 12px; display: block; margin-top: 5px; }
    .form-label-custom { font-weight: bold; font-size: 13px; color: #333; margin-bottom: 8px; display: block; }
    .input-custom { border-radius: 4px; border: 1px solid #ccc; height: 34px; padding: 6px 12px; font-size: 14px; width: 100%; }

    .btn-kirim-custom { background-color: #333; color: white; border: none; padding: 10px 20px; border-radius: 25px; font-weight: bold; font-size: 14px; padding-left: 25px; padding-right: 25px; margin-top: 10px; }
    .btn-kirim-custom:hover { background-color: #000; color: white; }

    .table-box-custom { background: #fff; border-top: 3px solid #39cccc; box-shadow: 0 1px 1px rgba(0,0,0,0.1); border-radius: 3px; padding: 15px; }
    .action-btn-v {
        width: 32px; height: 32px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; color: white; border: none; font-size: 14px; transition: all 0.2s; margin: 0 2px;
    }
    .btn-v-approve { background: #3c8dbc; }
    .btn-v-reject { background: #dd4b39; }
    .btn-v-print { background: #3c8dbc; }
    .btn-v-edit { background: #f39c12; }
    .action-btn-v:hover { opacity: 0.8; color: white; transform: translateY(-2px); }

    .status-pill { display: inline-block; padding: 5px 15px; border-radius: 15px; font-size: 12px; font-weight: bold; color: white; }
    .pill-waiting { background: #f39c12; }
    .pill-ready { background: #39cccc; } /* Teal color used in the image */
    .pill-done { background: #00a65a; }
    .pill-denied { background: #dd4b39; }

    /* Progress Tracker matching Kematian design */
    .tracker-box { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 25px 30px; margin-bottom: 20px; border: 1px solid #e0e0e0; }
    .tracker-title { text-align: center; font-weight: bold; color: #555; margin-bottom: 30px; font-size: 14px; }
    .tracker-title i { margin-right: 5px; }
    
    .tracker { display: flex; align-items: center; justify-content: space-between; position: relative; margin: 0 20px; }
    .step { display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2; }
    .step-icon { width: 35px; height: 35px; border-radius: 50%; background: #fff; border: 2px solid #555; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #555; font-size: 14px; transition: all 0.3s; }
    .step.active .step-icon { border-color: #333; color: #333; font-weight: 900; background: #f4f4f4; }
    .step-label { margin-top: 8px; font-size: 11px; font-weight: 600; color: #555; }
    .step.active .step-label { color: #333; font-weight: bold; }
    
    .step-line { flex: 1; height: 2px; background: #555; margin: 0 -15px; position: relative; top: -12px; z-index: 1; transition: all 0.3s; }
</style>

<section class="content">
    
    <!-- Header Page -->
    <div class="v-header">
        <i class="fa fa-bed"></i>
        <h3>PELAYANAN SURAT KEMATIAN</h3>
    </div>

    <?php if (is_admin_or_petugas($level)): ?>
        <!-- Statistics Dashboard Admin -->
        <div class="stats-container">
            <div class="stat-box-v">
                <div class="icon-v bg-v-total"><i class="fa fa-bed"></i></div>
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
    <?php endif; ?>

    <?php if (!is_admin_or_petugas($level)): ?>
    <!-- Form -->
    <div class="form-box-custom">
        <div class="form-box-header">
            <i class="fa fa-pencil-square-o"></i> Form Laporan Kematian
        </div>
        <div class="form-box-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <!-- Left Side -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label-custom">Nama Pelapor</label>
                            <input type="text" name="pemohon" class="input-custom" placeholder="Nama lengkap pelapor" required>
                        </div>
                        <div class="form-group" style="margin-top: 15px;">
                            <label class="form-label-custom">Hubungan dengan Almarhum/ah</label>
                            <select name="keperluan" class="input-custom" required>
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="suami">Suami</option>
                                <option value="istri">Istri</option>
                                <option value="anak kandung">Anak Kandung</option>
                                <option value="anak angkat">Anak Angkat</option>
                                <option value="ayah">Ayah</option>
                                <option value="ibu">Ibu</option>
                                <option value="kakak">Kakak</option>
                                <option value="adik">Adik</option>
                                <option value="cucu">Cucu</option>
                                <option value="kakek">Kakek</option>
                                <option value="nenek">Nenek</option>
                                <option value="paman">Paman</option>
                                <option value="bibi">Bibi</option>
                                <option value="keponakan">Keponakan</option>
                                <option value="mertua">Mertua</option>
                                <option value="menantu">Menantu</option>
                                <option value="sepupu">Sepupu</option>
                                <option value="tetangga">Tetangga</option>
                                <option value="ketua rt">Ketua RT</option>
                                <option value="ketua rw">Ketua RW</option>
                                <option value="kerabat lainnya">Kerabat Lainnya</option>
                                <option value="tidak ada hubungan keluarga">Tidak Ada Hubungan</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-top: 15px;">
                            <label class="form-label-custom">Berkas Almarhum/ah (KTP & KK)</label>
                            <div class="file-upload-group">
                                <div class="file-upload-wrapper" title="KTP Meninggal">
                                    <input type="file" name="fotocopy_ktp" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">KTP Alm</small>
                                </div>
                                <div class="file-upload-wrapper" title="KK Meninggal">
                                    <input type="file" name="fotocopy_kk" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">KK Alm</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Right Side -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label-custom">Berkas Pelapor (RT, KTP, KK)</label>
                            <div class="file-upload-group">
                                <div class="file-upload-wrapper" title="Surat RT">
                                    <input type="file" name="surat_rt" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">Ket RT</small>
                                </div>
                                <div class="file-upload-wrapper" title="KTP Pelapor">
                                    <input type="file" name="ktp_pelapor" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">KTP Pelapor</small>
                                </div>
                                <div class="file-upload-wrapper" title="KK Pelapor">
                                    <input type="file" name="saksi_1" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <i class="fa fa-upload text-muted" style="font-size: 18px; margin-bottom: 5px; display:block;"></i>
                                    <small class="text-muted">KK Pelapor</small>
                                </div>
                            </div>
                            <span style="font-size:10px; color:#999; margin-top: 5px; display: block;">* KK Pelapor diunggah pada kolom ketiga di atas.</span>
                        </div>
                    </div>
                </div>
                <div class="text-center" style="margin-top: 15px;">
                    <button type="submit" name="simpan_pengajuan" class="btn-kirim-custom">
                        <i class="fa fa-paper-plane"></i> Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="table-box-custom">
        <?php 
        $check_verified = $koneksi->query("SELECT id_mati FROM tb_data_mati WHERE status = 'verified' LIMIT 1");
        $has_verified = $check_verified->num_rows > 0;
        if (is_admin_or_petugas($level) && $level !== 'Lurah' && $has_verified): 
        ?>
            <div style="margin-bottom: 15px; text-align: right; padding: 15px 15px 0 15px;">
                <a href="admin/mati/print_lurah_mati.php?action=all" target="_blank" class="btn btn-primary" style="background: #3c8dbc; border: none; font-weight: bold; padding: 8px 15px; border-radius: 5px; color: white; text-decoration: none;">
                    <i class="fa fa-print"></i> Cetak Semua Data Menunggu Persetujuan
                </a>
            </div>
        <?php endif; ?>
        <div class="table-responsive">
            <table id="example1" class="table table-bordered table-striped" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th width="120">ID Berkas</th>
                        <th>Pelapor</th>
                        <th width="180">Berkas Pendukung</th>
                        <th width="130">Status Layanan</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = (is_admin_or_petugas($level))
                        ? $koneksi->query("SELECT p.*, u.username FROM tb_data_mati p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.status != 'selesai' ORDER BY p.id_mati DESC")
                        : $koneksi->query("SELECT p.*, u.username FROM tb_data_mati p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.id_pengguna='$id_user' ORDER BY p.id_mati DESC");

                    while ($data = $sql->fetch_assoc()):
                        $status = $data['status'];
                    ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td><span style="background:#f4f4f4; padding:2px 5px; border-radius:3px; font-family:monospace;"><?= $data['id_mati']; ?></span></td>
                            <td>
                                <b><?= htmlspecialchars($data['pemohon']); ?></b><br>
                                <small class="text-muted"><i class="fa fa-user"></i> <?= htmlspecialchars($data['username'] ?: $data['nama']); ?></small>
                            </td>
                            <td>
                                <?php 
                                $files = [
                                    'fotocopy_ktp' => 'fa-credit-card',
                                    'fotocopy_kk' => 'fa-users',
                                    'surat_rt' => 'fa-file-text',
                                    'ktp_pelapor' => 'fa-credit-card',
                                    'saksi_1' => 'fa-users'
                                ];
                                foreach ($files as $col => $lbl): 
                                    $exists = !empty($data[$col]);
                                ?>
                                    <a href="<?= $exists ? 'uploads/'.$data[$col] : '#' ?>" class="btn btn-xs <?= $exists ? 'btn-info' : 'btn-default' ?>" style="margin-bottom:2px;" title="<?= str_replace('_', ' ', $col) ?>">
                                        <i class="fa <?= $lbl ?>"></i>
                                    </a>
                                <?php endforeach; ?>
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
                                        <a href="admin/mati/verifikasi_mati.php?id=<?= $data['id_mati']; ?>" class="action-btn-v btn-v-approve" title="Verifikasi"><i class="fa fa-check"></i></a>
                                        <a href="javascript:void(0);" onclick="rejectData('admin/mati/tolak_mati.php?id=<?= $data['id_mati']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                    <?php elseif ($status === 'verified'): ?>
                                        <?php if ($level === 'Petugas' || $level === 'Administrator'): ?>
                                            <a href="admin/mati/print_lurah_mati.php?id=<?= $data['id_mati']; ?>" target="_blank" class="action-btn-v btn-v-print" title="Print Laporan"><i class="fa fa-print"></i></a>
                                            <a href="?page=MyApp/form_cetak_mati&id=<?= $data['id_mati']; ?>" class="action-btn-v btn-v-approve" title="Setujui"><i class="fa fa-check"></i></a>
                                            <a href="javascript:void(0);" onclick="rejectData('admin/mati/tolak_mati.php?id=<?= $data['id_mati']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;"><i class="fa fa-clock-o"></i> Proses Petugas</span>
                                        <?php endif; ?>
                                    <?php elseif ($status === 'menunggu_admin' || $status === 'accepted'): ?>
                                        <?php if ($level === 'Administrator'): ?>
                                            <a href="?page=MyApp/form_cetak_mati&id=<?= $data['id_mati']; ?>" class="action-btn-v btn-v-approve" title="Finalisasi"><i class="fa fa-check"></i></a>
                                            <a href="javascript:void(0);" onclick="rejectData('admin/mati/tolak_mati.php?id=<?= $data['id_mati']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;"><i class="fa fa-clock-o"></i> Proses Admin</span>
                                        <?php endif; ?>
                                    <?php elseif (in_array($status, ['pelayanan_cetak', 'pelayanan_pending'])): ?>
                                        <a href="?page=MyApp/form_cetak_mati&id=<?= $data['id_mati']; ?>&print=true" class="action-btn-v btn-v-print" title="Form Cetak"><i class="fa fa-print"></i></a>
                                        <a href="?page=MyApp/form_cetak_mati&id=<?= $data['id_mati']; ?>" class="action-btn-v btn-v-edit" style="background:#f39c12; color:white;" title="Edit Data Cetak"><i class="fa fa-edit"></i></a>
                                        <a href="admin/mati/arsip_mati.php?id=<?= $data['id_mati']; ?>" class="action-btn-v btn-v-approve" style="background:#8a6d3b; color:white;" title="Arsipkan"><i class="fa fa-archive"></i></a>
                                    <?php else: ?>
                                        <?php if ($status === 'denied'): ?>
                                            <a href="admin/mati/delete_mati.php?id=<?= $data['id_mati']; ?>" onclick="return confirm('Apakah anda yakin ingin menghapus berkas yang ditolak ini?')" class="action-btn-v btn-v-reject" title="Hapus Berkas"><i class="fa fa-trash"></i></a>
                                        <?php elseif ($level === 'Administrator'): ?>
                                            <a href="javascript:void(0);" onclick="rejectData('admin/mati/tolak_mati.php?id=<?= $data['id_mati']; ?>')" class="action-btn-v btn-v-reject" title="Tolak"><i class="fa fa-times"></i></a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php else: // Pemohon ?>
                                    <?php if ($status === 'denied'): ?>
                                        <a href="?page=MyApp/edit_mati&id=<?= $data['id_mati']; ?>" class="btn btn-warning btn-sm" style="margin-bottom: 5px;">Perbaiki</a>
                                        <div style="color:#dd4b39; font-size:11px; font-weight:bold; line-height:1.2; text-align:left; margin-top:4px;">
                                            Alasan Tolak:<br><?= htmlspecialchars($data['reject_reason']); ?>
                                        </div>
                                    <?php elseif ($status === 'pelayanan_cetak' || $status === 'selesai'): ?>
                                        <a href="?page=MyApp/form_cetak_mati&id=<?= $data['id_mati']; ?>&print=true" class="btn btn-success btn-sm"><i class="fa fa-print"></i> Cetak</a>
                                        <?php 
                                        $id_trx = $data['id_mati'];
                                        $cek_review = $koneksi->query("SELECT id_survey FROM tb_survey WHERE id_transaksi = '$id_trx'");
                                        if ($cek_review->num_rows == 0):
                                        ?>
                                        <a href="?page=MyApp/survey_form&trx=<?= $id_trx; ?>&jenis=Surat Kematian" class="btn btn-info btn-sm" style="margin-left: 5px;"><i class="fa fa-star"></i> Beri Ulasan</a>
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
                text.textContent = fileName.length > 15 ? fileName.substring(0, 12) + '...' : fileName;
                text.style.color = '#00a65a';
                text.classList.remove('text-muted');
            } else {
                let originalText = wrapper.getAttribute('title') || 'Pilih File';
                if(originalText === 'KTP Meninggal') originalText = 'KTP Alm';
                else if(originalText === 'KK Meninggal') originalText = 'KK Alm';
                else if(originalText === 'Surat RT') originalText = 'Ket RT';
                else if(originalText === 'KTP Pelapor') originalText = 'KTP Pelapor';
                else if(originalText === 'KK Pelapor') originalText = 'KK Pelapor';

                wrapper.style.borderColor = '#ddd';
                wrapper.style.backgroundColor = '#fafafa';
                icon.className = 'fa fa-upload text-muted';
                icon.style.color = '';
                text.textContent = originalText;
                text.style.color = '';
                text.classList.add('text-muted');
            }
        });
    });
});

function rejectData(url) {
    window.location.href = "?page=MyApp/tolak_pelayanan&target=" + encodeURIComponent(url);
}
</script>