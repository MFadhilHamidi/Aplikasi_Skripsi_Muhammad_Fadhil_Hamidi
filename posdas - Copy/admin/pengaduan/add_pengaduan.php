<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";
?>

<section class="content-header">
	<h1 style="color: black;"><i class="fa fa-pencil-square-o"></i> Kirim Pengaduan</h1>
</section>

<section class="content">
	<div class="box box-primary">
		<div class="box-header with-border">
			<h3 class="box-title">Sampaikan Keluhan atau Aspirasi Anda</h3>
		</div>
		<form action="" method="post" enctype="multipart/form-data">
			<div class="box-body">
                <div class="form-group">
					<label>Subjek / Judul Pengaduan :</label>
					<input type="text" name="judul" class="form-control" placeholder="Contoh: Lampu Jalan Padam" required>
				</div>
				<div class="form-group">
					<label>Deskripsi Laporan :</label>
					<textarea name="isi" class="form-control" rows="5" placeholder="Jelaskan detail pengaduan Anda di sini..." required></textarea>
				</div>
				<div class="form-group">
					<label>Foto Bukti (Opsional):</label>
					<input type="file" name="foto" class="form-control">
					<p class="help-block">Format: JPG, PNG, JPEG. Ukuran maks 2MB.</p>
				</div>
			</div>
			<div class="box-footer">
				<button type="submit" name="btnKirim" class="btn btn-primary">Kirim Laporan</button>
				<a href="?page=MyApp/data_pengaduan" class="btn btn-default">Batal</a>
			</div>
		</form>
	</div>
</section>

<?php
if (isset($_POST['btnKirim'])) {
	$judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
	$isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
	$id_user = $_SESSION['ses_id'];
	$tanggal = date('Y-m-d H:i:s');

	// Upload foto
	$foto_name = "";
	if ($_FILES['foto']['name']) {
		$target_dir = "uploads/pengaduan/";
		if (!is_dir($target_dir)) {
			mkdir($target_dir, 0777, true);
		}
		$foto_name = time() . "_" . basename($_FILES["foto"]["name"]);
		$target_file = $target_dir . $foto_name;
		move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
	}

	$sql_simpan = "INSERT INTO tb_pengaduan (id_pengguna, judul, isi, foto, tanggal, status) 
                   VALUES ('$id_user', '$judul', '$isi', '$foto_name', '$tanggal', 'pending')";
	$query_simpan = mysqli_query($koneksi, $sql_simpan);

	if ($query_simpan) {
		echo "<script>
            Swal.fire({title: 'Berhasil Dikirim', text: 'Terima kasih, laporan Anda segera kami proses.', icon: 'success', confirmButtonText: 'OK'
            }).then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengaduan'; } })
        </script>";
	} else {
		echo "<script>Swal.fire('Gagal Mengirim', '" . mysqli_error($koneksi) . "', 'error');</script>";
	}
}
?>
