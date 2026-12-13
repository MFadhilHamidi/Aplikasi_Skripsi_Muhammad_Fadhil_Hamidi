<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (!isset($_SESSION['ses_id'])) {
    echo "<script>alert('Anda harus login'); window.location='login.php';</script>";
    exit;
}

$id_user = $_SESSION['ses_id'];
$nama_pengguna = $_SESSION['ses_nama'];

// === Ambil data lama ===
if (isset($_GET['id'])) {
    $id_rumah = $_GET['id'];
    $sql = $koneksi->query("SELECT * FROM tb_data_rumah WHERE id_rumah='$id_rumah' AND id_pengguna='$id_user'");
    $data = $sql->fetch_assoc();

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=MyApp/data_rumah';</script>";
        exit;
    }
}

// === Proses update ===
if (isset($_POST['update'])) {
    $folderUpload = "uploads/";
    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0777, true);
    }

    $surat_rt = $data['surat_rt'];
    $fotocopy_ktp = $data['fotocopy_ktp'];
    $fotocopy_kk = $data['fotocopy_kk'];

    // Validasi dan unggah file baru jika ada
    foreach (['surat_rt', 'fotocopy_ktp', 'fotocopy_kk'] as $file_field) {
        if (!empty($_FILES[$file_field]['name'])) {
            $file_name = $_FILES[$file_field]['name'];
            $tmp_name = $_FILES[$file_field]['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($ext, $allowed_ext)) {
                echo "<script>alert('File $file_field tidak valid! Hanya PDF, JPG, JPEG, PNG.');</script>";
                exit;
            }

            $new_name = $file_field . "_" . time() . "." . $ext;
            move_uploaded_file($tmp_name, $folderUpload . $new_name);
            ${$file_field} = $new_name; // Update nama file yang baru
        }
    }

    // Ambil input baru
    $pemohon   = $koneksi->real_escape_string($_POST['pemohon']);
    $keperluan = $koneksi->real_escape_string($_POST['keperluan'] ?? '');
    
    $tujuan_keperluan_val = $_POST['tujuan_keperluan'];
    if ($tujuan_keperluan_val === 'Lainnya') {
        $tujuan_keperluan_val = $_POST['tujuan_keperluan_lainnya'];
    }
    $tujuan_keperluan_safe = mysqli_real_escape_string($koneksi, $tujuan_keperluan_val);
    
    $kondisi   = $koneksi->real_escape_string($_POST['kondisi']);

    // Update data dan ubah status kembali ke 'pending'
    $query = $koneksi->query("UPDATE tb_data_rumah SET 
        pemohon='$pemohon',
        keperluan='$keperluan',
        tujuan_keperluan='$tujuan_keperluan_safe',
        kondisi='$kondisi',
        fotocopy_ktp='$fotocopy_ktp',
        fotocopy_kk='$fotocopy_kk',
        surat_rt='$surat_rt',
        status='pending',
        reject_reason='',
        file_acc=''
        WHERE id_rumah='$id_rumah' AND id_pengguna='$id_user'");

    if ($query) {
        echo "<script>
            alert('Data berhasil diperbarui! Menunggu verifikasi ulang.');
            window.location='?page=MyApp/data_rumah';
        </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">Edit Data Rumah</h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Perbarui Data Rumah dan Dokumen</h3>
        </div>
        <div class="box-body">
            <form method="POST" enctype="multipart/form-data">
                <!-- Nama Pengguna -->
                <div class="form-group">
                    <label>Nama Pengguna:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($nama_pengguna); ?>" readonly>
                </div>

                <!-- Nama Pemohon -->
                <div class="form-group">
                    <label>Nama Pemohon:</label>
                    <input type="text" name="pemohon" class="form-control"
                        value="<?= htmlspecialchars($data['pemohon']); ?>" required>
                </div>

                <?php
                    $tujuan_db = $data['tujuan_keperluan'] ?? '';
                    $is_lainnya = !in_array($tujuan_db, ['', 'Bank', 'Kampus', 'BPJS']);
                ?>
                <!-- ✅ Keperluan Baru -->
                <div class="form-group">
                    <label>Keperluan:</label>
                    <select name="tujuan_keperluan" id="tujuan_keperluan" class="form-control" required onchange="checkKeperluan(this)">
                        <option value="">-- Pilih Keperluan --</option>
                        <option value="Bank" <?= $tujuan_db == 'Bank' ? 'selected' : ''; ?>>Bank</option>
                        <option value="Kampus" <?= $tujuan_db == 'Kampus' ? 'selected' : ''; ?>>Kampus</option>
                        <option value="BPJS" <?= $tujuan_db == 'BPJS' ? 'selected' : ''; ?>>BPJS</option>
                        <option value="Lainnya" <?= $is_lainnya && $tujuan_db != '' ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group" id="keperluan_lainnya_group" style="<?= $is_lainnya && $tujuan_db != '' ? 'display: block;' : 'display: none;'; ?>">
                    <label>Sebutkan Keperluannya:</label>
                    <input type="text" name="tujuan_keperluan_lainnya" id="tujuan_keperluan_lainnya" class="form-control" placeholder="Sebutkan Keperluannya: ..................." value="<?= $is_lainnya && $tujuan_db != '' ? htmlspecialchars($tujuan_db) : ''; ?>">
                </div>

                <!-- Bank / Lembaga -->
                <div class="form-group">
                    <label>Bank / Lembaga (Opsional):</label>
                    <select name="keperluan" class="form-control">
                        <option value="">-- Pilih Lembaga --</option>
                        <option value="Bank BTN" <?= $data['keperluan'] == 'Bank BTN' ? 'selected' : ''; ?>>Bank BTN</option>
                        <option value="Bank BSI" <?= $data['keperluan'] == 'Bank BSI' ? 'selected' : ''; ?>>Bank BSI</option>
                        <option value="Bank BRI" <?= $data['keperluan'] == 'Bank BRI' ? 'selected' : ''; ?>>Bank BRI</option>
                        <option value="Bank Mandiri" <?= $data['keperluan'] == 'Bank Mandiri' ? 'selected' : ''; ?>>Bank Mandiri</option>
                        <option value="Bank Mega Syariah" <?= $data['keperluan'] == 'Bank Mega Syariah' ? 'selected' : ''; ?>>Bank Mega Syariah</option>
                    </select>
                </div>

                <!-- Kondisi / Tempat Tinggal -->
                <div class="form-group">
                    <label>Tempat Tinggal Saat Ini:</label>
                    <select name="kondisi" class="form-control" required>
                        <option value="">-- Pilih Tempat Tinggal --</option>
                        <option value="Tidak Memiliki Rumah" <?= $data['kondisi'] == 'Tidak Memiliki Rumah' ? 'selected' : ''; ?>>Tidak Memiliki Rumah</option>
                        <option value="Menumpang di Rumah Orang Tua" <?= $data['kondisi'] == 'Menumpang di Rumah Orang Tua' ? 'selected' : ''; ?>>Menumpang di Rumah Orang Tua</option>
                        <option value="Mengontrak" <?= $data['kondisi'] == 'Mengontrak' ? 'selected' : ''; ?>>Mengontrak</option>
                        <option value="Lainnya" <?= $data['kondisi'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </div>

                <!-- Dokumen -->
                <div class="form-group">
                    <label>Surat Pengantar RT (kosongkan jika tidak diubah):</label>
                    <input type="file" name="surat_rt" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <?php if (!empty($data['surat_rt'])): ?>
                        <a href="uploads/<?= $data['surat_rt']; ?>" target="_blank" class="btn btn-link">
                            <i class="fa fa-file"></i> Lihat File Lama
                        </a>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Fotocopy KTP (kosongkan jika tidak diubah):</label>
                    <input type="file" name="fotocopy_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <?php if (!empty($data['fotocopy_ktp'])): ?>
                        <a href="uploads/<?= $data['fotocopy_ktp']; ?>" target="_blank" class="btn btn-link">
                            <i class="fa fa-file"></i> Lihat File Lama
                        </a>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Fotocopy KK (kosongkan jika tidak diubah):</label>
                    <input type="file" name="fotocopy_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <?php if (!empty($data['fotocopy_kk'])): ?>
                        <a href="uploads/<?= $data['fotocopy_kk']; ?>" target="_blank" class="btn btn-link">
                            <i class="fa fa-file"></i> Lihat File Lama
                        </a>
                    <?php endif; ?>
                </div>

                <div class="text-center">
                    <button type="submit" name="update" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="?page=MyApp/data_rumah" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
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
</script>