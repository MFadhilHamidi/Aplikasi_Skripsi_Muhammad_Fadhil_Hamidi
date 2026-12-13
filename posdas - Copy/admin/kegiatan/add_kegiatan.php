<section class="content-header">
	<h1 style="color: black;">
		<i class="fa fa-calendar-plus-o"></i> Tambah Kegiatan Kelurahan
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
			<h3 class="box-title" style="color: #666; font-size: 16px;">Form Input Kegiatan</h3>
		</div>
		<form action="#" method="POST" enctype="multipart/form-data">
			<div class="box-body">
				<!-- Baris 1 -->
				<div class="row">
					<div class="col-md-8">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Nama Kegiatan</label>
							<input type="text" name="nama_kegiatan" class="form-control" placeholder="Nama / Judul Kegiatan" required>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Tanggal Pelaksanaan</label>
							<input type="date" name="tanggal" class="form-control" required>
						</div>
					</div>
				</div>

				<!-- Baris 2 -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Lokasi Kegiatan</label>
							<input type="text" name="lokasi" class="form-control" placeholder="Lokasi Pelaksanaan" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Penanggung Jawab</label>
							<input type="text" name="penanggung_jawab" class="form-control" placeholder="Nama Penanggung Jawab" required>
						</div>
					</div>
				</div>
				
				<!-- Baris 3 (Full Width) -->
				<div class="form-group">
					<label style="font-weight: 600; color: #333;">Keterangan / Deskripsi</label>
					<textarea name="keterangan" class="form-control" rows="3" placeholder="Detail Kegiatan" required></textarea>
				</div>
			</div>
			<!-- /.box-body -->

			<div class="box-footer">
				<button type="submit" name="Simpan" class="btn btn-info" style="background-color: #00c0ef; border-color: #00acd6;">Simpan Kegiatan</button>
				<button type="reset" class="btn btn-default" style="margin-left: 5px; background-color: #f4f4f4; border-color: #ddd;">Reset</button>
				<a href="?page=MyApp/data_kegiatan" class="btn btn-warning pull-right" style="background-color: #f39c12; border-color: #e08e0b;">Batal</a>
			</div>
		</form>
	</div>
</section>
