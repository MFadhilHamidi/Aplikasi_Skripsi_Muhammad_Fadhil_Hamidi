<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ CEK LOGIN
// ============================================================
if (!isset($_SESSION['ses_id']) || !isset($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../../login.php';</script>";
    exit;
}

$level      = $_SESSION['ses_level'];
$id_user    = $_SESSION['ses_id'];
$nama_user  = $_SESSION['ses_nama'];
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">
        FORM TAMBAH DATA RUMAH
    </h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Isi Data Rumah</h3>
        </div>

        <div class="box-body">
            <form method="POST" enctype="multipart/form-data">
                <!-- ✅ Nama Pengguna -->
                <div class="form-group">
                    <label>Nama Pengguna:</label>
                    <input type="text" name="nama" class="form-control"
                        value="<?= htmlspecialchars($nama_user); ?>" readonly>
                </div>

                <!-- ✅ Nama Pemohon -->
                <div class="form-group">
                    <label>Nama Pemohon:</label>
                    <input type="text" name="pemohon" class="form-control"
                        placeholder="Masukkan Nama Pemohon" required>
                </div>

                <!-- ✅ Keperluan Baru -->
                <div class="form-group">
                    <label>Keperluan:</label>
                    <select name="tujuan_keperluan" id="tujuan_keperluan" class="form-control" required onchange="checkKeperluan(this)">
                        <option value="">-- Pilih Keperluan --</option>
                        <option value="Bank">Bank</option>
                        <option value="Kampus">Kampus</option>
                        <option value="BPJS">BPJS</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group" id="keperluan_lainnya_group" style="display: none;">
                    <label>Sebutkan Keperluannya:</label>
                    <input type="text" name="tujuan_keperluan_lainnya" id="tujuan_keperluan_lainnya" class="form-control" placeholder="Sebutkan Keperluannya: ...................">
                </div>

                <!-- ✅ Pilihan Bank -->
                <div class="form-group">
                    <label>Bank / Lembaga (Opsional):</label>
                    <select name="keperluan" class="form-control">
                        <option value="">-- Pilih Lembaga --</option>
                        <option value="Bank BTN">Bank BTN</option>
                        <option value="Bank BSI">Bank BSI</option>
                        <option value="Bank BRI">Bank BRI</option>
                        <option value="Bank Mandiri">Bank Mandiri</option>
                        <option value="Bank Mega Syariah">Bank Mega Syariah</option>
                    </select>
                </div>

                <!-- ✅ Tempat Tinggal Saat Ini -->
                <div class="form-group">
                    <label>Tempat Tinggal Saat Ini:</label>
                    <select name="kondisi" class="form-control" required>
                        <option value="">-- Pilih Tempat Tinggal --</option>
                        <option value="Tidak Memiliki Rumah">Tidak Memiliki Rumah</option>
                        <option value="Menumpang di Rumah Orang Tua">Menumpang di Rumah Orang Tua</option>
                        <option value="Mengontrak">Mengontrak</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- ✅ File Upload -->
                <div class="form-group">
                    <label>Surat RT (PDF/JPG/PNG):</label>
                    <input type="file" name="surat_rt" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="form-group">
                    <label>Fotocopy KTP (PDF/JPG/PNG):</label>
                    <input type="file" name="fotocopy_ktp" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="form-group">
                    <label>Fotocopy KK (PDF/JPG/PNG):</label>
                    <input type="file" name="fotocopy_kk" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Tombol -->
                <div class="text-center">
                    <button type="submit" name="simpan" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Data
                    </button>
                    <a href="?page=MyApp/data_rumah" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php
    // ============================================================
    // ✅ PROSES SIMPAN DATA
    // ============================================================
    if (isset($_POST['simpan'])) {
        // === Generate ID Otomatis ===
        $carikode = $koneksi->query("SELECT id_rumah FROM tb_data_rumah ORDER BY id_rumah DESC LIMIT 1");
        $datakode = $carikode->fetch_assoc();
        if ($datakode) {
            $kode = (int)substr($datakode['id_rumah'], 1) + 1;
            $id_rumah = "D" . str_pad($kode, 3, "0", STR_PAD_LEFT);
        } else {
            $id_rumah = "D001";
        }

        // === Upload Folder ===
        $folderUpload = "uploads/";
        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0777, true);
        }

        // === Fungsi Upload File ===
        function uploadFile($fileInput, $prefix, $folder)
        {
            if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
                return false;
            }

            $fileTmp  = $_FILES[$fileInput]['tmp_name'];
            $fileName = basename($_FILES[$fileInput]['name']);
            $fileSize = $_FILES[$fileInput]['size'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($ext, $allowed)) {
                return false;
            }
            if ($fileSize > 2 * 1024 * 1024) { // Maksimal 2MB
                return false;
            }

            $newName = time() . "_{$prefix}_" . uniqid() . "." . $ext;
            $destination = $folder . $newName;

            return move_uploaded_file($fileTmp, $destination) ? $newName : false;
        }

        // === Upload Files ===
        $suratRTName = uploadFile('surat_rt', 'RT', $folderUpload);
        $ktpName     = uploadFile('fotocopy_ktp', 'KTP', $folderUpload);
        $kkName      = uploadFile('fotocopy_kk', 'KK', $folderUpload);

        if (!$suratRTName || !$ktpName || !$kkName) {
            echo "<script>alert('Upload file gagal! Pastikan format dan ukuran benar.');</script>";
            exit;
        }

        // === Data Form ===
        $nama_user_safe = mysqli_real_escape_string($koneksi, $nama_user);
        $pemohon_safe   = mysqli_real_escape_string($koneksi, $_POST['pemohon']);
        $bank_safe      = mysqli_real_escape_string($koneksi, $_POST['keperluan'] ?? '');
        $kondisi_safe   = mysqli_real_escape_string($koneksi, $_POST['kondisi']);
        
        $tujuan_keperluan_val = $_POST['tujuan_keperluan'];
        if ($tujuan_keperluan_val === 'Lainnya') {
            $tujuan_keperluan_val = $_POST['tujuan_keperluan_lainnya'];
        }
        $tujuan_keperluan_safe = mysqli_real_escape_string($koneksi, $tujuan_keperluan_val);

        // === Simpan ke Database ===
        $sql = $koneksi->query("
            INSERT INTO tb_data_rumah 
            (id_rumah, nama, pemohon, keperluan, tujuan_keperluan, kondisi, fotocopy_ktp, fotocopy_kk, surat_rt, status, file_acc, id_pengguna)
            VALUES
            ('$id_rumah', '$nama_user_safe', '$pemohon_safe', '$bank_safe', '$tujuan_keperluan_safe', '$kondisi_safe',
            '$ktpName', '$kkName', '$suratRTName', 'pending', '', '$id_user')
        ");

        if ($sql) {
            echo "<script>
                alert('Data berhasil disimpan!');
                window.location='?page=MyApp/data_rumah';
            </script>";
        } else {
            echo "<script>alert('Gagal menyimpan data ke database!');</script>";
        }
    }
    ?>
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