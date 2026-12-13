<?php
// Mulai session hanya jika belum aktif
if (session_status() == PHP_SESSION_NONE) {
	session_start();
}

// Koneksi ke database
include "inc/koneksi.php";

// Cek login
if (!isset($_SESSION["ses_id"])) {
	header("Location: ../../login.php");
	exit();
}

$data_id = $_SESSION["ses_id"];
?>

<section class="content-header">
	<h1 style="text-align:center;">
		Data Dokumen
	</h1>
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
	<div class="box box-primary">
		<div class="box-header with-border">
			<a href="?page=MyApp/add_dokumen" title="Tambah Data" class="btn btn-primary">
				<i class="glyphicon glyphicon-plus"></i> Tambah Data
			</a>
		</div>

		<div class="box-body">
			<div class="table-responsive">
				<table id="example1" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>ID Dokumen</th>
							<th>Judul Dokumen</th>
							<th>File Dokumen</th>
							<th>Tanggal Upload</th>
							<th>Kelola</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						// Tampilkan hanya dokumen milik user login
						$sql = $koneksi->query("SELECT * FROM tb_dokumen WHERE user_id='$data_id' ORDER BY id_dokumen DESC");
						while ($data = $sql->fetch_assoc()) {
						?>
							<tr>
								<td><?= $no++; ?></td>
								<td><?= $data['id_dokumen']; ?></td>
								<td><?= htmlspecialchars($data['judul_dokumen']); ?></td>
								<td>
									<?php if (!empty($data['file_dokumen'])) { ?>
										<a href="uploads/<?= urlencode($data['file_dokumen']); ?>" target="_blank" class="btn btn-info btn-sm">
											<i class="fa fa-download"></i> Lihat
										</a>
									<?php } else { ?>
										<span class="label label-warning">Belum ada file</span>
									<?php } ?>
								</td>
								<td><?= $data['tgl_upload']; ?></td>
								<td>
									<a href="?page=MyApp/edit_dokumen&kode=<?= $data['id_dokumen']; ?>" class="btn btn-success btn-sm" title="Edit">
										<i class="glyphicon glyphicon-edit"></i>
									</a>
									<a href="?page=MyApp/del_dokumen&kode=<?= $data['id_dokumen']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm" title="Hapus">
										<i class="glyphicon glyphicon-trash"></i>
									</a>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>