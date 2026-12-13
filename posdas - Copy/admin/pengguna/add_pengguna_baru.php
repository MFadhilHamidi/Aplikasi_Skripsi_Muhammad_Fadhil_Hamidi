<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['btnSimpan'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $level = mysqli_real_escape_string($koneksi, $_POST['level']);

    $q_nama = mysqli_query($koneksi, "SELECT nama_pengguna FROM tb_penduduk WHERE nik='$nik'");
    $d_nama = mysqli_fetch_assoc($q_nama);
    $nama_pengguna = $d_nama ? mysqli_real_escape_string($koneksi, $d_nama['nama_pengguna']) : '';

    $no_kk = '';
    $jenis_kelamin = '';
    $tempat_lahir = '';
    $tgl_lahir = '';
    $alamat = '';
    $agama = '';
    $pekerjaan = '';
    $rt = '';
    $rw = '';
    $status_perkawinan = '';
    $no_wa = '';
    $email = '';

    $enc_password = base64_encode($password);

    $cek_user = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>
            Swal.fire({title: 'Username Sudah Terdaftar', icon: 'warning', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/add_pengguna_baru'; }})
        </script>";
    } else {
        $sql_simpan = "INSERT INTO tb_pengguna (nik, no_kk, nama_pengguna, jenis_kelamin, tempat_lahir, tgl_lahir, alamat, agama, pekerjaan, rt, rw, status_perkawinan, no_wa, email, username, password, level) 
                       VALUES ('$nik', '$no_kk', '$nama_pengguna', '$jenis_kelamin', '$tempat_lahir', '$tgl_lahir', '$alamat', '$agama', '$pekerjaan', '$rt', '$rw', '$status_perkawinan', '$no_wa', '$email', '$username', '$enc_password', '$level')";
        $query_simpan = mysqli_query($koneksi, $sql_simpan);

        if ($query_simpan) {
            echo "<script>
                Swal.fire({title: 'Tambah Data Berhasil', icon: 'success', confirmButtonText: 'OK'})
                .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengguna'; }})
            </script>";
        } else {
            echo "<script>
                Swal.fire({title: 'Tambah Data Gagal', icon: 'error', confirmButtonText: 'OK'})
            </script>";
        }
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
    <i class="fa fa-user-plus"></i> Tambah Data Pengguna
</div>

<div class="form-card">
    <div class="form-card-header">Form Tambah Data Pengguna</div>
    <form method="POST">
        <div class="form-card-body">
            <div class="row">
                <!-- Main Column -->
                <div class="col-md-12">
                    <h5 style="font-weight:bold; color:#d9534f; margin-bottom:15px;"><i class="fa fa-exclamation-circle"></i> Data Akun</h5>
                    <div class="form-group">
                        <label>NIK (Nomor Induk Kependudukan) (Wajib)</label>
                        <select name="nik" class="form-control-custom" required>
                            <option value="">-- Pilih Penduduk (Nama - NIK) --</option>
                            <?php
                            $sql_penduduk = mysqli_query($koneksi, "SELECT nik, nama_pengguna FROM tb_penduduk ORDER BY nama_pengguna ASC");
                            while ($data_pdd = mysqli_fetch_assoc($sql_penduduk)) {
                                echo '<option value="' . $data_pdd['nik'] . '">' . htmlspecialchars($data_pdd['nama_pengguna']) . ' - ' . htmlspecialchars($data_pdd['nik']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Username (Wajib)</label>
                        <input type="text" name="username" class="form-control-custom" placeholder="Username" required>
                    </div>

                    <div class="form-group">
                        <label>Password (Wajib)</label>
                        <input type="password" name="password" class="form-control-custom" placeholder="Password" required>
                    </div>

                    <div class="form-group">
                        <label>Role (Wajib)</label>
                        <select name="level" id="level" class="form-control-custom" required>
                            <option value="">-- Pilih Level --</option>
                            <option value="Pemohon">Pemohon</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>
        <div class="form-card-body" style="background: #fdfdfd; border-top: 1px solid #eee;">
            <button type="submit" name="btnSimpan" class="btn-simpan">Simpan Data Pengguna</button>
            <a href="?page=MyApp/data_pengguna" class="btn-batal">Batal / Kembali</a>
        </div>
    </form>
</div>
