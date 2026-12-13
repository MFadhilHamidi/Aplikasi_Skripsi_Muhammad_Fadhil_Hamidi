<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ===============================
// ✅ CEK LOGIN
// ===============================
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$id_user        = $_SESSION['ses_id'];
$nama_pengguna  = $_SESSION['ses_nama'];
$level          = $_SESSION['ses_level'];

// Hanya user (bukan admin/petugas) yang boleh edit data ditolak
if (in_array($level, ['Administrator', 'Petugas'])) {
    echo "<script>alert('Admin/Petugas tidak dapat mengedit data ini.'); window.location='index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

// ===============================
// ✅ Ambil Data Lama
// ===============================
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak valid!'); window.location='index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

$id_bnikah = $_GET['id'];

$sql = $koneksi->query("SELECT * FROM tb_data_bnikah WHERE id_bnikah='$id_bnikah' AND id_pengguna='$id_user'");
$data = $sql->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

if ($data['status'] !== 'denied') {
    echo "<script>alert('Hanya data yang ditolak yang dapat diperbaiki.'); window.location='index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

// ===============================
// ✅ PROSES UPDATE
// ===============================
if (isset($_POST['update'])) {

    $folderUpload = "uploads/";
    if (!is_dir($folderUpload)) mkdir($folderUpload, 0777, true);

    // Ambil file lama
    $file_fields = [
        'saksi_1',
        'saksi_2',
        'surat_rt',
        'fotocopy_ktp',
        'fotocopy_kk',
        'ktp_bersangkutan',
        'kk_bersangkutan'
    ];

    foreach ($file_fields as $field) {
        $$field = $data[$field]; // simpan nama lama
    }

    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    foreach ($file_fields as $field) {
        if (!empty($_FILES[$field]['name'])) {

            $file_name = $_FILES[$field]['name'];
            $tmp_name  = $_FILES[$field]['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed_ext)) {
                echo "<script>alert('File $field tidak valid! Hanya PDF, JPG, JPEG, PNG.');</script>";
                exit;
            }

            $new_name = $field . "_" . time() . "." . $ext;
            move_uploaded_file($tmp_name, $folderUpload . $new_name);

            $$field = $new_name;
        }
    }

    $pemohon   = $koneksi->real_escape_string($_POST['pemohon']);

    // Update data dan reset status
    $query = $koneksi->query("
        UPDATE tb_data_bnikah SET
            pemohon='$pemohon',
            saksi_1='$saksi_1',
            saksi_2='$saksi_2',
            surat_rt='$surat_rt',
            fotocopy_ktp='$fotocopy_ktp',
            fotocopy_kk='$fotocopy_kk',
            ktp_bersangkutan='$ktp_bersangkutan',
            kk_bersangkutan='$kk_bersangkutan',
            status='pending',
            reject_reason='',
            file_acc=''
        WHERE id_bnikah='$id_bnikah' AND id_pengguna='$id_user'
    ");

    if ($query) {
        echo "<script>alert('Data berhasil diperbarui! Menunggu verifikasi ulang.'); 
              window.location='?page=MyApp/data_bnikah';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">Perbaiki Data Belum Nikah</h1>
</section>

<section class="content">
    <div class="box box-primary">

        <div class="box-header with-border">
            <h3 class="box-title">Edit Data dan Dokumen</h3>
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



                <!-- File urutan sama seperti di data_bnikah.php -->
                <?php
                $labels = [
                    "saksi_1" => "Fotocopy KTP Saksi 1 (Laki-laki):",
                    "saksi_2" => "Fotocopy KTP Saksi 2 (Laki-laki):",
                    "surat_rt" => "Surat Pengantar RT Belum Nikah:",
                    "fotocopy_ktp" => "Fotocopy KTP Orang Tua:",
                    "fotocopy_kk" => "Fotocopy Kartu Keluarga Orang Tua:",
                    "ktp_bersangkutan" => "Fotocopy KTP Bersangkutan:",
                    "kk_bersangkutan" => "Fotocopy KK Bersangkutan:"
                ];

                foreach ($labels as $field => $label):
                ?>
                    <div class="form-group">
                        <label><?= $label ?> (kosongkan jika tidak diubah):</label>
                        <input type="file" name="<?= $field ?>" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <?php if (!empty($data[$field])): ?>
                            <a href="uploads/<?= $data[$field] ?>" target="_blank" class="btn btn-link">
                                <i class="fa fa-file"></i> Lihat File Lama
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="text-center">
                    <button type="submit" name="update" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="?page=MyApp/data_bnikah" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</section>