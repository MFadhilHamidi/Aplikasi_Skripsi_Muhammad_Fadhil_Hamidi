<section class="content-header" style="text-align: center; margin-bottom: 20px;">
	<h2 style="color: #333; font-weight: bold; margin-bottom: 5px;">
		<i class="fa fa-print"></i> MODUL LAPORAN ADMINISTRASI
	</h2>
	<p style="color: #777; font-size: 14px;">Kelurahan Alalak Selatan</p>
</section>

<!-- Main content -->
<section class="content">
	<div class="row">
		<!-- Laporan Data Penduduk -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #3c8dbc; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-users" style="font-size: 45px; color: #3c8dbc; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Laporan Data Penduduk</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Rekapitulasi data seluruh penduduk berdasarkan RT/RW, Gender, dan Umur.</p>
					
					<a href="admin/laporan/cetak_laporan_penduduk.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_laporan_penduduk.php" target="_blank" class="btn btn-primary btn-block" style="background-color: #3c8dbc; border-color: #367fa9;"><i class="fa fa-file-pdf-o"></i> Cetak PDF</a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Laporan Pelayanan Surat -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #00a65a; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-file-text" style="font-size: 45px; color: #00a65a; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Laporan Pelayanan Surat</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Monitoring pengajuan surat yang telah diproses (Housing, SKTM, dll).</p>
					
					<a href="admin/laporan/cetak_laporan_surat.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_laporan_surat.php" target="_blank" class="btn btn-success btn-block" style="background-color: #00a65a; border-color: #008d4c;"><i class="fa fa-file-pdf-o"></i> Cetak PDF</a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Laporan Pengaduan -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #f39c12; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-comments" style="font-size: 45px; color: #f39c12; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Laporan Pengaduan</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Rekapitulasi laporan dan pengaduan masyarakat beserta statusnya.</p>
					
					<a href="admin/laporan/cetak_laporan_pengaduan.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_laporan_pengaduan.php" target="_blank" class="btn btn-warning btn-block" style="background-color: #f39c12; border-color: #e08e0b; color: white;"><i class="fa fa-file-pdf-o"></i> Cetak PDF</a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>
        
		<!-- Statistik & Grafik -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #dd4b39; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-bar-chart" style="font-size: 45px; color: #dd4b39; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Statistik & Grafik</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Visualisasi data pelayanan dalam bentuk grafik dan tabel ringkasan.</p>
					
					<a href="admin/laporan/cetak_statistik.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_statistik.php" target="_blank" class="btn btn-danger btn-block" style="background-color: #dd4b39; border-color: #d73925;"><i class="fa fa-file-pdf-o"></i> Cetak PDF</a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Laporan Saran dan Kritik -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #00c0ef; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-list-alt" style="font-size: 45px; color: #00c0ef; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Laporan Saran dan Kritik</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Hasil survey kepuasan masyarakat terhadap pelayanan.</p>
					
					<a href="admin/laporan/cetak_laporan_survey.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_laporan_survey.php" target="_blank" class="btn btn-info btn-block" style="background-color: #00c0ef; border-color: #00acd6;"><i class="fa fa-file-pdf-o"></i> Cetak PDF</a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Laporan Arsip Surat -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #e2e2e2; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-envelope" style="font-size: 45px; color: #d81b60; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Laporan Arsip Surat</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Daftar arsip surat keluar yang pernah diajukan masyarakat.</p>
					
					<a href="admin/laporan/cetak_laporan_arsip.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_laporan_arsip.php" target="_blank" class="btn btn-default btn-block" style="background-color: #fff; border-color: #ccc; color: #00c0ef;"><i class="fa fa-file-pdf-o"></i> <b>Cetak PDF</b></a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>


		<!-- Log Aktivitas Sistem -->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="box" style="border-top: 3px solid #f39c12; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
				<div class="box-body text-center" style="padding: 25px 20px;">
					<i class="fa fa-history" style="font-size: 45px; color: #f39c12; margin-bottom: 15px;"></i>
					<h4 style="font-weight: bold; margin-bottom: 10px; color: #333;">Log Aktivitas Sistem</h4>
					<p style="color: #777; font-size: 13px; height: 40px;">Catatan aktivitas administrasi yang dilakukan oleh pengguna.</p>
					
					<a href="admin/laporan/cetak_laporan_log.php" target="_blank" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555; margin-bottom: 8px;"><i class="fa fa-eye"></i> Pratinjau (Preview)</a>
					<div class="row" style="margin: 0 -4px;">
						<div class="col-xs-6" style="padding: 0 4px;">
							<?php if ($data_level !== 'Lurah'): ?>
							<a href="admin/laporan/cetak_laporan_log.php" target="_blank" class="btn btn-warning btn-block" style="background-color: #f39c12; border-color: #e08e0b; color: white;"><i class="fa fa-file-pdf-o"></i> Cetak PDF</a>
							<?php endif; ?>
						</div>
						<div class="col-xs-6" style="padding: 0 4px;">
							<a href="#" class="btn btn-default btn-block" style="background-color: #f4f4f4; border-color: #ddd; color: #555;"><i class="fa fa-file-excel-o"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
