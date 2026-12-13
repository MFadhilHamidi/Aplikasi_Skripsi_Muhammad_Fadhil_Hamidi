<?php
include "inc/koneksi.php";
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Registrasi | Alalak Selatan</title>
    <link rel="icon" href="dist/img/logo kelurahan.png">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">

    <style>
        body.login-page {
            background: url("dist/img/bg pkl 2.jpeg") no-repeat center center fixed;
            background-size: cover;

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            width: 400px;
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.3);
        }

        .btn-daftar {
            background-color: #28a745;
            border-color: #218838;
            color: #fff;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-daftar:hover {
            background-color: #218838;
            border-color: #1e7e34;
            color: #fff;
        }

        .btn-daftar:active {
            background-color: #1e7e34 !important;
            border-color: #1c7430 !important;
        }
    </style>

</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <h3>
                <font><b>Registrasi Alalak Selatan</b></font>
            </h3>
        </div>

        <div class="login-box-body">
            <center><img src="dist/img/Logo kelurahan.png" width="120px" /></center>
            <br>
            <p class="login-box-msg">Silakan Isi Form Registrasi</p>

            <form action="" method="post">
                <div class="form-group has-feedback">
                    <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="text" class="form-control" name="username" placeholder="Email" required>
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div class="row">
                    <div class="col-xs-8">
                        <a href="login.php">Sudah punya akun? Login</a>
                    </div>
                    <div class="col-xs-4">
                        <button type="submit" class="btn btn-daftar btn-block btn-flat" name="btnRegister">
                            <b>Daftar</b>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
</body>

</html>

<?php
if (isset($_POST['btnRegister'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, base64_encode($_POST['password']));

    // default level otomatis "user"
    $level = "user";

    $cek_user = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE username='$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>
			Swal.fire({
				title: 'Username Sudah Terdaftar',
				icon: 'warning',
				confirmButtonText: 'OK'
			}).then((result) => {
				if (result.value) {
					window.location = 'register.php';
				}
			});
		</script>";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO tb_pengguna 
			(nama_pengguna, username, password, level) 
			VALUES ('$nama', '$username', '$password', '$level')");

        if ($query) {
            echo "<script>
				Swal.fire({
					title: 'Registrasi Berhasil',
					icon: 'success',
					confirmButtonText: 'OK'
				}).then((result) => {
					if (result.value) {
						window.location = 'login.php';
					}
				});
			</script>";
        } else {
            echo "<script>
				Swal.fire({
					title: 'Registrasi Gagal',
					icon: 'error',
					confirmButtonText: 'OK'
				});
			</script>";
        }
    }
}
?>