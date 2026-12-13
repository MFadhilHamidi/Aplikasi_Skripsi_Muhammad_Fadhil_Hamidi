<?php
include "inc/koneksi.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Login | Kelurahan</title>
	<link rel="icon" href="dist/img/logo kelurahan.png">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<style>
		body {
			margin: 0;
			padding: 0;
			font-family: 'Segoe UI', Tahoma, sans-serif;
			background-color: #f5f6fa;
			height: 100vh;
		}

		.container-login {
			display: flex;
			min-height: 100vh;
			flex-wrap: wrap;
		}

		.left-panel {
			background: linear-gradient(160deg, #aab000ff, #17b503ff);
			color: white;
			flex: 1;
			min-width: 300px;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			padding: 30px;
			text-align: center;
		}

		.left-title {
			font-size: 36px;
			font-weight: 700;
			margin-bottom: 25px;
		}

		.left-logo {
			width: 180px;
			max-width: 70%;
			margin-bottom: 25px;
			filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
		}

		.left-subtitle {
			font-size: 18px;
			max-width: 420px;
			line-height: 1.4;
			margin-top: 10px;
		}

		/* Responsive refinement */
		@media (max-width: 768px) {
			.left-title {
				font-size: 28px;
			}

			.left-logo {
				width: 150px;
				margin-bottom: 20px;
			}

			.left-subtitle {
				font-size: 16px;
				max-width: 90%;
			}
		}

		.right-panel {
			background: url('dist/img/bg pkl 1.jpeg') no-repeat center center;
			background-size: cover;
			flex: 1;
			min-width: 300px;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 40px;
		}

		.login-card {
			width: 100%;
			max-width: 400px;
			background: white;
			border-radius: 12px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
			padding: 30px;
		}

		.login-card img {
			display: block;
			margin: 0 auto;
			max-width: 100%;
		}

		.form-control {
			border-radius: 8px;
			height: 45px;
		}

		.btn-login {
			background: #0fa70fff;
			color: white;
			border-radius: 8px;
			height: 45px;
			font-weight: bold;
		}

		.btn-login:hover {
			background: #fff700ff;
			color: black;
		}

		.extra-links {
			text-align: center;
			margin-top: 10px;
		}

		/* ✅ FULL RESPONSIVE FIXES */
		@media (max-width: 992px) {
			.left-panel h1 {
				font-size: 30px;
			}

			.left-panel p {
				font-size: 16px;
			}

			.login-card {
				max-width: 360px;
			}
		}

		@media (max-width: 768px) {
			.container-login {
				flex-direction: column;
			}

			.left-panel,
			.right-panel {
				padding: 30px;
				text-align: center;
			}

			.left-panel h1 {
				font-size: 28px;
			}

			.left-panel img {
				transform: scale(1.3);
				margin-left: 0 !important;
			}
		}

		@media (max-width: 480px) {
			.left-panel h1 {
				font-size: 24px;
			}

			.left-panel p {
				font-size: 14px;
			}

			.login-card {
				padding: 20px;
			}

			.btn-login {
				height: 40px;
			}
		}
	</style>

</head>

<body>
	<div class="container-login">

		<div class="left-panel">
			<h1 class="left-title">Kelurahan Alalak Selatan</h1>

			<img src="dist/img/logo kelurahan.png" class="left-logo">

			<p class="left-subtitle">
				Menciptakan Suasana Lingkungan yang Bersih, Sehat, dan Indah.
			</p>
		</div>

		<!-- Right Side -->
		<div class="right-panel">
			<div class="login-card">
				<img src="dist/img/POSDASRB.png" style="width:100px; transform:scale(2.2) translateY(8px); transform-origin:center;">
				<h3 class="text-center" style="font-weight:bold; margin-top:10px;">Selamat Datang</h3>
				<p class="text-center">Login untuk mengakses website</p>

				<form action="" method="post">
					<div class="form-group">
						<input type="text" class="form-control" name="user_identity" placeholder="Username" required>
					</div>
					<div class="form-group">
						<input type="password" class="form-control" name="password" placeholder="Password" required>
					</div>
					<div class="form-group form-check">
						<label><input type="checkbox" class="form-check-input"> Ingatkan Aku</label>
						<a href="#" style="float:right;">Lupa Password?</a>
					</div>
					<button type="submit" class="btn btn-login btn-block" name="btnLogin">
						<i class="fa fa-sign-in"></i> Login
					</button>
				</form>

			</div>
		</div>
	</div>

	<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
</body>

</html>

<?php
if (isset($_POST['btnLogin'])) {
	$user_identity = mysqli_real_escape_string($koneksi, $_POST['user_identity']);
	$password = mysqli_real_escape_string($koneksi, base64_encode($_POST['password']));

	// Cek login via NIK atau Email atau Username
	$sql_login  = "SELECT * FROM tb_pengguna WHERE (BINARY nik='$user_identity' OR BINARY email='$user_identity' OR BINARY username='$user_identity') AND password='$password'";
	$query_login = mysqli_query($koneksi, $sql_login);

	if ($query_login && mysqli_num_rows($query_login) === 1) {
		$data_login = mysqli_fetch_array($query_login, MYSQLI_BOTH);

		// simpan session
		$_SESSION["ses_id"]       = $data_login["id_pengguna"];
		$_SESSION["ses_nama"]     = $data_login["nama_pengguna"];
		$_SESSION["ses_username"] = $data_login["username"]; // for compatibility
		$_SESSION["ses_level"]    = $data_login["level"];

		echo "<script>
			Swal.fire({
				title: 'Login Berhasil',
				text: 'Selamat datang, Pemohon " . $data_login['nama_pengguna'] . "',
				icon: 'success',
				confirmButtonText: 'OK'
			}).then((result) => {
				if(result.value){
					window.location='index.php';
				}
			});
		</script>";
		exit();
	} else {
		echo "<script>
			Swal.fire({
				title: 'Login Gagal',
				text: 'Username atau Password salah!',
				icon: 'error',
				confirmButtonText: 'OK'
			});
		</script>";
	}
}
?>