<section class="content-header">
	<h1 style="color: black;">
		<?php echo ($_SESSION['ses_level'] == 'Petugas') ? 'Data Pemohon' : 'Pengguna Sistem'; ?>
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

<!-- Main content -->
<section class="content">
	<div class="box box-primary">
		<div class="box-header">
			<?php if ($_SESSION['ses_level'] == 'Administrator' || $_SESSION['ses_level'] == 'Petugas'): ?>
				<a href="?page=MyApp/add_pengguna" class="btn btn-primary">
					<i class="glyphicon glyphicon-plus"></i> Tambah Data
				</a>
			<?php else: ?>
				<button class="btn btn-primary" disabled title="Anda tidak dapat menambah data">
					<i class="glyphicon glyphicon-plus"></i> Tambah Data
				</button>
			<?php endif; ?>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-responsive">
				<table id="example1" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>Nama Pengguna</th>
							<th>Username</th>
							<th>Password Asli</th>
							<th>Role</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						if ($_SESSION['ses_level'] == 'Petugas') {
							$sql = $koneksi->query("SELECT * FROM tb_pengguna WHERE level = 'Pemohon' ORDER BY id_pengguna ASC");
						} else {
							$sql = $koneksi->query("SELECT * FROM tb_pengguna ORDER BY id_pengguna ASC");
						}
						while ($data = $sql->fetch_assoc()) {
						?>
							<tr>
								<td><?= $no++; ?></td>
								<td><?= $data['nama_pengguna']; ?></td>
								<td><?= $data['username']; ?></td>
								<td><?= base64_decode($data['password']); ?></td>
								<td><?= $data['level']; ?></td>
								<td>
									<?php if ($_SESSION['ses_level'] !== 'Petugas'): ?>
										<a href="?page=MyApp/edit_pengguna&kode=<?= $data['id_pengguna']; ?>" title="Ubah" class="btn btn-success btn-sm">
											<i class="glyphicon glyphicon-edit"></i>
										</a>
										<a href="?page=MyApp/del_pengguna&kode=<?= $data['id_pengguna']; ?>"
											onclick="return confirm('Apakah anda yakin ingin menghapus data ini?');"
											title="Hapus" class="btn btn-danger btn-sm">
											<i class="glyphicon glyphicon-trash"></i>
										</a>
										<a href="admin/pengguna/cetak_kartu.php?kode=<?= $data['id_pengguna']; ?>" 
											title="Cetak ID Card" class="btn btn-info btn-sm">
											<i class="glyphicon glyphicon-print"></i>
										</a>
									<?php else: ?>
										<button class="btn btn-secondary btn-sm" disabled title="Petugas tidak dapat mengubah">
											<i class="glyphicon glyphicon-ban-circle"></i>
										</button>
									<?php endif; ?>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- Tabel Kedua: Data Penduduk / Pemohon Lengkap -->
	<div class="box box-success" style="margin-top: 20px;">
		<div class="box-header with-border">
			<h3 class="box-title" style="margin-bottom: 15px; display: block;">Data Lengkap Pemohon (Penduduk)</h3>
			<?php if ($_SESSION['ses_level'] == 'Administrator' || $_SESSION['ses_level'] == 'Petugas'): ?>
				<a href="?page=MyApp/add_pengguna_baru" class="btn btn-success">
					<i class="glyphicon glyphicon-plus"></i> Tambah Data Pengguna
				</a>
			<?php endif; ?>
		</div>
		<div class="box-body">
			<div class="table-responsive">
				<table id="example2" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>Nama Pengguna</th>
							<th>NIK</th>
							<th>No KK</th>
							<th>L/P</th>
							<th>Tempat, Tgl Lahir</th>
							<th>Alamat</th>
							<th>Agama</th>
							<th>Pekerjaan</th>
							<th>Status Kawin</th>
							<th>No WA</th>
							<th>Email</th>
							<th>RT/RW</th>
							<th>Username</th>
							<th>Password Asli</th>
							<th>Role</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no_pemohon = 1;
						$sql_pemohon = $koneksi->query("SELECT p.*, d.no_kk, d.jenis_kelamin, d.tempat_lahir, d.tgl_lahir, d.alamat, d.agama, d.pekerjaan, d.status_perkawinan, d.no_wa, d.email, d.rt, d.rw FROM tb_pengguna p LEFT JOIN tb_penduduk d ON p.nik = d.nik WHERE p.level = 'Pemohon' ORDER BY p.id_pengguna ASC");
						
						while ($data_p = $sql_pemohon->fetch_assoc()) {
							$jk = '-';
							if (!empty($data_p['jenis_kelamin'])) {
								$jk = ($data_p['jenis_kelamin'] == 'Laki-laki') ? 'L' : 'P';
							}
							$ttl = (!empty($data_p['tempat_lahir']) && !empty($data_p['tgl_lahir'])) ? $data_p['tempat_lahir'] . ', ' . $data_p['tgl_lahir'] : '-';
							$rtrw = (!empty($data_p['rt']) && !empty($data_p['rw'])) ? $data_p['rt'] . '/' . $data_p['rw'] : '-';
						?>
							<tr>
								<td><?= $no_pemohon++; ?></td>
								<td><?= $data_p['nama_pengguna']; ?></td>
								<td><?= !empty($data_p['nik']) ? $data_p['nik'] : '-'; ?></td>
								<td><?= !empty($data_p['no_kk']) ? $data_p['no_kk'] : '-'; ?></td>
								<td align="center"><?= $jk; ?></td>
								<td><?= $ttl; ?></td>
								<td><?= !empty($data_p['alamat']) ? $data_p['alamat'] : '-'; ?></td>
								<td><?= !empty($data_p['agama']) ? $data_p['agama'] : '-'; ?></td>
								<td><?= !empty($data_p['pekerjaan']) ? $data_p['pekerjaan'] : '-'; ?></td>
								<td><?= !empty($data_p['status_perkawinan']) ? $data_p['status_perkawinan'] : '-'; ?></td>
								<td><?= !empty($data_p['no_wa']) ? $data_p['no_wa'] : '-'; ?></td>
								<td><?= !empty($data_p['email']) ? $data_p['email'] : '-'; ?></td>
								<td align="center"><?= $rtrw; ?></td>
								<td><?= $data_p['username']; ?></td>
								<td><?= base64_decode($data_p['password']); ?></td>
								<td><?= $data_p['level']; ?></td>
								<td>
									<?php if ($_SESSION['ses_level'] !== 'Petugas'): ?>
										<a href="?page=MyApp/edit_pengguna&kode=<?= $data_p['id_pengguna']; ?>" title="Ubah" class="btn btn-success btn-sm">
											<i class="glyphicon glyphicon-edit"></i>
										</a>
										<a href="?page=MyApp/del_pengguna&kode=<?= $data_p['id_pengguna']; ?>"
											onclick="return confirm('Apakah anda yakin ingin menghapus data ini?');"
											title="Hapus" class="btn btn-danger btn-sm">
											<i class="glyphicon glyphicon-trash"></i>
										</a>
										<a href="admin/pengguna/cetak_kartu.php?kode=<?= $data_p['id_pengguna']; ?>" 
											title="Cetak ID Card" class="btn btn-info btn-sm">
											<i class="glyphicon glyphicon-print"></i>
										</a>
									<?php else: ?>
										<button class="btn btn-secondary btn-sm" disabled title="Petugas tidak dapat mengubah">
											<i class="glyphicon glyphicon-ban-circle"></i>
										</button>
									<?php endif; ?>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>