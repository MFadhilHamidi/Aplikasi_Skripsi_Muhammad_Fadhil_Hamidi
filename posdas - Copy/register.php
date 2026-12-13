<?php
// ============================
// KONEKSI KE DATABASE
// ============================
include "inc/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Registrasi | Alalak Selatan</title>
    <link rel="icon" href="dist/img/logo kelurahan.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">

    <style>
        body {
            background: url("dist/img/bg pkl 2.jpeg") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Arial', sans-serif;
            padding: 10px;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 12px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.25);
            padding: 30px 20px;
            margin: 20px auto;
            max-width: 900px;
            width: 100%;
        }

        .btn-daftar {
            background-color: #28a745;
            color: #fff;
            font-weight: bold;
            width: 100%;
        }

        .btn-daftar:hover {
            background-color: #218838;
        }

        h3 {
            text-align: center;
            font-weight: bold;
            font-size: 1.5rem;
        }

        label {
            font-weight: bold;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }

        /* ✅ RESPONSIVE FIXES */
        @media (max-width: 768px) {
            .register-container {
                padding: 20px 15px;
                margin-top: 15px;
            }

            h3 {
                font-size: 1.3rem;
            }

            .row {
                margin: 0;
            }

            .form-group label {
                font-size: 0.9rem;
            }

            .btn-daftar {
                width: 100%;
                font-size: 1rem;
            }

            img {
                width: 70px !important;
                height: auto !important;
            }
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 15px 10px;
            }

            h3 {
                font-size: 1.1rem;
            }

            textarea {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="text-center mb-3">
            <img src="dist/img/logo kelurahan.png" alt="Logo Kelurahan" width="90" height="100" style="margin-bottom:10px;">
        </div>
        <h3>Form Registrasi Alalak Selatan</h3>
        <hr>
        <form method="post">
            <div class="row">
                <!-- LEFT SIDE -->
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>NIK :</label>
                        <input type="text" name="nik" class="form-control" placeholder="6371XXXXXXXXXXXX" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap :</label>
                        <input type="text" name="nama_pengguna" class="form-control" placeholder="Masukkan nama lengkap anda" required>
                    </div>
                    <div class="form-group">
                        <label>Tempat Lahir :</label>
                        <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota Kelahiran" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp :</label>
                        <input type="text" name="no_wa" class="form-control" placeholder="08XXXXXXXXXX" required>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Nomor Kartu Keluarga :</label>
                        <input type="text" name="no_kk" class="form-control" placeholder="6371XXXXXXXXXXXX" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin :</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir :</label>
                        <input type="date" name="tgl_lahir" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Level :</label>
                        <div class="input-group">
                            <select class="form-control" name="level" id="levelSelect" required>
                                <option value="Pemohon" selected>Pemohon</option>
                            </select>
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" id="unlockBtn"><i class="fa fa-lock"></i></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EMAIL & PASSWORD -->
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Email :</label>
                        <input type="email" name="email" class="form-control" placeholder="Email aktif" required>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <label>Password :</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter" minlength="8" required>
                        <i class="fa fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>
            </div>

            <!-- ALAMAT -->
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Alamat :</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat domisili lengkap ..." required></textarea>
                    </div>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="row">
                <div class="col-xs-12 col-sm-6 text-center text-sm-left mb-2">
                    <a href="login.php">Sudah punya akun? Login</a>
                </div>
                <div class="col-xs-12 col-sm-6 text-center text-sm-right">
                    <button type="submit" class="btn btn-success btn-daftar" name="btnRegister">Daftar</button>
                </div>
            </div>
        </form>
    </div>

    <script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <script>
        // Show/hide password
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");
        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.classList.toggle("fa-eye-slash");
        });

        // Unlock roles level
        const unlockBtn = document.getElementById("unlockBtn");
        const levelSelect = document.getElementById("levelSelect");
        const secret = "kelurahan123";

        if (unlockBtn) {
            unlockBtn.addEventListener("click", function() {
                Swal.fire({
                    title: 'Masukkan Password Akses',
                    input: 'password',
                    inputAttributes: {
                        autocapitalize: 'off'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Buka',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.value === secret) {
                        levelSelect.innerHTML = `
                            <option value="Pemohon">Pemohon</option>
                            <option value="Administrator">Administrator</option>
                            <option value="Petugas">Petugas</option>
                            <option value="Lurah">Lurah</option>
                        `;
                        Swal.fire('Berhasil!', 'Opsi level sudah terbuka.', 'success');
                    } else if (result.value) {
                        Swal.fire('Gagal!', 'Password salah.', 'error');
                    }
                });
            });
        }
    </script>
</body>

</html>

<?php
// ============================
// SIMPAN DATA KE DATABASE
// ============================
if (isset($_POST['btnRegister'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $no_kk = mysqli_real_escape_string($koneksi, $_POST['no_kk']);
    $nama_pengguna = mysqli_real_escape_string($koneksi, $_POST['nama_pengguna']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tgl_lahir = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_wa = mysqli_real_escape_string($koneksi, $_POST['no_wa']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, base64_encode($_POST['password']));
    $level = mysqli_real_escape_string($koneksi, $_POST['level']);

    if (!in_array($level, ["Pemohon", "Administrator", "Petugas", "Lurah"])) {
        $level = "Pemohon";
    }

    $cek_user = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE nik='$nik' OR email='$email'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>Swal.fire('Data sudah terdaftar!', 'NIK atau Email sudah digunakan.', 'warning');</script>";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO tb_pengguna 
            (nik, no_kk, nama_pengguna, username, jenis_kelamin, tempat_lahir, tgl_lahir, alamat, no_wa, email, password, level)
            VALUES 
            ('$nik', '$no_kk', '$nama_pengguna', '$email', '$jenis_kelamin', '$tempat_lahir', '$tgl_lahir', '$alamat', '$no_wa', '$email', '$password', '$level')");
        if ($query) {
            echo "<script>Swal.fire('Registrasi Berhasil!', 'Silahkan login ke sistem.', 'success').then(() => window.location='login.php');</script>";
        } else {
            echo "<script>Swal.fire('Registrasi Gagal!', '" . mysqli_error($koneksi) . "', 'error');</script>";
        }
    }
}
?>