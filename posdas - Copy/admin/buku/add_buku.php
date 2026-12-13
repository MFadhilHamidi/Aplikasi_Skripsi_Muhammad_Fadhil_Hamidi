<?php
// Mulai session
if (session_status() == PHP_SESSION_NONE) {
	session_start();
}

// Koneksi database
include "inc/koneksi.php";

// Cek login
if (!isset($_SESSION["ses_id"])) {
	header("Location: ../../login.php");
	exit();
}

$user_id = $_SESSION["ses_id"];
?>

<section class="content-header">
	<ol class="breadcrumb">
		<li>
			<a href="index.php">
				<i class="fa fa-home"></i>
				<b>E-Perpustakaan</b>
			</a>
		</li>
	</ol>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Tambah Dokumen</h3>
				</div>

				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">
						<div class="form-group">
							<label>Judul Dokumen</label>
							<input type="text" name="judul_dokumen" class="form-control" placeholder="Judul Dokumen" required>
						</div>

						<div class="form-group">
							<label>Upload File</label>
							<input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png" required>
							<small class="text-muted">Format yang diperbolehkan: PDF, DOC, XLS, JPG, PNG</small>
						</div>
					</div>

					<div class="box-footer">
						<button type="submit" name="Simpan" class="btn btn-info">
							<i class="fa fa-upload"></i> Simpan
						</button>
						<a href="?page=MyApp/data_dokumen" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php
if (isset($_POST['Simpan'])) {
	$judul_dokumen = mysqli_real_escape_string($koneksi, $_POST['judul_dokumen']);
	$tgl_upload    = date("Y-m-d");

	// Upload file
	$file_name = $_FILES['file_dokumen']['name'];
	$file_tmp  = $_FILES['file_dokumen']['tmp_name'];

	$target_dir = __DIR__ . "/../../uploads/";
	if (!is_dir($target_dir)) {
		mkdir($target_dir, 0777, true);
	}

	$file_ext  = pathinfo($file_name, PATHINFO_EXTENSION);
	$new_name  = uniqid("dok_", true) . "." . $file_ext;
	$target_file = $target_dir . $new_name;

	if (move_uploaded_file($file_tmp, $target_file)) {
		// id_pengunjung opsional → isi null
		$sql_simpan = "INSERT INTO tb_dokumen (user_id, id_pengunjung, judul_dokumen, tgl_upload, file_dokumen) VALUES (
            '$user_id',
            NULL,
            '$judul_dokumen',
            '$tgl_upload',
            '$new_name'
        )";

		$query_simpan = mysqli_query($koneksi, $sql_simpan);

		if ($query_simpan) {
			echo "<script>
            Swal.fire({
                title: 'Upload Dokumen Berhasil',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=MyApp/data_dokumen';
                }
            });
            </script>";
		} else {
			echo "<script>
            Swal.fire({
                title: 'Tambah Data Gagal',
                text: 'Cek kembali input!',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            </script>";
		}
	} else {
		echo "<script>
        Swal.fire({
            title: 'Upload File Gagal',
            text: 'Periksa folder uploads/!',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        </script>";
	}
}
?>