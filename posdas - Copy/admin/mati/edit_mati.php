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

// ===============================
// Ambil data lama
// ===============================
if (isset($_GET['id'])) {
    $id_mati = $_GET['id'];
    $sql = $koneksi->query("SELECT * FROM tb_data_mati WHERE id_mati='$id_mati' AND id_pengguna='$id_user'");
    $data = $sql->fetch_assoc();

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=MyApp/data_mati';</script>";
        exit;
    }
}

// ===============================
// PROSES UPDATE
// ===============================
if (isset($_POST['update'])) {

    $folderUpload = "uploads/";
    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0777, true);
    }

    // File lama
    $surat_rt      = $data['surat_rt'];
    $fotocopy_ktp  = $data['fotocopy_ktp'];
    $fotocopy_kk   = $data['fotocopy_kk'];
    $ktp_pelapor   = $data['ktp_pelapor'];
    $saksi_1       = $data['saksi_1'];

    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    // Upload file jika diubah
    foreach (['surat_rt', 'fotocopy_ktp', 'fotocopy_kk', 'ktp_pelapor', 'saksi_1'] as $file_field) {

        if (!empty($_FILES[$file_field]['name'])) {

            $file_name = $_FILES[$file_field]['name'];
            $tmp_name = $_FILES[$file_field]['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed_ext)) {
                echo "<script>alert('File $file_field tidak valid! Hanya PDF/JPG/JPEG/PNG.');</script>";
                exit;
            }

            $new_name = $file_field . "_" . time() . "." . $ext;
            move_uploaded_file($tmp_name, $folderUpload . $new_name);

            ${$file_field} = $new_name; // Ganti file lama
        }
    }

    // Input baru
    $pemohon = $koneksi->real_escape_string($_POST['pemohon']);
    $keperluan = $koneksi->real_escape_string($_POST['keperluan']);

    // Update database
    $query = $koneksi->query("
        UPDATE tb_data_mati SET 
            pemohon='$pemohon',
            keperluan='$keperluan',
            fotocopy_ktp='$fotocopy_ktp',
            fotocopy_kk='$fotocopy_kk',
            surat_rt='$surat_rt',
            ktp_pelapor='$ktp_pelapor',
            saksi_1='$saksi_1',
            status='pending',
            reject_reason='',
            file_acc=''
        WHERE id_mati='$id_mati' AND id_pengguna='$id_user'
    ");

    if ($query) {
        echo "<script>
            alert('Data berhasil diperbarui! Menunggu verifikasi ulang.');
            window.location='?page=MyApp/data_mati';
        </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">Edit Data Mati</h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Perbarui Data Mati dan Dokumen</h3>
        </div>

        <div class="box-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Nama Pengguna:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($nama_pengguna); ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Nama Pemohon:</label>
                    <input type="text" name="pemohon" class="form-control"
                        value="<?= htmlspecialchars($data['pemohon']); ?>" required>
                </div>

                <!-- Hubungan -->
                <div class="form-group">
                    <label>Hubungan:</label>
                    <select name="keperluan" class="form-control" required>
                        <option value="">-- Pilih Hubungan Dengan yang Meninggal --</option>
                        <?php
                        $opsi = [
                            "suami",
                            "istri",
                            "anak kandung",
                            "anak angkat",
                            "ayah",
                            "ibu",
                            "kakak",
                            "adik",
                            "cucu",
                            "kakek",
                            "nenek",
                            "paman",
                            "bibi",
                            "keponakan",
                            "mertua",
                            "menantu",
                            "sepupu",
                            "tetangga",
                            "ketua rt",
                            "ketua rw",
                            "kerabat lainnya",
                            "tidak ada hubungan keluarga"
                        ];
                        foreach ($opsi as $o):
                        ?>
                            <option value="<?= $o ?>" <?= ($data['keperluan'] == $o ? 'selected' : '') ?>>
                                <?= ucfirst($o) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- UPLOAD FILE -->
                <div class="form-group">
                    <label>Surat Pengantar RT (kosongkan jika tidak diubah):</label>
                    <input type="file" name="surat_rt" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <a href="uploads/<?= $data['surat_rt']; ?>" target="_blank" class="btn btn-link">
                        <i class="fa fa-file"></i> Lihat File Lama
                    </a>
                </div>

                <div class="form-group">
                    <label>Fotocopy KTP (kosongkan jika tidak diubah):</label>
                    <input type="file" name="fotocopy_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <a href="uploads/<?= $data['fotocopy_ktp']; ?>" target="_blank" class="btn btn-link">
                        <i class="fa fa-file"></i> Lihat File Lama
                    </a>
                </div>

                <div class="form-group">
                    <label>Fotocopy KK (kosongkan jika tidak diubah):</label>
                    <input type="file" name="fotocopy_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <a href="uploads/<?= $data['fotocopy_kk']; ?>" target="_blank" class="btn btn-link">
                        <i class="fa fa-file"></i> Lihat File Lama
                    </a>
                </div>

                <div class="form-group">
                    <label>KTP Pelapor (kosongkan jika tidak diubah):</label>
                    <input type="file" name="ktp_pelapor" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <a href="uploads/<?= $data['ktp_pelapor']; ?>" target="_blank" class="btn btn-link">
                        <i class="fa fa-file"></i> Lihat File Lama
                    </a>
                </div>

                <div class="form-group">
                    <label>KTP Saksi 1 (kosongkan jika tidak diubah):</label>
                    <input type="file" name="saksi_1" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <a href="uploads/<?= $data['saksi_1']; ?>" target="_blank" class="btn btn-link">
                        <i class="fa fa-file"></i> Lihat File Lama
                    </a>
                </div>

                <div class="text-center">
                    <button type="submit" name="update" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="?page=MyApp/data_mati" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</section>