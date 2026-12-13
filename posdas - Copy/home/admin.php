<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
include "inc/koneksi.php";

// Hitung jumlah Penduduk (Actual Residents)
$sql = $koneksi->query("SELECT COUNT(id_penduduk) AS total FROM tb_penduduk");
$total_penduduk = ($sql->fetch_assoc())['total'] ?? 0;

// Hitung jumlah Pengguna
$sql = $koneksi->query("SELECT COUNT(id_pengguna) AS total_pengguna FROM tb_pengguna");
$total_pengguna = ($sql->fetch_assoc())['total_pengguna'] ?? 0;

// Hitung jumlah Pengajuan (Rumah + Mampu + Bnikah + Mati)
$sql = $koneksi->query("SELECT COUNT(id_rumah) AS rumah FROM tb_data_rumah");
$rumah = ($sql->fetch_assoc())['rumah'] ?? 0;
$sql = $koneksi->query("SELECT COUNT(id_mampu) AS mampu FROM tb_data_mampu");
$mampu = ($sql->fetch_assoc())['mampu'] ?? 0;
$sql = $koneksi->query("SELECT COUNT(id_bnikah) AS bnikah FROM tb_data_bnikah");
$bnikah = ($sql->fetch_assoc())['bnikah'] ?? 0;
$sql = $koneksi->query("SELECT COUNT(id_mati) AS mati FROM tb_data_mati");
$mati = ($sql->fetch_assoc())['mati'] ?? 0;
$total_pengajuan = $rumah + $mampu + $bnikah + $mati;

// Hitung jumlah Pengaduan
$total_pengaduan = 1; 

?>

<!-- Content Header -->
<section class="content-header text-center">
	<div class="header-box">
		<h1>
			Selamat Datang, Administrator
		</h1>
		<p>
			Kelola data master, akun pengguna, profil kelurahan, dan pemeliharaan sistem dengan mudah.
		</p>
	</div>
</section>

<style>
	html,
	body {
		height: 100%;
		margin: 0;
		padding: 0;
		background-color: #f4f6f9;
	}

	.wrapper,
	.content-wrapper,
	.right-side,
	.main-footer {
		background-color: transparent !important;
	}

	.content-header {
		display: flex;
		justify-content: center;
		align-items: center;
		margin-bottom: 20px;
	}

	.header-box {
		background: #ffffff;
		border: 1px solid #00c0ef;
		border-top: 4px solid #00c0ef;
		padding: 20px 40px;
		border-radius: 8px;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		display: inline-block;
		text-align: center;
		width: 100%;
		max-width: 800px;
	}

	.header-box h1 {
		margin: 0;
		font-size: 26px;
		color: #333;
		font-weight: bold;
	}

	.header-box p {
		margin-top: 10px;
		font-size: 14px;
		color: #666;
	}

	.small-box {
		min-height: 120px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		border-radius: 8px;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
		position: relative;
		overflow: hidden;
	}

	.small-box .inner {
		flex-grow: 1;
		padding: 20px;
	}

	.small-box h4 {
		font-size: 38px;
		font-weight: bold;
		margin: 0 0 5px 0;
	}

	.small-box p {
		font-size: 14px;
		margin-bottom: 0;
		white-space: normal;
		text-transform: uppercase;
		font-weight: 600;
	}

	.small-box-footer {
		padding: 8px 0;
		font-size: 12px;
		background: rgba(0,0,0,0.1);
		color: #fff;
		display: block;
		text-align: center;
		text-decoration: none;
	}
	
	.small-box-footer:hover {
		color: #fff;
		background: rgba(0,0,0,0.15);
	}

	.action-btn-row {
		display: flex;
		gap: 15px;
		margin-bottom: 20px;
		flex-wrap: wrap;
	}

	.action-btn {
		flex: 1;
		padding: 12px;
		border-radius: 8px;
		text-align: center;
		color: #fff;
		font-weight: bold;
		text-decoration: none;
		box-shadow: 0 4px 6px rgba(0,0,0,0.1);
		transition: all 0.3s;
		border: none;
		min-width: 200px;
	}

	.action-btn:hover {
		color: #fff;
		filter: brightness(0.9);
	}

	.btn-user { background: #6f42c1; }
	.btn-pengumuman { background: #f39c12; }
	.btn-laporan { background: #00a65a; }
	.btn-profil { background: #e83e8c; }

	.bottom-panel {
		display: flex;
		gap: 20px;
		flex-wrap: wrap;
	}

	.log-card, .server-card {
		background: #fff;
		border-radius: 10px;
		padding: 20px;
		box-shadow: 0 4px 8px rgba(0,0,0,0.1);
		border-top: 3px solid #00c0ef;
	}

	.log-card {
		flex: 1;
		min-width: 600px;
	}

	.server-card {
		width: 300px;
		background: #0d1b2a;
		color: #fff;
		border-top: none;
	}

	.card-title {
		font-weight: bold;
		font-size: 16px;
		margin-bottom: 15px;
		display: flex;
		align-items: center;
		gap: 8px;
	}

	.server-card .card-title {
		color: #fff;
	}

	.log-table {
		width: 100%;
		border-collapse: collapse;
	}

	.log-table th, .log-table td {
		padding: 12px;
		border-bottom: 1px solid #eee;
		text-align: left;
		font-size: 13px;
	}

	.log-table th {
		font-weight: bold;
		color: #555;
	}

	.badge-aksi {
		padding: 4px 8px;
		border-radius: 4px;
		font-size: 11px;
		font-weight: bold;
		color: #fff;
	}

	.bg-pengajuan { background: #f39c12; }
	.bg-user { background: #3c8dbc; }
	.bg-pengaduan { background: #dd4b39; }

	.server-info {
		margin-top: 20px;
		font-size: 13px;
		line-height: 2;
	}

	.server-info strong {
		color: #bbb;
		display: block;
	}

	.badge-online {
		background: #00a65a;
		color: #fff;
		padding: 5px 10px;
		border-radius: 20px;
		font-size: 12px;
		font-weight: bold;
		display: inline-block;
		margin-top: 20px;
	}
	
	.small-box .icon {
	    position: absolute;
	    top: auto;
	    bottom: 10px;
	    right: 15px;
	    z-index: 0;
	    font-size: 60px;
	    color: rgba(0, 0, 0, 0.15);
	    transition: all .3s linear;
	}
</style>

<!-- Main content -->
<section class="content">
	<div class="row">
		<!-- Total Pengguna -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h4><?= $total_pengguna; ?></h4>
					<p>TOTAL PENGGUNA</p>
				</div>
				<div class="icon"><i class="fa fa-users"></i></div>
				<a href="?page=MyApp/data_pengguna" class="small-box-footer">Kelola <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>

		<!-- Total Penduduk -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-green">
				<div class="inner">
					<h4><?= $total_penduduk; ?></h4>
					<p>TOTAL PENDUDUK</p>
				</div>
				<div class="icon"><i class="fa fa-user"></i></div>
				<a href="?page=MyApp/data_penduduk" class="small-box-footer">Lihat <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>

		<!-- Total Pengajuan -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-yellow">
				<div class="inner">
					<h4><?= $total_pengajuan; ?></h4>
					<p>TOTAL PENGAJUAN</p>
				</div>
				<div class="icon"><i class="fa fa-file-text"></i></div>
				<a href="#" class="small-box-footer">Monitoring <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>

		<!-- Pengaduan Masyarakat -->
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-red">
				<div class="inner">
					<h4><?= $total_pengaduan; ?></h4>
					<p>PENGADUAN MASYARAKAT</p>
				</div>
				<div class="icon"><i class="fa fa-comments"></i></div>
				<a href="?page=MyApp/data_pengaduan" class="small-box-footer">Pantau <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>
	</div>

	<!-- Action Buttons -->
	<div class="action-btn-row">
		<a href="?page=MyApp/data_pengguna" class="action-btn btn-user"><i class="fa fa-user-plus"></i> Manajemen User</a>
		<a href="?page=MyApp/data_pengumuman" class="action-btn btn-pengumuman"><i class="fa fa-bullhorn"></i> Buat Pengumuman</a>
		<a href="?page=MyApp/data_survey" class="action-btn btn-laporan"><i class="fa fa-list-alt"></i> Laporan Sistem</a>
		<a href="?page=MyApp/data_profil" class="action-btn btn-profil"><i class="fa fa-building"></i> Profil Kelurahan</a>
	</div>

	<!-- Bottom Panel -->
	<div class="bottom-panel">
		<div class="log-card">
			<div class="card-title">
				<i class="fa fa-history text-primary"></i> Log Aktivitas Sistem
			</div>
			<div class="table-responsive">
				<table class="log-table">
					<thead>
						<tr>
							<th>Aksi</th>
							<th>Keterangan</th>
							<th>Status/Level</th>
							<th>ID</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="badge-aksi bg-pengajuan"><i class="fa fa-file"></i> Pengajuan</span></td>
							<td>Ahmad Fahmad 44</td>
							<td><em>pelayanan_cetak</em></td>
							<td style="color: #e83e8c;">rumah-1774243614695</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-pengajuan"><i class="fa fa-file"></i> Pengajuan</span></td>
							<td>Fadhil3 56</td>
							<td><em>pelayanan_cetak</em></td>
							<td style="color: #e83e8c;">rumah-1774243614362</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-pengajuan"><i class="fa fa-file"></i> Pengajuan</span></td>
							<td>fadhil3</td>
							<td><em>pelayanan_cetak</em></td>
							<td style="color: #e83e8c;">MM-001</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-user"><i class="fa fa-user"></i> User Baru</span></td>
							<td>Fadhil3</td>
							<td><em>Pengunjung</em></td>
							<td style="color: #e83e8c;">24</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-user"><i class="fa fa-user"></i> User Baru</span></td>
							<td>Fadhil2</td>
							<td><em>Lurah</em></td>
							<td style="color: #e83e8c;">23</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-user"><i class="fa fa-user"></i> User Baru</span></td>
							<td>Fadhil1</td>
							<td><em>Petugas</em></td>
							<td style="color: #e83e8c;">22</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-user"><i class="fa fa-user"></i> User Baru</span></td>
							<td>Ahmad Fahmad</td>
							<td><em>Administrator</em></td>
							<td style="color: #e83e8c;">18</td>
						</tr>
						<tr>
							<td><span class="badge-aksi bg-pengaduan"><i class="fa fa-exclamation-circle"></i> Pengaduan</span></td>
							<td>Lampu Jalan Padam</td>
							<td><em>selesai</em></td>
							<td style="color: #e83e8c;">1</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>

		<div class="server-card">
			<div class="card-title">
				<i class="fa fa-server"></i> Status Server
			</div>
			<div class="server-info">
				<strong>OS / Server:</strong>
				WINNT / Apache/2.4.58
				<br><br>
				<strong>PHP Version:</strong>
				<i class="fa fa-code"></i> <?= phpversion(); ?>
				<br><br>
				<strong>Database:</strong>
				<i class="fa fa-database"></i> MySQL 10.4.32-MariaDB
			</div>
			<div style="text-align: center;">
				<span class="badge-online"><i class="fa fa-check"></i> System Online</span>
			</div>
		</div>
	</div>
</section>