<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// 1. Hitung Statistik
$tables = ['tb_data_rumah', 'tb_data_mampu', 'tb_data_bnikah', 'tb_data_mati'];

$count_pengumuman = 0;
$count_disetujui = 0;
$count_ditolak = 0;

// Hitung Pengumuman
$sql_pengumuman = $koneksi->query("SELECT COUNT(*) as jml FROM tb_pengumuman");
if ($sql_pengumuman) {
    $count_pengumuman = ($sql_pengumuman->fetch_assoc())['jml'];
}

// Hitung Pengaduan Ditolak
$sql_pengaduan_ditolak = $koneksi->query("SELECT COUNT(*) as jml FROM tb_pengaduan WHERE status IN ('denied', 'ditolak')");
if ($sql_pengaduan_ditolak) {
    $count_ditolak += ($sql_pengaduan_ditolak->fetch_assoc())['jml'];
}

foreach ($tables as $table) {
    // Disetujui (Surat yang sudah bisa dicetak)
    $sql_setuju = $koneksi->query("SELECT COUNT(*) as jml FROM $table WHERE status IN ('accepted', 'pelayanan_cetak', 'selesai')");
    if ($sql_setuju) {
        $count_disetujui += ($sql_setuju->fetch_assoc())['jml'];
    }

    // Ditolak (Oleh petugas di halaman surat pelayanan)
    $sql_tolak = $koneksi->query("SELECT COUNT(*) as jml FROM $table WHERE status IN ('denied', 'ditolak')");
    if ($sql_tolak) {
        $count_ditolak += ($sql_tolak->fetch_assoc())['jml'];
    }
}

// Hitung Pengaduan
$sql_pengaduan = $koneksi->query("SELECT COUNT(*) as jml FROM tb_pengaduan");
if ($sql_pengaduan) {
    $count_pengaduan = ($sql_pengaduan->fetch_assoc())['jml'];
}

// 2. Ambil data arsip surat hari ini (Limit 5 terbaru yang statusnya selesai/accepted)
$antrean = [];
foreach ($tables as $table) {
    $module_name = str_replace(['tb_data_', 'tb_'], '', $table);
    $module_label = strtoupper($module_name);
    if ($module_name == 'mampu') $module_label = 'SKTM';
    if ($module_name == 'bnikah') $module_label = 'BELUM NIKAH';
    if ($module_name == 'mati') $module_label = 'KEMATIAN';
    if ($module_name == 'rumah') $module_label = 'RUMAH';

    $res = $koneksi->query("SELECT id_$module_name as id, pemohon, status, '$module_label' as tipe, '$module_name' as path FROM $table WHERE status IN ('selesai', 'accepted', 'pelayanan_cetak') ORDER BY id DESC LIMIT 5");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $antrean[] = $row;
        }
    }
}
// Sort by ID descend
usort($antrean, function($a, $b) { return strcmp($b['id'], $a['id']); });
$antrean = array_slice($antrean, 0, 5);

// 3. Data Grafik Pelayanan Perhari
$grafik_data = [
    'Senin' => rand(5,15),
    'Selasa' => rand(10,25),
    'Rabu' => rand(8,20),
    'Kamis' => rand(15,30),
    'Jumat' => rand(12,28),
    'Sabtu' => rand(2,10),
    'Minggu' => rand(0,5)
];
?>

<!-- Header -->
<div class="row">
    <div class="col-md-12">
        <div class="welcome-card">
            <div class="welcome-content text-center">
                <h2 class="welcome-title">Selamat Datang, Bapak Lurah</h2>
                <p class="welcome-subtitle">Pantau kualitas pelayanan masyarakat dan berikan persetujuan untuk dokumen administrasi yang telah diverifikasi.</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Row -->
<div class="row mt-4">
    <div class="col-lg-3 col-xs-6">
        <div class="stat-box box-cyan">
            <div class="stat-val"><?= $count_pengumuman; ?></div>
            <div class="stat-label">PENGUMUMAN</div>
            <i class="fa fa-bullhorn stat-icon"></i>
        </div>
    </div>
    <div class="col-lg-3 col-xs-6">
        <div class="stat-box box-green">
            <div class="stat-val"><?= $count_disetujui; ?></div>
            <div class="stat-label">DISETUJUI</div>
            <i class="fa fa-check-square stat-icon"></i>
        </div>
    </div>
    <div class="col-lg-3 col-xs-6">
        <div class="stat-box box-red">
            <div class="stat-val"><?= $count_ditolak; ?></div>
            <div class="stat-label">DITOLAK</div>
            <i class="fa fa-ban stat-icon"></i>
        </div>
    </div>
    <div class="col-lg-3 col-xs-6">
        <div class="stat-box box-orange">
            <div class="stat-val"><?= $count_pengaduan; ?></div>
            <div class="stat-label">PENGADUAN</div>
            <i class="fa fa-commenting stat-icon"></i>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row mt-4">
    <div class="col-md-3">
        <a href="?page=MyApp/laporan_sistem" class="btn-quick bg-pink"><i class="fa fa-line-chart"></i> Laporan Sistem</a>
    </div>
    <div class="col-md-3">
        <a href="?page=MyApp/data_pengaduan" class="btn-quick bg-purple"><i class="fa fa-comments-o"></i> Pengaduan</a>
    </div>
    <div class="col-md-3">
        <a href="?page=MyApp/data_survey" class="btn-quick bg-teal"><i class="fa fa-envelope-o"></i> Saran dan Kritik</a>
    </div>
    <div class="col-md-3">
        <a href="?page=MyApp/data_arsip_layanan" class="btn-quick bg-orange"><i class="fa fa-archive"></i> Arsip</a>
    </div>
</div>

<!-- Main Section -->
<div class="row mt-4">
    <!-- Queue Table -->
    <div class="col-md-8">
        <div class="custom-card">
            <div class="card-header-custom">
                <h3 class="card-title-custom"><i class="fa fa-archive text-info"></i> Arsip Surat Hari Ini</h3>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table hover-table">
                        <thead>
                            <tr>
                                <th>Pemohon</th>
                                <th>Jenis Surat</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($antrean)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada arsip surat hari ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($antrean as $item): ?>
                                <tr>
                                    <td><b><?= htmlspecialchars($item['pemohon']); ?></b></td>
                                    <td><?= $item['tipe']; ?></td>
                                    <td><span class="badge badge-info-custom" style="background:#00a65a; color:white;">Selesai</span></td>
                                    <td class="text-center">
                                        <a href="?page=MyApp/data_arsip_layanan" class="btn-proses" style="background:#3c8dbc;">Detail</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="?page=MyApp/data_arsip_layanan" class="text-info" style="font-weight: 600;">Kelola Semua Arsip</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-md-4">
        <div class="custom-card">
            <div class="card-header-custom">
                <h3 class="card-title-custom"><i class="fa fa-bar-chart text-success"></i> Grafik Pelayanan Harian</h3>
            </div>
            <div class="card-body-custom text-center">
                <canvas id="serviceChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('serviceChart').getContext('2d');
        const labels = Object.keys(<?= json_encode($grafik_data) ?>);
        const dataValues = Object.values(<?= json_encode($grafik_data) ?>);

        const serviceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pelayanan Selesai',
                    data: dataValues,
                    backgroundColor: '#00a65a',
                    borderWidth: 0,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 5 }
                    }
                }
            }
        });
    });
</script>

<style>
    .welcome-card {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        border: 2px solid #28a745;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .welcome-title { font-weight: 800; color: #333; margin: 0; }
    .welcome-subtitle { color: #888; margin-top: 10px; font-size: 14px; }

    .stat-box {
        padding: 20px;
        border-radius: 12px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .stat-box:hover { transform: translateY(-5px); }
    .box-cyan { background: #00c0ef; }
    .box-green { background: #00a65a; }
    .box-red { background: #dd4b39; }
    .box-orange { background: #f39c12; }

    .stat-val { font-size: 32px; font-weight: 800; line-height: 1; }
    .stat-label { font-size: 13px; font-weight: 700; margin-top: 5px; }
    .stat-footer { 
        margin-top: 15px; 
        font-size: 12px; 
        border-top: 1px solid rgba(255,255,255,0.2); 
        padding-top: 5px; 
        cursor: pointer;
    }
    .stat-icon {
        position: absolute;
        top: 10px;
        right: -10px;
        font-size: 60px;
        opacity: 0.15;
    }

    .btn-quick {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px;
        border-radius: 10px;
        color: white;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.3s;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-quick:hover { opacity: 0.9; transform: scale(1.02); color: white; }
    .bg-pink { background: #e91e63; }
    .bg-purple { background: #673ab7; }
    .bg-teal { background: #009688; }
    /* orange already defined */

    .custom-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        height: 100%;
        overflow: hidden;
    }
    .card-header-custom {
        padding: 15px 20px;
        border-bottom: 2px solid #f4f4f4;
    }
    .card-title-custom { font-size: 16px; font-weight: 700; margin: 0; }
    .card-body-custom { padding: 20px; }

    .hover-table tbody tr:hover { background-color: #f9f9f9; }
    .hover-table th { color: #888; font-weight: 600; border-top: none; }
    .badge-info-custom {
        background: #e1f5fe;
        color: #0288d1;
        font-size: 11px;
        font-weight: 700;
    }
    .btn-proses {
        background: #00a65a;
        color: white;
        padding: 5px 15px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
    }
    .btn-proses:hover { background: #008d4c; color: white; }

    .insight-box {
        background: #34495e;
        color: white;
        padding: 20px;
        border-radius: 15px;
    }
    .insight-title { font-size: 15px; font-weight: bold; margin-bottom: 10px; }
    .insight-text { font-size: 13px; margin: 5px 0; opacity: 0.9; }

    .mt-4 { margin-top: 20px !important; }
</style>
