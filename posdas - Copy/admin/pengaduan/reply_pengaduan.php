<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (isset($_GET['kode'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['kode']);
    $sql_cek = "SELECT p.*, u.nama_pengguna FROM tb_pengaduan p LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna WHERE p.id_pengaduan='$id'";
    $query_cek = mysqli_query($koneksi, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}

if (isset($_POST['btnUpdate'])) {
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $balasan = mysqli_real_escape_string($koneksi, $_POST['balasan']);

    $sql_update = "UPDATE tb_pengaduan SET status='$status', balasan='$balasan' WHERE id_pengaduan='$id'";
    $query_update = mysqli_query($koneksi, $sql_update);

    if ($query_update) {
        echo "<script>
            Swal.fire({title: 'Berhasil Diupdate', text: 'Tanggapan telah terkirim.', icon: 'success', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengaduan'; }})
        </script>";
    } else {
        echo "<script>Swal.fire('Update Gagal', 'Silahkan coba lagi.', 'error');</script>";
    }
}
?>

<section class="content-header">
    <h1><i class="fa fa-reply"></i> Balas Pengaduan</h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-5">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Detail Laporan</h3>
                </div>
                <div class="box-body">
                    <table class="table">
                        <tr><th>Pelapor</th><td>: <?= $data_cek['nama_pengguna'] ?></td></tr>
                        <tr><th>Tanggal</th><td>: <?= date('d M Y', strtotime($data_cek['tanggal'])) ?></td></tr>
                        <tr><th>Judul</th><td>: <?= $data_cek['judul'] ?></td></tr>
                        <tr><th>Isi Laporan</th><td>: <?= $data_cek['isi'] ?></td></tr>
                        <?php if ($data_cek['foto']): ?>
                        <tr><th>Bukti</th><td>: <br><img src="uploads/pengaduan/<?= $data_cek['foto'] ?>" width="100%"></td></tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Update Status & Tanggapan</h3>
                </div>
                <form method="POST">
                    <div class="box-body">
                        <div class="form-group">
                            <label>Status Pengaduan</label>
                            <select name="status" class="form-control" required>
                                <option value="diterima" <?= $data_cek['status'] == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                <option value="ditolak" <?= $data_cek['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggapan / Balasan</label>
                            <textarea name="balasan" class="form-control" rows="8" placeholder="Berikan tanggapan untuk pelapor..."><?= $data_cek['balasan'] ?></textarea>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="btnUpdate" class="btn btn-primary">Simpan Tanggapan</button>
                        <a href="?page=MyApp/data_pengaduan" class="btn btn-warning">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
