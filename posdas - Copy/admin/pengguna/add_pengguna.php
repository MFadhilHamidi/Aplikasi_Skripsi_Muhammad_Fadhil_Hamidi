<section class="content-header">
	<h1 style="color: black;">
		Pengguna Sistem
	</h1>
	<ol class="breadcrumb">
		<li>
			<a href="index.php">
				<i class="fa fa-home"></i>
				<b>Kelurahan Alalak Selatan</b>
			</a>
		</li>
	</ol>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<!-- general form elements -->
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title"><?php echo ($_SESSION['ses_level'] == 'Petugas') ? 'Tambah Pemohon' : 'Tambah Pengguna'; ?></h3>
					<div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse">
							<i class="fa fa-minus"></i>
						</button>
						<button type="button" class="btn btn-box-tool" data-widget="remove">
							<i class="fa fa-remove"></i>
						</button>
					</div>
				</div>
				<!-- /.box-header -->
				<!-- form start -->
				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">

						<div class="form-group">
							<label>Username</label>
							<input type="text" name="username" class="form-control" placeholder="Username" required>
						</div>

						<div class="form-group">
							<label>Password</label>
							<input type="password" name="password" class="form-control" placeholder="Password" required>
						</div>

						<div class="form-group">
						<label>Role</label>
						<select name="level" id="level" class="form-control" required>
							<?php if ($_SESSION['ses_level'] == 'Petugas'): ?>
								<option value="Pemohon">Pemohon</option>
							<?php else: ?>
								<option value="">-- Pilih Level --</option>
								<option value="Administrator">Administrator</option>
								<option value="Petugas">Petugas</option>
								<option value="Lurah">Lurah</option>
								<option value="Pemohon">Pemohon</option>
							<?php endif; ?>
						</select>
					</div>

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=MyApp/data_pengguna" title="Kembali" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>

<?php
if (isset($_POST['Simpan'])) {
	// sanitasi input untuk keamanan
	$username 		= mysqli_real_escape_string($koneksi, $_POST['username']);
	$password 		= base64_encode($_POST['password']);
	$level 			= mysqli_real_escape_string($koneksi, $_POST['level']);

	// Default nama pengguna ke username karena form dihilangkan
	$nama_pengguna = $username;

	$sql_simpan = "INSERT INTO tb_pengguna (nama_pengguna, username, password, level)
				VALUES ('$nama_pengguna', '$username', '$password', '$level')";
	$query_simpan = mysqli_query($koneksi, $sql_simpan);

	if ($query_simpan) {
		echo "<script>
			Swal.fire({title: 'Tambah Data Berhasil', icon: 'success', confirmButtonText: 'OK'})
			.then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengguna'; }})
		</script>";
	} else {
		echo "<script>
			Swal.fire({title: 'Tambah Data Gagal', icon: 'error', confirmButtonText: 'OK'})
			.then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/add_pengguna'; }})
		</script>";
	}
}
?>