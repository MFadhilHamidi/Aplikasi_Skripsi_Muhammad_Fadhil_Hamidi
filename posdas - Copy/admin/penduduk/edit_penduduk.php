<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (isset($_GET['kode'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['kode']);
    $sql_cek = "SELECT * FROM tb_penduduk WHERE id_penduduk='$id'";
    $query_cek = mysqli_query($koneksi, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}

if (isset($_POST['btnUpdate'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $no_kk = mysqli_real_escape_string($koneksi, $_POST['no_kk']);
    $nama_pengguna = mysqli_real_escape_string($koneksi, $_POST['nama_pengguna']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tgl_lahir = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $agama = mysqli_real_escape_string($koneksi, $_POST['agama']);
    $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
    $rt = mysqli_real_escape_string($koneksi, $_POST['rt']);
    $rw = mysqli_real_escape_string($koneksi, $_POST['rw']);
    $status_penduduk = mysqli_real_escape_string($koneksi, $_POST['status_penduduk']);
    $status_perkawinan = mysqli_real_escape_string($koneksi, $_POST['status_perkawinan']);
    $no_wa = mysqli_real_escape_string($koneksi, $_POST['no_wa']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    $sql_update = "UPDATE tb_penduduk SET 
        nik='$nik', 
        no_kk='$no_kk', 
        nama_pengguna='$nama_pengguna',
        jenis_kelamin='$jenis_kelamin', 
        tempat_lahir='$tempat_lahir', 
        tgl_lahir='$tgl_lahir', 
        alamat='$alamat', 
        agama='$agama',
        pekerjaan='$pekerjaan', 
        rt='$rt', 
        rw='$rw', 
        status_penduduk='$status_penduduk',
        status_perkawinan='$status_perkawinan',
        no_wa='$no_wa',
        email='$email'
        WHERE id_penduduk='$id'";
    $query_update = mysqli_query($koneksi, $sql_update);

    // Update tb_pengguna as well
    $old_nik = $data_cek['nik'];
    $sql_pengguna = "UPDATE tb_pengguna SET
        nik='$nik',
        no_kk='$no_kk',
        nama_pengguna='$nama_pengguna',
        username='$nik',
        jenis_kelamin='$jenis_kelamin',
        tempat_lahir='$tempat_lahir',
        tgl_lahir='$tgl_lahir',
        alamat='$alamat',
        agama='$agama',
        pekerjaan='$pekerjaan',
        rt='$rt',
        rw='$rw',
        status_perkawinan='$status_perkawinan',
        no_wa='$no_wa',
        email='$email'
        WHERE nik='$old_nik'";
    $query_pengguna = mysqli_query($koneksi, $sql_pengguna);

    if ($query_update && $query_pengguna) {
        echo "<script>
            Swal.fire({title: 'Update Data Berhasil', icon: 'success', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_penduduk'; }})
        </script>";
    } else {
        echo "<script>
            Swal.fire({title: 'Update Data Gagal', icon: 'error', confirmButtonText: 'OK'})
        </script>";
    }
}
?>

<style>
    .add-page-header {
        margin-bottom: 25px;
        color: #f7f7f7;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 0;
        overflow: hidden;
    }

    .form-card-header {
        background: #fdfdfd;
        border-bottom: 1px solid #eee;
        padding: 15px 25px;
        font-size: 18px;
        font-weight: 500;
        color: #444;
    }

    .form-card-body {
        padding: 25px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
    }

    .form-control-custom {
        width: 100%;
        height: 42px;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 0 15px;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    textarea.form-control-custom {
        height: auto;
        padding: 12px 15px;
    }

    .form-control-custom:focus {
        border-color: #28a745;
        outline: none;
    }

    .btn-update {
        background: #28a745;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        margin-right: 10px;
    }

    .btn-batal {
        background: #f39c12;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
    }
</style>

<div class="add-page-header">
    <i class="fa fa-edit"></i> Edit Data Penduduk
</div>

<div class="form-card">
    <div class="form-card-header">Form Edit Biodata Warga</div>
    <form method="POST">
        <div class="form-card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" name="nik" class="form-control-custom" value="<?= $data_cek['nik'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>No. KK (Kartu Keluarga)</label>
                        <input type="text" name="no_kk" class="form-control-custom" value="<?= $data_cek['no_kk'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap (Nama Pengguna)</label>
                        <input type="text" name="nama_pengguna" class="form-control-custom" value="<?= $data_cek['nama_pengguna'] ?? $data_cek['nama'] ?? '' ?>" required>
                    </div>



                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control-custom" required>
                            <option value="Laki-laki" <?= $data_cek['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $data_cek['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control-custom" value="<?= $data_cek['tempat_lahir'] ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control-custom" value="<?= $data_cek['tgl_lahir'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control-custom" rows="3" required><?= $data_cek['alamat'] ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Agama</label>
                        <select name="agama" class="form-control-custom" required>
                            <option value="Islam" <?= $data_cek['agama'] == 'Islam' ? 'selected' : '' ?>>Islam</option>
                            <option value="Kristen" <?= $data_cek['agama'] == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                            <option value="Katolik" <?= $data_cek['agama'] == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                            <option value="Hindu" <?= $data_cek['agama'] == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                            <option value="Budha" <?= $data_cek['agama'] == 'Budha' ? 'selected' : '' ?>>Budha</option>
                            <option value="Konghucu" <?= $data_cek['agama'] == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                        </select>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control-custom" value="<?= $data_cek['pekerjaan'] ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>RT</label>
                                <input type="text" name="rt" class="form-control-custom" value="<?= $data_cek['rt'] ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>RW</label>
                                <input type="text" name="rw" class="form-control-custom" value="<?= $data_cek['rw'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Kependudukan</label>
                        <select name="status_penduduk" class="form-control-custom" required>
                            <option value="Aktif" <?= $data_cek['status_penduduk'] == 'Aktif' ? 'selected' : '' ?>>Aktif (Tetap)</option>
                            <option value="Pindah" <?= $data_cek['status_penduduk'] == 'Pindah' ? 'selected' : '' ?>>Pindah</option>
                            <option value="Meninggal" <?= $data_cek['status_penduduk'] == 'Meninggal' ? 'selected' : '' ?>>Meninggal</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status Perkawinan</label>
                        <select name="status_perkawinan" class="form-control-custom" required>
                            <option value="Belum Kawin" <?= $data_cek['status_perkawinan'] == 'Belum Kawin' ? 'selected' : '' ?>>Belum Kawin</option>
                            <option value="Kawin" <?= $data_cek['status_perkawinan'] == 'Kawin' ? 'selected' : '' ?>>Kawin</option>
                            <option value="Cerai Hidup" <?= $data_cek['status_perkawinan'] == 'Cerai Hidup' ? 'selected' : '' ?>>Cerai Hidup</option>
                            <option value="Cerai Mati" <?= $data_cek['status_perkawinan'] == 'Cerai Mati' ? 'selected' : '' ?>>Cerai Mati</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>No WA</label>
                        <input type="text" name="no_wa" class="form-control-custom" value="<?= $data_cek['no_wa'] ?? '' ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control-custom" value="<?= $data_cek['email'] ?? '' ?>" required>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-card-body" style="background: #fdfdfd; border-top: 1px solid #eee;">
            <button type="submit" name="btnUpdate" class="btn-update">Update Data Penduduk</button>
            <a href="?page=MyApp/data_penduduk" class="btn-batal">Batal / Kembali</a>
        </div>
    </form>
</div>
