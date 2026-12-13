<?php
// Koneksi ke database
include "inc/koneksi.php";

// Generate kode 9 digit (A001, A002, dst.)
$carikode = mysqli_query($koneksi, "SELECT id_anggota FROM tb_anggota ORDER BY id_anggota DESC LIMIT 1");
$datakode = mysqli_fetch_array($carikode);

if ($datakode) {
	$kode = $datakode['id_anggota'];
	$urut = (int) substr($kode, 1, 3); // ambil 3 digit angka setelah huruf A
	$tambah = $urut + 1;
} else {
	$tambah = 1; // jika belum ada data
}

// Format menjadi A001, A002, ..., A999
$format = "A" . str_pad($tambah, 3, '0', STR_PAD_LEFT);
?>

<section class="content-header">
	<h1>Master Data <small>Data mahasiswa</small></h1>
	<ol class="breadcrumb">
		<li>
			<a href="index.php"><i class="fa fa-home"></i><b>E-Perpustakaan</b></a>
		</li>
	</ol>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<!-- general form elements -->
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Tambah Mahasiswa</h3>
				</div>

				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">
						<div class="form-group">
							<label>ID Mahasiswa</label>
							<input type="text" name="id_anggota" id="id_anggota" class="form-control" value="<?php echo $format; ?>" readonly />
						</div>

						<div class="form-group">
							<label>Nama Mahasiswa</label>
							<input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Anggota" required>
						</div>

						<div class="form-group">
							<label>Jenis Kelamin</label>
							<select name="jekel" id="jekel" class="form-control" required>
								<option value="">-- Pilih --</option>
								<option>Laki-laki</option>
								<option>Perempuan</option>
							</select>
						</div>

						<div class="form-group">
							<label>Kelas</label>
							<input type="text" name="kelas" id="kelas" class="form-control" placeholder="Kelas" required>
						</div>

						<div class="form-group">
							<label>No HP</label>
							<input type="number" name="no_hp" id="no_hp" class="form-control" placeholder="No HP" required>
						</div>
					</div>

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=MyApp/data_agt" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php
if (isset($_POST['Simpan'])) {
	$sql_simpan = "INSERT INTO tb_anggota (id_anggota, nama, jekel, kelas, no_hp) VALUES (
		'" . $_POST['id_anggota'] . "',
		'" . $_POST['nama'] . "',
		'" . $_POST['jekel'] . "',
		'" . $_POST['kelas'] . "',
		'" . $_POST['no_hp'] . "')";
	$query_simpan = mysqli_query($koneksi, $sql_simpan);
	mysqli_close($koneksi);

	if ($query_simpan) {
		echo "<script>
		Swal.fire({
			title: 'Tambah Data Berhasil',
			text: '',
			icon: 'success',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.value) {
				window.location = 'index.php?page=MyApp/data_agt';
			}
		});
		</script>";
	} else {
		echo "<script>
		Swal.fire({
			title: 'Tambah Data Gagal',
			text: '',
			icon: 'error',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.value) {
				window.location = 'index.php?page=MyApp/add_agt';
			}
		});
		</script>";
	}
}
?>