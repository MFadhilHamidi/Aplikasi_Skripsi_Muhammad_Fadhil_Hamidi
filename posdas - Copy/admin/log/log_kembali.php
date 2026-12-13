<section class="content-header">
	<h1 style="text-align: center;">
		Riwayat Pengembalian Buku
	</h1>
	<ol class="breadcrumb">
		<li>
			<a href="index.php">
				<i class="fa fa-home"></i> <b>E-Perpustakaan</b>
			</a>
		</li>
	</ol>
</section>

<!-- Main content -->
<section class="content">
	<div class="box box-primary">
		<div class="box-body">
			<div class="table-responsive">
				<table id="example1" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>Judul Buku</th>
							<th>Peminjam</th>
							<th>Tanggal Pengembalian</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						$sql = $koneksi->query("
							SELECT 
								b.judul_buku,
								a.id_anggota,
								a.nama,
								s.tgl_kembali
							FROM tb_sirkulasi s
							INNER JOIN tb_buku b ON s.id_buku = b.id_buku
							INNER JOIN tb_anggota a ON s.id_anggota = a.id_anggota
							WHERE s.status = 'KEM'
							ORDER BY s.tgl_kembali ASC
						");

						while ($data = $sql->fetch_assoc()) {
							$tanggal_kembali = date("d M Y", strtotime($data['tgl_kembali']));
						?>
							<tr>
								<td><?= $no++; ?></td>
								<td><?= htmlspecialchars($data['judul_buku']); ?></td>
								<td><?= htmlspecialchars($data['id_anggota']) . " - " . htmlspecialchars($data['nama']); ?></td>
								<td><?= $tanggal_kembali; ?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div> <!-- /.table-responsive -->
		</div> <!-- /.box-body -->
	</div> <!-- /.box -->
</section>