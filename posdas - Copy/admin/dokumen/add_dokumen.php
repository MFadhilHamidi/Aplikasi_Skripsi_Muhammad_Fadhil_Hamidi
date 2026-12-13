<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// Cek login
if (!isset($_SESSION['ses_id']) || !isset($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login'); window.location='login.php';</script>";
    exit;
}

$id_user = $_SESSION['ses_id'];
$nama_user = $_SESSION['ses_nama'];
$level = $_SESSION['ses_level'];

// === Generate ID Dokumen Otomatis ===
$cek = $koneksi->query("SELECT id_dokumen FROM tb_dokumen ORDER BY id_dokumen DESC LIMIT 1");
if ($cek->num_rows > 0) {
    $row = $cek->fetch_assoc();
    $lastId = (int) substr($row['id_dokumen'], 1);
    $urut = $lastId + 1;
} else {
    $urut = 1;
}
$id_dokumen = "D" . str_pad($urut, 3, "0", STR_PAD_LEFT);

// === Simpan Data ===
if (isset($_POST['Simpan'])) {
    $saksi_1 = $_POST['saksi_1'];
    $saksi_2 = $_POST['saksi_2'];

    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    // Upload Surat RT
    $surat_rt = "";
    if (!empty($_FILES['surat_rt']['name'])) {
        $ext1 = strtolower(pathinfo($_FILES['surat_rt']['name'], PATHINFO_EXTENSION));
        if (in_array($ext1, $allowed_ext)) {
            $surat_rt = "suratrt_" . time() . "." . $ext1;
            move_uploaded_file($_FILES['surat_rt']['tmp_name'], "uploads/" . $surat_rt);
        }
    }

    // Upload Fotocopy KTP
    $fotocopy_ktp = "";
    if (!empty($_FILES['fotocopy_ktp']['name'])) {
        $ext2 = strtolower(pathinfo($_FILES['fotocopy_ktp']['name'], PATHINFO_EXTENSION));
        if (in_array($ext2, $allowed_ext)) {
            $fotocopy_ktp = "ktp_" . time() . "." . $ext2;
            move_uploaded_file($_FILES['fotocopy_ktp']['tmp_name'], "uploads/" . $fotocopy_ktp);
        }
    }

    // Simpan ke DB
    $sql_simpan = "INSERT INTO tb_dokumen 
        (id_dokumen, id_pengguna, Nama, saksi_1, saksi_2, surat_rt, fotocopy_ktp, status, file_acc, level) 
        VALUES (
        '$id_dokumen',
        '$id_user',
        '$nama_user',
        '$saksi_1',
        '$saksi_2',
        '$surat_rt',
        '$fotocopy_ktp',
        'Pending',
        '',
        '$level')";

    $query_simpan = mysqli_query($koneksi, $sql_simpan);

    if ($query_simpan) {
        echo "<script>
        alert('Data berhasil ditambahkan');
        window.location = 'index.php?page=MyApp/data_dokumen';
        </script>";
    } else {
        echo "<script>
        alert('Data gagal disimpan: " . mysqli_error($koneksi) . "');
        window.location = 'index.php?page=MyApp/add_dokumen';
        </script>";
    }
}
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">
        TAMBAH PERSYARATAN BELUM PERNAH NIKAH
    </h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Form Tambah Dokumen</h3>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="box-body">

                <div class="form-group">
                    <label>ID Dokumen</label>
                    <input type="text" name="id_dokumen" class="form-control" value="<?= $id_dokumen; ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="Nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Saksi 1</label>
                    <input type="text" name="saksi_1" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Saksi 2</label>
                    <input type="text" name="saksi_2" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Upload Surat RT (PDF/JPG/PNG)</label>
                    <input type="file" name="surat_rt" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="form-group">
                    <label>Upload Fotocopy KTP (PDF/JPG/PNG)</label>
                    <input type="file" name="fotocopy_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

            </div>
            <div class="box-footer">
                <button type="submit" name="Simpan" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan
                </button>
                <a href="?page=MyApp/data_dokumen" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</section>