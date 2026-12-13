<section class="content-header">
	<h1 style="color: black;">
		<i class="fa fa-plus-circle"></i> Tambah Data Bantuan Sosial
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
			<h3 class="box-title" style="color: #666; font-size: 16px;">Form Input Bansos</h3>
		</div>
		<form action="#" method="POST" enctype="multipart/form-data">
			<div class="box-body">
				<!-- Baris 1 -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Nama Penerima</label>
							<input type="text" name="nama_penerima" class="form-control" placeholder="Nama Lengkap Penerima" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">NIK Penerima</label>
							<input type="text" name="nik_penerima" class="form-control" placeholder="Nomor Induk Kependudukan" required>
						</div>
					</div>
				</div>

				<!-- Baris 2 (Full Width) -->
				<div class="form-group">
					<label style="font-weight: 600; color: #333;">Alamat Lengkap</label>
					<input type="text" name="alamat" class="form-control" placeholder="Alamat Tempat Tinggal" required>
				</div>
				
				<!-- Baris 3 -->
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Jenis Bantuan</label>
							<select name="jenis_bantuan" class="form-control" required>
								<option value="">-- Pilih Jenis Bantuan --</option>
								<option value="PKH (Program Keluarga Harapan)">PKH (Program Keluarga Harapan)</option>
								<option value="Bantuan Pangan Non Tunai (BPNT)">Bantuan Pangan Non Tunai (BPNT)</option>
								<option value="Bantuan Langsung Tunai (BLT)">Bantuan Langsung Tunai (BLT)</option>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Tanggal Penyaluran</label>
							<input type="date" name="tanggal_penyaluran" class="form-control" required>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label style="font-weight: 600; color: #333;">Status Bantuan</label>
							<select name="status_bantuan" class="form-control" required>
								<option value="Proses Penyaluran">Proses Penyaluran</option>
								<option value="Sudah Disalurkan">Sudah Disalurkan</option>
								<option value="Dibatalkan">Dibatalkan</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<!-- /.box-body -->

			<div class="box-footer">
				<button type="submit" name="Simpan" class="btn btn-info" style="background-color: #00c0ef; border-color: #00acd6;">Simpan Data</button>
				<button type="reset" class="btn btn-default" style="margin-left: 5px; background-color: #f4f4f4; border-color: #ddd;">Reset</button>
				<a href="?page=MyApp/data_bansos" class="btn btn-warning pull-right" style="background-color: #f39c12; border-color: #e08e0b;">Batal</a>
			</div>
		</form>
	</div>
</section>
