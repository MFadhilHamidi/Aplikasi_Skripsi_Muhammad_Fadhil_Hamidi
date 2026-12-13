<?php
include "inc/koneksi.php";

// Mulai Session
session_start();
if (!isset($_SESSION["ses_username"]) || $_SESSION["ses_username"] == "") {
	header("location: landing.php");
} else {
	$data_id    = $_SESSION["ses_id"];
	$data_nama  = $_SESSION["ses_nama"];
	$data_user  = $_SESSION["ses_username"];
	$data_level = trim($_SESSION["ses_level"]);

	// Fix for empty sessions after DB update
	if (empty($data_level)) {
		$query_refresh = $koneksi->query("SELECT level FROM tb_pengguna WHERE id_pengguna = '$data_id'");
		if ($query_refresh && $row_refresh = $query_refresh->fetch_assoc()) {
			$_SESSION["ses_level"] = $row_refresh['level'];
			$data_level = $row_refresh['level'];
		}
	}
}
?>

<!DOCTYPE html>
<html>



<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>POSDAS || Kelurahan Alalak Selatan</title>
	<link rel="icon" href="dist/img/logo kelurahan.png">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
	<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
	<link rel="stylesheet" href="plugins/select2/select2.min.css">
	<link rel="stylesheet" href="dist/css/AdminLTE.min.css">
	<link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">

	<style>
		.content-header h1 {
			color: #fcfcfc;
			font-weight: bold;

		}
	</style>

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
</head>

<body class="hold-transition skin-green sidebar-mini">
	<div class="wrapper">

		<header class="main-header">
			<a href="index.php" class="logo">
				<span class="logo-lg">
					<img src="dist/img/logo kelurahan.png" width="37px">
				</span>
			</a>
			<nav class="navbar navbar-static-top">
				<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span>POSDAS</span>
				</a>

				<div class="navbar-custom-menu">
					<ul class="nav navbar-nav">
						<li class="dropdown messages-menu">
							<a class="dropdown-toggle">
								<span><b>Website Pelayanan Kelurahan Alalak Selatan</b></span>
							</a>
						</li>
					</ul>
				</div>
			</nav>
		</header>

		<!-- Sidebar -->
		<aside class="main-sidebar">
			<section class="sidebar">
				<div class="user-panel">
					<div class="pull-left image">
						<img src="dist/img/pfpcasual.png" class="img-circle" alt="User Image">
					</div>
					<div class="pull-left info">
						<p><?php echo $data_nama; ?></p>
						<span class="label label-warning"><?php echo $data_level; ?></span>
					</div>
				</div>
				<br>

				<ul class="sidebar-menu">
					<li class="header">PELAYANAN ONLINE</li>


					<?php
					if ($data_level == "Administrator") {
					?>
						<li>
							<a href="?page=admin"><i class="fa fa-home"></i><span>Beranda</span></a>
						</li>

						<li class="treeview">
							<a href="#"><i class="fa fa-folder"></i><span>Kelola Data Persyaratan</span>
								<i class="fa fa-angle-left pull-right"></i>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_rumah"><i class="fa fa-circle-o"></i> Data Belum Memiliki Rumah</a></li>
								<li><a href="?page=MyApp/data_mampu"><i class="fa fa-circle-o"></i> Data Tidak Mampu</a></li>
								<li><a href="?page=MyApp/data_bnikah"><i class="fa fa-circle-o"></i> Data Belum Pernah Nikah</a></li>
								<li><a href="?page=MyApp/data_mati"><i class="fa fa-circle-o"></i> Data Surat Kematian</a></li>
							</ul>
						</li>
						
						<li><a href="?page=MyApp/setuju"><i class="fa fa-file-pdf-o"></i><span>Validasi Cetak Laporan</span></a></li>
						<li><a href="?page=MyApp/data_arsip_layanan"><i class="fa fa-archive"></i><span>Arsip Surat</span></a></li>

						<li class="header">DATA WEBSITE</li>
						<li><a href="?page=MyApp/data_pengguna"><i class="fa fa-users"></i><span>Data Pengguna</span></a></li>
						<li><a href="?page=MyApp/data_penduduk"><i class="fa fa-users"></i><span>Data Penduduk</span></a></li>
						<li><a href="?page=MyApp/data_survey"><i class="fa fa-list"></i><span>Monitoring Saran dan Kritik</span></a></li>
						<li><a href="?page=MyApp/data_pengumuman"><i class="fa fa-bullhorn"></i><span>Manajemen Pengumuman</span></a></li>
						<li><a href="?page=MyApp/data_pengaduan"><i class="fa fa-comments"></i><span>Manajemen Pengaduan</span></a></li>

						<li class="header">PROFIL</li>
						<li><a href="?page=MyApp/data_profil"><i class="fa fa-user"></i><span>Data Profil Akun Kelurahan</span></a></li>

						<li class="header">LAPORAN</li>
						<li><a href="?page=MyApp/laporan_sistem"><i class="fa fa-print"></i><span>Laporan Sistem</span></a></li>

					<?php
					} elseif ($data_level == "Petugas") {
					?>
						<li class="treeview">
							<a href="?page=petugas"><i class="fa fa-home"></i><span>Beranda</span></a>
						</li>

						<li class="treeview">
							<a href="#"><i class="fa fa-check-square"></i><span>Verifikasi Pelayanan</span>
								<i class="fa fa-angle-left pull-right"></i>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_rumah"><i class="fa fa-circle-o"></i> Belum Memiliki Rumah</a></li>
								<li><a href="?page=MyApp/data_mampu"><i class="fa fa-circle-o"></i> Tidak Mampu (SKTM)</a></li>
								<li><a href="?page=MyApp/data_bnikah"><i class="fa fa-circle-o"></i> Belum Pernah Nikah</a></li>
								<li><a href="?page=MyApp/data_mati"><i class="fa fa-circle-o"></i> Surat Kematian</a></li>
							</ul>
						</li>

						<li><a href="?page=MyApp/setuju"><i class="fa fa-file-pdf-o"></i><span>Validasi Cetak Laporan</span></a></li>
						<li><a href="?page=MyApp/data_arsip_layanan"><i class="fa fa-archive"></i><span>Arsip Surat</span></a></li>

						<li class="header">MANAJEMEN</li>
						<li><a href="?page=MyApp/data_penduduk"><i class="fa fa-users"></i><span>Data Penduduk</span></a></li>
						<li><a href="?page=MyApp/data_survey"><i class="fa fa-bar-chart"></i><span>Monitoring Saran dan Kritik</span></a></li>
						<li><a href="?page=MyApp/data_pengaduan"><i class="fa fa-comments"></i><span>Pengaduan Masuk</span></a></li>
						<li><a href="?page=MyApp/data_pengumuman"><i class="fa fa-bullhorn"></i><span>Pengumuman</span></a></li>

						<li class="header">SISTEM</li>
						<li><a href="?page=MyApp/data_profil"><i class="fa fa-user"></i><span>Profil Akun</span></a></li>

						<li class="header">LAPORAN</li>
						<li><a href="?page=MyApp/laporan_sistem"><i class="fa fa-line-chart"></i><span>Laporan Sistem</span></a></li>

					<?php
					} elseif ($data_level == "Lurah") {
					?>
						<li class="treeview">
							<a href="?page=lurah"><i class="fa fa-home"></i><span>Beranda</span></a>
						</li>

						<li class="treeview">
							<a href="#"><i class="fa fa-check-square"></i><span>Persetujuan Dokumen</span>
								<i class="fa fa-angle-left pull-right"></i>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_rumah"><i class="fa fa-file"></i> Belum Memiliki Rumah</a></li>
								<li><a href="?page=MyApp/data_mampu"><i class="fa fa-file"></i> Tidak Mampu (SKTM)</a></li>
								<li><a href="?page=MyApp/data_bnikah"><i class="fa fa-file"></i> Belum Pernah Nikah</a></li>
								<li><a href="?page=MyApp/data_mati"><i class="fa fa-file"></i> Surat Kematian</a></li>
							</ul>
						</li>

						<li><a href="?page=MyApp/setuju"><i class="fa fa-file-pdf-o"></i><span>Validasi Cetak Laporan</span></a></li>
						<li><a href="?page=MyApp/data_arsip_layanan"><i class="fa fa-archive"></i><span>Arsip Surat</span></a></li>

						<li class="header">MONITORING</li>
						<li><a href="?page=MyApp/data_penduduk"><i class="fa fa-users"></i><span>Data Penduduk</span></a></li>
						<li><a href="?page=MyApp/data_survey"><i class="fa fa-bar-chart"></i><span>Monitoring Saran dan Kritik</span></a></li>
						<li><a href="?page=MyApp/data_pengumuman"><i class="fa fa-bullhorn"></i><span>Monitoring Pengumuman</span></a></li>
						<li><a href="?page=MyApp/data_pengaduan"><i class="fa fa-comments"></i><span>Monitoring Pengaduan</span></a></li>

						<li class="header">PROFIL</li>
						<li><a href="?page=MyApp/data_profil"><i class="fa fa-user"></i><span>Profil Akun</span></a></li>

						<li class="header">LAPORAN</li>
						<li><a href="?page=MyApp/laporan_sistem"><i class="fa fa-line-chart"></i><span>Laporan Sistem</span></a></li>

					<?php
					} elseif ($data_level == "Pemohon" || $data_level == "Pengunjung") {
					?>
						<li><a href="?page=pemohon"><i class="fa fa-home"></i><span>Beranda</span></a></li>
						<li class="treeview">
							<a href="#">
								<i class="fa fa-file-text"></i><span>Pengajuan & Status Surat</span>
								<i class="fa fa-angle-left pull-right"></i>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_rumah"><i class="fa fa-circle-o"></i> Belum Memiliki Rumah</a></li>
								<li><a href="?page=MyApp/data_mampu"><i class="fa fa-circle-o"></i> Tidak Mampu (SKTM)</a></li>
								<li><a href="?page=MyApp/data_bnikah"><i class="fa fa-circle-o"></i> Belum Pernah Nikah</a></li>
								<li><a href="?page=MyApp/data_mati"><i class="fa fa-circle-o"></i> Surat Kematian</a></li>
							</ul>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-comments"></i><span>Pengaduan Masyarakat</span>
								<i class="fa fa-angle-left pull-right"></i>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_pengaduan"><i class="fa fa-circle-o"></i> Status Pengaduan</a></li>
								<li><a href="?page=MyApp/add_pengaduan"><i class="fa fa-circle-o"></i> Kirim Pengaduan</a></li>
							</ul>
						</li>

						<li><a href="?page=MyApp/data_pengumuman"><i class="fa fa-bullhorn"></i><span>Pengumuman Kelurahan</span></a></li>

						<li class="header">AKUN</li>
						<li><a href="?page=MyApp/data_profil"><i class="fa fa-user"></i><span>Profil Akun</span></a></li>
						<li><a href="?page=MyApp/survey_form"><i class="fa fa-edit"></i><span>Saran dan Kritik</span></a></li>
					<?php
					}
					?>

					<li>
						<a href="logout.php" onclick="return confirm('Anda yakin keluar dari aplikasi ?')">
							<i class="fa fa-sign-out"></i> <span>Logout</span>
						</a>
					</li>
				</ul>
			</section>
		</aside>

		<!-- Content -->
		<div class="content-wrapper">
			<section class="content">
				<?php
				if (isset($_GET['page'])) {
					$hal = $_GET['page'];
					switch ($hal) {
						// Home
						case 'admin':
							include "home/admin.php";
							break;
						case 'lurah':
							include "home/lurah.php";
							break;
						case 'MyApp/antrian_lurah':
							include "admin/lurah/antrian.php";
							break;
						case 'pemohon':
							include "home/pemohon.php";
							break;
						case 'petugas':
							include "home/petugas.php";
							break;

						// Pengguna
						case 'MyApp/data_pengguna':
							include "admin/pengguna/data_pengguna.php";
							break;
						case 'MyApp/add_pengguna':
							include "admin/pengguna/add_pengguna.php";
							break;
						case 'MyApp/add_pengguna_baru':
							include "admin/pengguna/add_pengguna_baru.php";
							break;
						case 'MyApp/edit_pengguna':
							include "admin/pengguna/edit_pengguna.php";
							break;
						case 'MyApp/del_pengguna':
							include "admin/pengguna/del_pengguna.php";
							break;
						case 'MyApp/data_pengunjung':
							include "admin/pengguna/data_pengunjung.php";
							break;
						case 'MyApp/data_profil':
							include "admin/pengguna/data_profil.php";
							break;

						// Penduduk
						case 'MyApp/data_penduduk':
							include "admin/penduduk/data_penduduk.php";
							break;
						case 'MyApp/add_penduduk':
							include "admin/penduduk/add_penduduk.php";
							break;
						case 'MyApp/edit_penduduk':
							include "admin/penduduk/edit_penduduk.php";
							break;
						case 'MyApp/del_penduduk':
							include "admin/penduduk/del_penduduk.php";
							break;
						case 'MyApp/import_penduduk':
							include "admin/penduduk/import_penduduk.php";
							break;
						case 'MyApp/print_penduduk':
							include "admin/penduduk/print_penduduk.php";
							break;

						// Anggota
						case 'MyApp/data_agt':
							include "admin/agt/data_agt.php";
							break;
						case 'MyApp/add_agt':
							include "admin/agt/add_agt.php";
							break;
						case 'MyApp/edit_agt':
							include "admin/agt/edit_agt.php";
							break;
						case 'MyApp/del_agt':
							include "admin/agt/del_agt.php";
							break;
						case 'MyApp/print_agt':
							include "admin/agt/print_agt.php";
							break;
						case 'MyApp/print_allagt':
							include "admin/agt/print_allagt.php";
							break;

						// Buku
						case 'MyApp/data_buku':
							include "admin/buku/data_buku.php";
							break;
						case 'MyApp/add_buku':
							include "admin/buku/add_buku.php";
							break;
						case 'MyApp/edit_buku':
							include "admin/buku/edit_buku.php";
							break;
						case 'MyApp/del_buku':
							include "admin/buku/del_buku.php";
							break;

						// Sirkulasi
						case 'data_sirkul':
							include "admin/sirkul/data_sirkul.php";
							break;
						case 'add_sirkul':
							include "admin/sirkul/add_sirkul.php";
							break;
						case 'panjang':
							include "admin/sirkul/panjang.php";
							break;
						case 'kembali':
							include "admin/sirkul/kembali.php";
							break;

						// Log
						case 'log_pinjam':
							include "admin/log/log_pinjam.php";
							break;
						case 'log_kembali':
							include "admin/log/log_kembali.php";
							break;

						// Laporan
						case 'laporan_sirkulasi':
							include "admin/laporan/laporan_sirkulasi.php";
							break;
						case 'MyApp/print_laporan':
							include "admin/laporan/print_laporan.php";
							break;

						default:
							echo "<center><h1>Halaman tidak ditemukan !</h1></center>";
							break;

						// Dokumen
						case 'MyApp/data_dokumen':
							include "admin/dokumen/data_dokumen.php";
							break;
						case 'MyApp/view_form_dokumen':
							include "admin/dokumen/view_form_dokumen.php";
							break;
						case 'MyApp/add_dokumen':
							include "admin/dokumen/add_dokumen.php";
							break;
						case 'MyApp/edit_dokumen':
							include "admin/dokumen/edit_dokumen.php";
							break;
						case 'MyApp/delete_dokumen':
							include "admin/dokumen/delete_dokumen.php";
							break;
						case 'MyApp/form_dokumen':
							include "admin/dokumen/form_dokumen.php";
							break;
						case 'MyApp/accept_dokumen':
							include "admin/dokumen/accept_dokumen.php";
							break;
						case 'MyApp/deny_dokumen':
							include "admin/dokumen/deny_dokumen.php";
							break;
						case 'MyApp/data_form_dokumen':
							include "admin/dokumen/data_form_dokumen.php";
							break;
						case 'MyApp/detail_form_dokumen':
							include "admin/dokumen/detail_form_dokumen.php";
							break;
						case 'MyApp/save_form_dokumen':
							include "admin/dokumen/save_form_dokumen.php";
							break;

						//rumah
						case 'MyApp/data_rumah':
							include "admin/rumah/data_rumah.php";
							break;
						case 'MyApp/deny_rumah':
							include "admin/rumah/deny_rumah.php";
							break;
						case 'MyApp/add_rumah':
							include "admin/rumah/add_rumah.php";
							break;
						case 'MyApp/delete_rumah':
							include "admin/rumah/delete_rumah.php";
							break;
						case 'MyApp/accept_rumah':
							include "admin/rumah/accept_rumah.php";
							break;
						case 'MyApp/edit_rumah':
							include "admin/rumah/edit_rumah.php";
							break;
						case 'MyApp/form_cetak_rumah':
							include "admin/rumah/form_cetak_rumah.php";
							break;
						case 'MyApp/pelayanan_cetak_rumah':
							include "admin/rumah/pelayanan_cetak_rumah.php";
							break;

						case 'MyApp/isi_pelayanan_cetak_rumah':
							include "admin/rumah/isi_pelayanan_cetak_rumah.php";
							break;

						case 'MyApp/cetak_laporan_rumah':
							include "admin/rumah/cetak_laporan_rumah.php";
							break;

						case 'MyApp/isikan_cetak_rumah':
							include "admin/rumah/isikan_cetak_rumah.php";
							break;

						case 'MyApp/generate_surat_rumah':
							include "admin/rumah/generate_surah_rumah.php";
							break;

						//mampu
						case 'MyApp/data_mampu':
							include "admin/mampu/data_mampu.php";
							break;
						case 'MyApp/deny_mampu':
							include "admin/mampu/deny_mampu.php";
							break;
						case 'MyApp/add_mampu':
							include "admin/mampu/add_mampu.php";
							break;
						case 'MyApp/delete_mampu':
							include "admin/mampu/delete_mampu.php";
							break;
						case 'MyApp/accept_mampu':
							include "admin/mampu/accept_mampu.php";
							break;
						case 'MyApp/edit_mampu':
							include "admin/mampu/edit_mampu.php";
							break;
						case 'MyApp/form_cetak_mampu':
							include "admin/mampu/form_cetak_mampu.php";
							break;
						case 'MyApp/pelayanan_cetak_mampu':
							include "admin/mampu/pelayanan_cetak_mampu.php";
							break;

						case 'MyApp/isi_pelayanan_cetak_mampu':
							include "admin/mampu/isi_pelayanan_cetak_mampu.php";
							break;

						case 'MyApp/cetak_laporan_mampu':
							include "admin/mampu/cetak_laporan_mampu.php";
							break;

						case 'MyApp/isikan_cetak_mampu':
							include "admin/mampu/isikan_cetak_mampu.php";
							break;

						case 'MyApp/generate_surat_mampu':
							include "admin/mampu/generate_surah_mampu.php";
							break;

						//belum nikah
						case 'MyApp/data_bnikah':
							include "admin/bnikah/data_bnikah.php";
							break;
						case 'MyApp/deny_bnikah':
							include "admin/bnikah/deny_bnikah.php";
							break;
						case 'MyApp/add_bnikah':
							include "admin/bnikah/add_bnikah.php";
							break;
						case 'MyApp/delete_benikah':
							include "admin/bnikah/delete_bnikah.php";
							break;
						case 'MyApp/accept_bnikah':
							include "admin/bnikah/accept_bnikah.php";
							break;
						case 'MyApp/edit_bnikah':
							include "admin/bnikah/edit_bnikah.php";
							break;
						case 'MyApp/form_cetak_bnikah':
							include "admin/bnikah/form_cetak_bnikah.php";
							break;
						case 'MyApp/pelayanan_cetak_bnikah':
							include "admin/bnikah/pelayanan_cetak_bnikah.php";
							break;
						case 'MyApp/isi_pelayanan_cetak_bnikah':
							include "admin/bnikah/isi_pelayanan_cetak_bnikah.php";
							break;

						case 'MyApp/cetak_laporan_bnikah':
							include "admin/bnikah/cetak_laporan_bnikah.php";
							break;

						case 'MyApp/isikan_cetak_bnikah':
							include "admin/bnikah/isikan_cetak_bnikah.php";
							break;
						case 'MyApp/generate_surat_bnikah':
							include "admin/bnikah/generate_surah_bnikah.php";
							break;

						//Kematian
						case 'MyApp/data_mati':
							include "admin/mati/data_mati.php";
							break;
						case 'MyApp/deny_mati':
							include "admin/mati/deny_mati.php";
							break;
						case 'MyApp/add_mati':
							include "admin/mati/add_mati.php";
							break;
						case 'MyApp/delete_mati':
							include "admin/mati/delete_mati.php";
							break;
						case 'MyApp/accept_mati':
							include "admin/mati/accept_mati.php";
							break;
						case 'MyApp/edit_mati':
							include "admin/mati/edit_mati.php";
							break;
						case 'MyApp/form_cetak_mati':
							include "admin/mati/form_cetak_mati.php";
							break;
						case 'MyApp/pelayanan_cetak_mati':
							include "admin/mati/pelayanan_cetak_mati.php";
							break;
						case 'MyApp/isi_pelayanan_cetak_mati':
							include "admin/mati/isi_pelayanan_cetak_mati.php";
							break;

						case 'MyApp/cetak_laporan_mati':
							include "admin/mati/cetak_laporan_mati.php";
							break;

						case 'MyApp/isikan_cetak_mati':
							include "admin/mati/isikan_cetak_mati.php";
							break;
						case 'MyApp/generate_surat_mati':
							include "admin/mati/generate_surah_mati.php";
							break;

						case 'MyApp/tolak_pelayanan':
							include "admin/tolak_pelayanan.php";
							break;

						// Survey
						case 'MyApp/data_survey':
							include "admin/survey/data_survey.php";
							break;
						case 'MyApp/survey_form':
							include "admin/survey/survey_form.php";
							break;

						case 'MyApp/setuju':
							include "admin/setuju/setuju.php";
							break;
						case 'MyApp/survey_proses':
							include "admin/survey/survey_proses.php";
							break;

						case 'MyApp/cetak_laporan_survey':
							include "admin/survey/cetak_laporan_survey.php";
							break;

						// Surat
						case 'MyApp/form_surat':
							include "admin/surat/form_surat.php";
							break;
						case 'MyApp/history_rumah':
							include "admin/surat/history_rumah.php";
							break;
						case 'MyApp/cetak_surat':
							include "admin/surat/cetak_surat.php";
							break;
						case 'MyApp/cetak_surat_rumah':
							include "admin/surat/cetak_surat_rumah.php";
							break;
						case 'MyApp/cetak_surat_mampu':
							include "admin/surat/cetak_surat_mampu.php";
							break;
						case 'MyApp/tb_surat_pernyataan':
							include "admin/surat/tb_surat_pernyataan.php";
							break;

						// Arsip Surat
						case 'MyApp/data_arsip_surat':
							include "admin/arsip/data_arsip_surat.php";
							break;
						case 'MyApp/add_arsip_surat':
							include "admin/arsip/add_arsip_surat.php";
							break;
						case 'MyApp/data_arsip_layanan':
							include "admin/arsip/data_arsip_layanan.php";
							break;
						case 'MyApp/del_arsip_layanan':
							include "admin/arsip/del_arsip_layanan.php";
							break;

						// Pengaduan
						case 'MyApp/data_pengaduan':
							include "admin/pengaduan/data_pengaduan.php";
							break;
						case 'MyApp/add_pengaduan':
							include "admin/pengaduan/add_pengaduan.php";
							break;
						case 'MyApp/proses_pengaduan':
							include "admin/pengaduan/proses_pengaduan.php";
							break;
						case 'MyApp/reply_pengaduan':
							include "admin/pengaduan/reply_pengaduan.php";
							break;
						case 'MyApp/del_pengaduan':
							include "admin/pengaduan/del_pengaduan.php";
							break;

						// Bansos
						case 'MyApp/data_bansos':
							include "admin/bansos/data_bansos.php";
							break;
						case 'MyApp/add_bansos':
							include "admin/bansos/add_bansos.php";
							break;

						// Kegiatan
						case 'MyApp/data_kegiatan':
							include "admin/kegiatan/data_kegiatan.php";
							break;
						case 'MyApp/add_kegiatan':
							include "admin/kegiatan/add_kegiatan.php";
							break;

						// Pengumuman
						case 'MyApp/data_pengumuman':
							include "admin/pengumuman/data_pengumuman.php";
							break;
						case 'MyApp/add_pengumuman':
							include "admin/pengumuman/add_pengumuman.php";
							break;

						// Log Sistem
						case 'MyApp/log_sistem':
							include "admin/log/log_sistem.php";
							break;

						// Laporan Sistem
						case 'MyApp/laporan_sistem':
							include "admin/laporan/laporan_sistem.php";
							break;
					}
				} else {
					// Default home
					if ($data_level == "Administrator") {
						include "home/admin.php";
					} elseif ($data_level == "Petugas") {
						include "home/petugas.php";
					} elseif ($data_level == "Lurah") {
						include "home/lurah.php";
					} elseif ($data_level == "Pemohon" || $data_level == "Pengunjung") {
						include "home/pemohon.php";
					}
				}
				?>
			</section>
		</div>
	</div>

	<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<script src="plugins/select2/select2.full.min.js"></script>
	<script src="plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
	<script src="dist/js/app.min.js"></script>
	<script src="dist/js/demo.js"></script>

	<script>
		$(function() {
			$("#example1").DataTable({
				columnDefs: [{
					"defaultContent": "-",
					"targets": "_all"
				}]
			});
		});
		$(function() {
			$(".select2").select2();
		});
	</script>
</body>

</html>