<section class="content-header">
	<h1 style="color: black;">
		<i class="fa fa-envelope-o"></i> Manajemen Arsip Surat Keluar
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
	<div class="box box-primary" style="border-top-color: #3c8dbc;">
		<div class="box-header with-border" style="padding: 15px 10px;">
			<a href="?page=MyApp/add_arsip_surat" class="btn btn-primary" style="background-color: #4682B4; border-color: #4682B4;">
				<i class="glyphicon glyphicon-plus"></i> Tambah Arsip Surat
			</a>
			<?php if (isset($_SESSION['ses_level']) && $_SESSION['ses_level'] !== 'Lurah'): ?>
			<a href="#" class="btn btn-default pull-right" style="border: 1px solid #ccc; background-color: #f4f4f4;">
				<i class="fa fa-print"></i> Laporan
			</a>
			<?php endif; ?>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-responsive">
				<table id="example1" class="table table-bordered table-striped" style="width: 100%;">
					<thead>
						<tr style="background-color: #f8f9fa;">
							<th>No</th>
							<th>Nomor Surat</th>
							<th>Nama Pemohon</th>
							<th>Jenis Surat</th>
							<th>Tanggal Surat</th>
							<th>Keperluan</th>
							<th>Status</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>1</td>
							<td>Ahmad Fahmad</td>
							<td>
								<strong>Fadhil3</strong><br>
								<small class="text-muted">NIK: 63710422039810011</small>
							</td>
							<td>Surat Keterangan Belum Memiliki Rumah</td>
							<td>18/03/2026</td>
							<td>Belum memiliki rumah</td>
							<td><span class="label label-success" style="padding: 5px 10px; font-size: 12px;">Selesai</span></td>
							<td>
								<a href="#" title="Ubah" class="btn btn-success btn-sm">
									<i class="glyphicon glyphicon-edit"></i>
								</a>
								<a href="#" title="Hapus" class="btn btn-danger btn-sm">
									<i class="glyphicon glyphicon-trash"></i>
								</a>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>
