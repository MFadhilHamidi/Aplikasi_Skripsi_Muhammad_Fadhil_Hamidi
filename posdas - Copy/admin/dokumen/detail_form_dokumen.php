<?php
include "../../inc/koneksi.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['ses_level']) || $_SESSION['ses_level'] != 'Administrator') {
    echo "<script>alert('Akses ditolak!'); window.location='../login.php';</script>";
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('ID dokumen tidak ditemukan.'); window.location='?page=data_dokumen';</script>";
    exit;
}

// Ambil data dokumen
$sql = $koneksi->query("SELECT * FROM tb_form_dokumen WHERE id_form='$id'");
$data = $sql->fetch_assoc();
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='?page=data_dokumen';</script>";
    exit;
}

// Proses verifikasi
if (isset($_POST['verifikasi'])) {
    $status = $_POST['status'];
    $dasar = $_POST['dasar'];
    $tgl_surat = $_POST['tgl_surat'];

    $update = $koneksi->query("UPDATE tb_form_dokumen 
        SET status='$status', dasar='$dasar', tgl_surat='$tgl_surat' 
        WHERE id_form='$id'");

    if ($update) {
        echo "<script>alert('Status dokumen berhasil diperbarui!'); window.location='?page=data_dokumen';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<div class="card shadow-sm p-4">
    <h4 class="mb-3">Detail Berkas Pemohon</h4>
    <p class="text-muted mb-4">Periksa dan Lengkapi Data Berkas</p>

    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label>Nama Instansi</label>
                <input type="text" value="<?= $data['nama_instansi']; ?>" class="form-control" readonly>
            </div>
            <div class="col-md-6">
                <label>Bentuk Kegiatan</label>
                <input type="text" value="<?= $data['bentuk_kegiatan']; ?>" class="form-control" readonly>
            </div>

            <div class="col-md-6">
                <label>Penanggung Jawab</label>
                <input type="text" value="<?= $data['penanggung_jawab']; ?>" class="form-control" readonly>
            </div>
            <div class="col-md-6">
                <label>Waktu Kegiatan</label>
                <input type="text" value="<?= $data['waktu']; ?>" class="form-control" readonly>
            </div>

            <div class="col-md-6">
                <label>Pekerjaan</label>
                <input type="text" value="<?= $data['pekerjaan']; ?>" class="form-control" readonly>
            </div>
            <div class="col-md-6">
                <label>Tempat</label>
                <input type="text" value="<?= $data['tempat']; ?>" class="form-control" readonly>
            </div>

            <div class="col-md-6">
                <label>Alamat</label>
                <input type="text" value="<?= $data['alamat']; ?>" class="form-control" readonly>
            </div>
            <div class="col-md-6">
                <label>Kecamatan</label>
                <input type="text" value="<?= $data['kecamatan']; ?>" class="form-control" readonly>
            </div>

            <div class="col-md-6">
                <label>No. HP</label>
                <input type="text" value="<?= $data['no_hp']; ?>" class="form-control" readonly>
            </div>
            <div class="col-md-6">
                <label>Dalam Rangka</label>
                <input type="text" value="<?= $data['dalam_rangka']; ?>" class="form-control" readonly>
            </div>

            <div class="col-md-6">
                <label>Jumlah Peserta</label>
                <input type="text" value="<?= $data['jumlah_peserta']; ?>" class="form-control" readonly>
            </div>

            <div class="col-md-6">
                <label>Cek Berkas</label><br>
                <?php if (!empty($data['file_upload'])) { ?>
                    <a href="../../file_dokumen/<?= $data['file_upload']; ?>" target="_blank" class="btn btn-info">
                        <i class="fa fa-file"></i> Lihat Berkas
                    </a>
                <?php } else { ?>
                    <span class="text-danger">Tidak ada berkas</span>
                <?php } ?>
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-3">
            <div class="col-md-6">
                <label>Dasar</label>
                <input type="text" name="dasar" class="form-control" placeholder="Masukkan dasar" required>
            </div>
            <div class="col-md-6">
                <label>Tanggal Surat</label>
                <input type="date" name="tgl_surat" class="form-control" required>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" name="verifikasi" value="Diterima" class="btn btn-success me-2">
                <i class="fa fa-check"></i> Diterima
            </button>
            <button type="submit" name="verifikasi" value="Ditolak" class="btn btn-danger">
                <i class="fa fa-times"></i> Ditolak
            </button>
        </div>
    </form>
</div>