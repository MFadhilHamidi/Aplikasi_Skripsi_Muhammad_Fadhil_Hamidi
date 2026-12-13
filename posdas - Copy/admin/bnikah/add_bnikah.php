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
        FORM TAMBAH DATA BELUM NIKAH
    </h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Isi Data Belum Nikah</h3>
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



                <!-- ✅ Surat RT Tidak Nikah -->
                <div class="form-group">
                    <label>Surat Pengantar RT Tidak Belum Nikah:</label>
                    <input type="file" name="surat_rt" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Fotocopy KTP -->
                <div class="form-group">
                    <label>Fotocopy KTP Orang Tua:</label>
                    <input type="file" name="fotocopy_ktp" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Fotocopy KK -->
                <div class="form-group">
                    <label>Fotocopy KK Orang Tua:</label>
                    <input type="file" name="fotocopy_kk" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Surat KTP Bersangkutan -->
                <div class="form-group">
                    <label>Fotocopy KTP Bersangkutan:</label>
                    <input type="file" name="ktp_bersangkutan" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Surat KK Bersangkutan -->
                <div class="form-group">
                    <label>Fotocopy KK Bersangkutan:</label>
                    <input type="file" name="kk_bersangkutan" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Saksi 1 -->
                <div class="form-group">
                    <label>Fotocopy KTP Saksi 1:</label>
                    <input type="file" name="saksi_1" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Saksi 2 -->
                <div class="form-group">
                    <label>Fotocopy KTP Saksi 2:</label>
                    <input type="file" name="saksi_2" class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <!-- ✅ Tombol -->
                <div class="text-center">
                    <button type="submit" name="simpan" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Data
                    </button>
                    <a href="?page=MyApp/data_bnikah" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php
    // ============================================================
    // ✅ PROSES SIMPAN DATA (MATCH WITH data_bnikah.php)
    // ============================================================
    if (isset($_POST['simpan'])) {

        // === Generate ID Otomatis ===
        $carikode = $koneksi->query("SELECT id_bnikah FROM tb_data_bnikah ORDER BY id_bnikah DESC LIMIT 1");
        $datakode = $carikode->fetch_assoc();
        $id_bnikah = $datakode ? "N" . str_pad(substr($datakode['id_bnikah'], 1) + 1, 3, "0", STR_PAD_LEFT) : "N001";

        // === Upload Folder ===
        $folderUpload = "uploads/";
        if (!is_dir($folderUpload)) mkdir($folderUpload, 0777, true);

        // === Valid Extensions ===
        $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];
        $uploads = [];

        // ✅ Loop exactly like data_bnikah.php
        foreach (['saksi_1', 'saksi_2', 'surat_rt', 'fotocopy_ktp', 'fotocopy_kk', 'ktp_bersangkutan',  'kk_bersangkutan'] as $file_key) {
            if (!empty($_FILES[$file_key]['name'])) {

                $file_name = $_FILES[$file_key]['name'];
                $tmp_name  = $_FILES[$file_key]['tmp_name'];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed_ext)) {

                    $new_name = $file_key . "_" . time() . "." . $ext;
                    move_uploaded_file($tmp_name, $folderUpload . $new_name);
                    $uploads[$file_key] = $new_name;
                } else {
                    echo "<script>alert('File $file_key tidak valid!');</script>";
                    exit;
                }
            } else {
                echo "<script>alert('File $file_key wajib diupload!');</script>";
                exit;
            }
        }

        $pemohon_safe   = $koneksi->real_escape_string($_POST['pemohon']);

        // ✅ Insert must match data_bnikah.php exactly (now includes keperluan)
        $sql = $koneksi->query("
            INSERT INTO tb_data_bnikah 
            (id_bnikah, nama, pemohon, keperluan, saksi_1, saksi_2, fotocopy_ktp, fotocopy_kk, surat_rt, ktp_bersangkutan, kk_bersangkutan, status, file_acc, reject_reason, id_pengguna)
            VALUES
            ('$id_bnikah', '$nama_user', '$pemohon_safe', '-',
            '{$uploads['saksi_1']}', '{$uploads['saksi_2']}',
            '{$uploads['fotocopy_ktp']}', '{$uploads['fotocopy_kk']}',
            '{$uploads['surat_rt']}', '{$uploads['ktp_bersangkutan']}',
            '{$uploads['kk_bersangkutan']}','pending', '', '', '$id_user')
        ");

        if ($sql) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='?page=MyApp/data_bnikah';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
    }
    ?>
</section>