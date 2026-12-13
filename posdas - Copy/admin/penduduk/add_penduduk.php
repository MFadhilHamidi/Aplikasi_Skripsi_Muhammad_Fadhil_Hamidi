<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (isset($_POST['btnSimpan'])) {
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
    $status_perkawinan = mysqli_real_escape_string($koneksi, $_POST['status_perkawinan']);
    $no_wa = mysqli_real_escape_string($koneksi, $_POST['no_wa']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    
    // Default password for new user is their NIK
    $password = mysqli_real_escape_string($koneksi, base64_encode($nik));
    $level = 'Pemohon';

    $sql_simpan = "INSERT INTO tb_penduduk (nik, no_kk, nama_pengguna, jenis_kelamin, tempat_lahir, tgl_lahir, alamat, agama, pekerjaan, rt, rw, status_perkawinan, no_wa, email) 
                   VALUES ('$nik', '$no_kk', '$nama_pengguna', '$jenis_kelamin', '$tempat_lahir', '$tgl_lahir', '$alamat', '$agama', '$pekerjaan', '$rt', '$rw', '$status_perkawinan', '$no_wa', '$email')";
    $query_simpan = mysqli_query($koneksi, $sql_simpan);
    
    // Insert into tb_pengguna as well
    $sql_pengguna = "INSERT INTO tb_pengguna (nik, no_kk, nama_pengguna, username, jenis_kelamin, tempat_lahir, tgl_lahir, alamat, agama, pekerjaan, rt, rw, status_perkawinan, no_wa, email, password, level) 
                     VALUES ('$nik', '$no_kk', '$nama_pengguna', '$nik', '$jenis_kelamin', '$tempat_lahir', '$tgl_lahir', '$alamat', '$agama', '$pekerjaan', '$rt', '$rw', '$status_perkawinan', '$no_wa', '$email', '$password', '$level')";
    $query_pengguna = mysqli_query($koneksi, $sql_pengguna);

    if ($query_simpan && $query_pengguna) {
        echo "<script>
            Swal.fire({title: 'Tambah Data Berhasil', text: 'Data penduduk dan akun pengguna (Password default: NIK) berhasil dibuat', icon: 'success', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_penduduk'; }})
        </script>";
    } else {
        echo "<script>
            Swal.fire({title: 'Tambah Data Gagal', icon: 'error', confirmButtonText: 'OK'})
        </script>";
    }
}
?>

<style>
    .add-page-header {
        margin-bottom: 25px;
        color: #f7f7f7; /* Very light as seen in image title */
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

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 15px;
    }

    .form-col {
        flex: 1;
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
        border-color: #3c8dbc;
        outline: none;
    }

    .btn-simpan {
        background: #3c8dbc;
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
    <i class="fa fa-user-plus"></i> Tambah Data Penduduk
</div>

<div class="form-card">
    <div class="form-card-header">Form Biodata Warga</div>
    <form method="POST">
        <div class="form-card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" name="nik" class="form-control-custom" placeholder="16 digit NIK" required>
                    </div>

                    <div class="form-group">
                        <label>No. KK (Kartu Keluarga)</label>
                        <input type="text" name="no_kk" class="form-control-custom" placeholder="16 digit No KK" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap (Nama Pengguna)</label>
                        <input type="text" name="nama_pengguna" class="form-control-custom" placeholder="Nama sesuai KTP" required>
                    </div>



                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control-custom" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control-custom" placeholder="Kota/Kab" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control-custom" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control-custom" rows="3" placeholder="Nama Jalan / Gang / No Rumah" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Agama</label>
                        <select name="agama" class="form-control-custom" required>
                            <option value="">-- Pilih --</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Budha">Budha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control-custom" placeholder="Pekerjaan saat ini" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>RT</label>
                                <input type="text" name="rt" class="form-control-custom" placeholder="00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>RW</label>
                                <input type="text" name="rw" class="form-control-custom" placeholder="00" required>
                            </div>
                        </div>
                    </div>



                    <div class="form-group">
                        <label>Status Perkawinan</label>
                        <select name="status_perkawinan" class="form-control-custom" required>
                            <option value="">-- Pilih --</option>
                            <option value="Belum Kawin">Belum Kawin</option>
                            <option value="Kawin">Kawin</option>
                            <option value="Cerai Hidup">Cerai Hidup</option>
                            <option value="Cerai Mati">Cerai Mati</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>No WA</label>
                        <input type="text" name="no_wa" class="form-control-custom" placeholder="Nomor WhatsApp" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control-custom" placeholder="Alamat Email" required>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-card-body" style="background: #fdfdfd; border-top: 1px solid #eee;">
            <button type="submit" name="btnSimpan" class="btn-simpan">Simpan Data Penduduk</button>
            <a href="?page=MyApp/data_penduduk" class="btn-batal">Batal / Kembali</a>
        </div>
    </form>
</div>
