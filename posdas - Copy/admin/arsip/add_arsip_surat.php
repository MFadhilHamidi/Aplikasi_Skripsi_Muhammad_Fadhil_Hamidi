<section class="content-header">
	<h1 style="color: black;">
		<i class="fa fa-envelope-o"></i> Tambah Arsip Surat Keluar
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
	<div class="box box-info">
		<div class="box-header with-border">
			<h3 class="box-title" style="color: #666; font-size: 16px;">Form Input Arsip</h3>
		</div>
		<form action="#" method="POST" enctype="multipart/form-data">
			<div class="box-body">
				<div class="row">
					<!-- Kolom Kiri -->
					<div class="col-md-6">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Nomor Surat</label>
							<input type="text" name="nomor_surat" class="form-control" placeholder="Nomor Surat Resmi" required>
						</div>
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Nama Pemohon</label>
							<input type="text" name="nama_pemohon" class="form-control" placeholder="Nama Lengkap Pemohon" required>
						</div>
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Tanggal Surat</label>
							<input type="date" name="tanggal_surat" class="form-control" required>
						</div>
					</div>
					
					<!-- Kolom Kanan -->
					<div class="col-md-6">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Jenis Surat</label>
							<select name="jenis_surat" class="form-control" required>
								<option value="">-- Pilih Jenis Surat --</option>
								<option value="Surat Keterangan Belum Memiliki Rumah">Surat Keterangan Belum Memiliki Rumah</option>
								<option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
								<option value="Surat Keterangan Belum Pernah Nikah">Surat Keterangan Belum Pernah Nikah</option>
								<option value="Surat Kematian">Surat Kematian</option>
							</select>
						</div>
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">NIK Pemohon</label>
							<input type="text" name="nik_pemohon" class="form-control" placeholder="NIK (Jika Ada)">
						</div>
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Status Arsip</label>
							<select name="status_arsip" class="form-control" required>
								<option value="Selesai (Sudah Diambil)">Selesai (Sudah Diambil)</option>
								<option value="Selesai (Belum Diambil)">Selesai (Belum Diambil)</option>
								<option value="Dalam Proses">Dalam Proses</option>
							</select>
						</div>
					</div>
				</div>
				
				<!-- Kolom Bawah (Full Width) -->
				<div class="form-group">
					<label style="font-weight: 600; color: #333;">Keperluan</label>
					<textarea name="keperluan" class="form-control" rows="3" placeholder="Keperluan Pembuatan Surat" required></textarea>
				</div>
			</div>
			<!-- /.box-body -->

			<div class="box-footer">
				<button type="submit" name="Simpan" class="btn btn-info" style="background-color: #00c0ef; border-color: #00acd6;">Simpan Arsip</button>
				<button type="reset" class="btn btn-default" style="margin-left: 5px; background-color: #f4f4f4; border-color: #ddd;">Reset</button>
				<a href="?page=MyApp/data_arsip_surat" class="btn btn-warning pull-right" style="background-color: #f39c12; border-color: #e08e0b;">Batal</a>
			</div>
		</form>
	</div>
</section>
