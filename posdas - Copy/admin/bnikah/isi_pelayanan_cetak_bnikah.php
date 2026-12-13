<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// Pastikan pengguna login
if (!isset($_SESSION['ses_id']) || !isset($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

// Ambil ID dari parameter
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Parameter tidak valid!'); window.location='index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data bnikah untuk verifikasi
$query = $koneksi->query("SELECT * FROM tb_data_bnikah WHERE id_bnikah='$id'");
$data = $query->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data bnikah tidak ditemukan!'); window.location='index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

// Proses upload file ACC
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file = $_FILES['file_acc'];
    $folder = "file_acc/";

    // Pastikan folder tersedia
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_file = $file['name'];
    $tmp_file  = $file['tmp_name'];
    $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

    // Validasi ekstensi file
    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed_ext)) {
        echo "<script>alert('Format file tidak valid! Hanya PDF, JPG, JPEG, dan PNG yang diizinkan.');</script>";
    } else {
        $nama_baru = $id . "_ACC_" . time() . "." . $ext;
        $path_simpan = $folder . $nama_baru;

        if (move_uploaded_file($tmp_file, $path_simpan)) {
            // Simpan ke database
            $sql_update = "
                UPDATE tb_data_bnikah 
                SET status='accepted', file_acc='$nama_baru' 
                WHERE id_bnikah='$id'
            ";
            $query_update = $koneksi->query($sql_update);

            if ($query_update) {
            kirim_notif_wa($koneksi, 'tb_data_bnikah', 'id_bnikah', $id);
            kirim_notif_telegram($koneksi, 'tb_data_bnikah', 'id_bnikah', $id);
                echo "<script>
                    alert('File ACC berhasil diupload dan status diperbarui!');
                    window.location = 'index.php?page=MyApp/data_bnikah';
                </script>";
            } else {
                echo "<script>alert('Gagal menyimpan data ke database!');</script>";
            }
        } else {
            echo "<script>alert('Gagal mengupload file ke server!');</script>";
        }
    }
}
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">UPLOAD FILE ACC PELAYANAN CETAK BNIKAH</h1>
    <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-home"></i> Beranda</a></li>
        <li class="active">Isi Pelayanan Cetak Bnikah</li>
    </ol>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Upload File Persetujuan (ACC)</h3>
        </div>
        <div class="box-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>ID Bnikah</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['id_bnikah']); ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Nama Pengguna</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Pilih File ACC (PDF / JPG / JPEG / PNG)</label>
                    <input type="file" name="file_acc" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-upload"></i> Upload & Simpan
                    </button>
                    <a href="index.php?page=MyApp/data_bnikah" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($data['file_acc'])): ?>
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">File ACC Saat Ini</h3>
            </div>
            <div class="box-body text-center">
                <a href="file_acc/<?= htmlspecialchars($data['file_acc']); ?>" target="_blank" class="btn btn-info btn-lg">
                    <i class="fa fa-file"></i> Lihat File ACC
                </a>
            </div>
        </div>
    <?php endif; ?>
</section>
