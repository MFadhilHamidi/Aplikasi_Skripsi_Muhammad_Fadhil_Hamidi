<?php
if (isset($_GET['kode'])) {
	$sql_cek = "SELECT * FROM tb_pengguna WHERE id_pengguna='" . $_GET['kode'] . "'";
	$query_cek = mysqli_query($koneksi, $sql_cek);
	$data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<section class="content-header">
	<h1 style="color: black;">
		Pengguna Sistem
	</h1>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title">Ubah Pengguna</h3>
				</div>
				<form action="" method="post">
					<div class="box-body">
						<input type='hidden' name="id_pengguna" value="<?php echo $data_cek['id_pengguna']; ?>">

						<div class="form-group">
							<label>Data Penduduk (Nama - NIK)</label>
							<input type="text" class="form-control" value="<?php echo $data_cek['nama_pengguna']; ?> - <?php echo $data_cek['nik']; ?>" readonly>
						</div>

						<div class="form-group">
							<label>Username</label>
							<input type="text" name="username" class="form-control" value="<?php echo $data_cek['username']; ?>" required>
						</div>

						<div class="form-group">
							<label>Role</label>
							<select name="level" id="level" class="form-control">
								<option value="Administrator" <?php if ($data_cek['level'] == 'Administrator') echo 'selected'; ?>>Administrator</option>
								<option value="Petugas" <?php if ($data_cek['level'] == 'Petugas') echo 'selected'; ?>>Petugas</option>
								<option value="Lurah" <?php if ($data_cek['level'] == 'Lurah') echo 'selected'; ?>>Lurah</option>
								<option value="Pemohon" <?php if ($data_cek['level'] == 'Pemohon') echo 'selected'; ?>>Pemohon</option>
							</select>
						</div>

						<div class="form-group">
							<label>Password (Kosongkan jika tidak diubah)</label>
							<input type="password" name="password" class="form-control">
						</div>

					</div>

					<div class="box-footer">
						<input type="submit" name="Ubah" value="Simpan Perubahan" class="btn btn-success">
						<a href="?page=MyApp/data_pengguna" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php
if (isset($_POST['Ubah'])) {
	$id = $_POST['id_pengguna'];
	$username = mysqli_real_escape_string($koneksi, $_POST['username']);
	$level = mysqli_real_escape_string($koneksi, $_POST['level']);
	$pass = $_POST['password'];

	if (!empty($pass)) {
		$password = base64_encode($pass);
		$sql_ubah = "UPDATE tb_pengguna SET username='$username', level='$level', password='$password' WHERE id_pengguna='$id'";
	} else {
		$sql_ubah = "UPDATE tb_pengguna SET username='$username', level='$level' WHERE id_pengguna='$id'";
	}

	$query_ubah = mysqli_query($koneksi, $sql_ubah);

	if ($query_ubah) {
		echo "<script>
			Swal.fire({title: 'Ubah Data Berhasil', icon: 'success', confirmButtonText: 'OK'})
			.then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengguna'; }})
		</script>";
	} else {
		echo "<script>
			Swal.fire({title: 'Ubah Data Gagal', icon: 'error', confirmButtonText: 'OK'})
		</script>";
	}
}
?>