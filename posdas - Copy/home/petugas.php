<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ Fetch Statistics
// ============================================================

// 1. Total Penduduk (Actual Residents)
$sql = $koneksi->query("SELECT COUNT(id_penduduk) AS total FROM tb_penduduk");
$total_penduduk = ($sql->fetch_assoc())['total'] ?? 0;

// 2. Total Pengajuan (Sum of all service tables)
$cnt_rumah  = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_rumah")->fetch_assoc())['c'];
$cnt_mampu  = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_mampu")->fetch_assoc())['c'];
$cnt_bnikah = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_bnikah")->fetch_assoc())['c'];
$cnt_mati   = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_mati")->fetch_assoc())['c'];
$total_pengajuan = $cnt_rumah + $cnt_mampu + $cnt_bnikah + $cnt_mati;

// 3. Surat Diproses (Status: accepted, pelayanan_pending, pelayanan_cetak)
$proc_rumah  = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_rumah WHERE status = 'pending'")->fetch_assoc())['c'];
$proc_mampu  = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_mampu WHERE status = 'pending'")->fetch_assoc())['c'];
$proc_bnikah = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_bnikah WHERE status = 'pending'")->fetch_assoc())['c'];
$proc_mati   = ($koneksi->query("SELECT COUNT(*) as c FROM tb_data_mati WHERE status = 'pending'")->fetch_assoc())['c'];
$proc_pengaduan = ($koneksi->query("SELECT COUNT(*) as c FROM tb_pengaduan WHERE status = 'pending'")->fetch_assoc())['c'];
$surat_diproses = $proc_rumah + $proc_mampu + $proc_bnikah + $proc_mati + $proc_pengaduan;

// 4. Total Pengaduan
$sql = $koneksi->query("SELECT COUNT(*) AS total FROM tb_pengaduan");
$total_pengaduan = ($sql->fetch_assoc())['total'] ?? 0;

// ============================================================
// ✅ Latest Transactions (Union Limit 5)
// ============================================================
$latest_sql = "
    (SELECT pemohon, 'Rumah' as jenis, id_rumah as ref, status, '1' as sort_tag FROM tb_data_rumah WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1))
    UNION
    (SELECT pemohon, 'SKTM' as jenis, id_mampu as ref, status, '2' as sort_tag FROM tb_data_mampu WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1))
    UNION
    (SELECT pemohon, 'Nikah' as jenis, id_bnikah as ref, status, '3' as sort_tag FROM tb_data_bnikah WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1))
    UNION
    (SELECT pemohon, 'Kematian' as jenis, id_mati as ref, status, '4' as sort_tag FROM tb_data_mati WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1))
    ORDER BY ref DESC LIMIT 5
";
$latest_query = $koneksi->query($latest_sql);

// ============================================================
// ✅ Chart Data (Dummy/Simulated Trends for Visuals)
// ============================================================
$months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"];
$chart_data = [12, 19, 15, 25, 22, 8]; // Simulated based on image
?>

<!-- Custom Dashboard Styles -->
<style>
    .welcome-box {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        border: 1px solid #eee;
    }

    .welcome-box h2 {
        font-weight: 700;
        color: #333;
        margin-top: 0;
    }

    .welcome-box p {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
        max-width: 900px;
        margin: 10px auto 0;
    }

    .stat-card {
        border-radius: 10px;
        color: white;
        padding: 20px;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        transition: transform 0.3s;
        min-height: 130px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card .inner h3 {
        font-size: 38px;
        font-weight: 700;
        margin: 0;
    }

    .stat-card .inner p {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }

    .stat-card .footer {
        background: rgba(0, 0, 0, 0.1);
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 8px 15px;
        font-size: 13px;
    }

    .stat-card .icon-bg {
        position: absolute;
        right: 15px;
        top: 20px;
        font-size: 60px;
        opacity: 0.2;
    }

    /* Action Buttons */
    .btn-action {
        border-radius: 12px;
        padding: 25px 15px;
        text-align: center;
        color: white;
        font-weight: 600;
        margin-bottom: 20px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        display: block;
        text-decoration: none !important;
    }

    .btn-action:hover {
        opacity: 0.9;
        transform: scale(1.02);
        color: white;
    }

    .btn-action i {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
    }

    /* Table & Chart Container */
    .dashboard-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border-top: 3px solid #3c8dbc;
        padding: 15px;
        margin-bottom: 25px;
        height: 100%;
    }

    .card-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .bg-pelayanan_cetak { background: #f39c12; color: white; }
    .bg-pending { background: #dd4b39; color: white; }
    .bg-accepted { background: #00a65a; color: white; }

</style>

<div class="welcome-box">
    <h2>Selamat datang, <?= $_SESSION['ses_nama'] ?></h2>
    <p>Anda berada pada bagian Petugas/Operator. Melalui halaman ini, Anda dapat melakukan pemeriksaan berkas yang diajukan pemohon, memverifikasi kelengkapan dokumen, meneruskan berkas ke pejabat terkait, serta mencetak dokumen yang telah selesai diproses melalui sistem POSDAS.</p>
</div>

<div class="row">
    <!-- Stats Row -->
    <div class="col-md-3">
        <div class="stat-card bg-aqua" style="padding-bottom: 30px;">
            <div class="inner">
                <h3><?= $total_penduduk ?></h3>
                <p>Total Penduduk</p>
            </div>
            <div class="icon-bg"><i class="fa fa-users"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-green" style="padding-bottom: 30px;">
            <div class="inner">
                <h3><?= $total_pengajuan ?></h3>
                <p>Total Pengajuan</p>
            </div>
            <div class="icon-bg"><i class="fa fa-file-text"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-yellow" style="padding-bottom: 30px;">
            <div class="inner">
                <h3><?= $surat_diproses ?></h3>
                <p>Surat Diproses</p>
            </div>
            <div class="icon-bg"><i class="fa fa-refresh"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-red" style="padding-bottom: 30px;">
            <div class="inner">
                <h3><?= $total_pengaduan ?></h3>
                <p>Pengaduan</p>
            </div>
            <div class="icon-bg"><i class="fa fa-comments"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Action Grid -->
    <div class="col-md-3">
        <a href="?page=MyApp/data_penduduk" class="btn-action" style="background: #605ca8;">
            <i class="fa fa-users"></i> Data Penduduk
        </a>
    </div>
    <div class="col-md-3">
        <a href="?page=MyApp/data_rumah" class="btn-action" style="background: #3c8dbc;">
            <i class="fa fa-folder-open"></i> Persetujuan Pelayanan
        </a>
    </div>
    <div class="col-md-3">
        <a href="?page=MyApp/data_pengaduan" class="btn-action" style="background: #d81b60;">
            <i class="fa fa-bullhorn"></i> Pengaduan Masyarakat
        </a>
    </div>
    <div class="col-md-3">
        <a href="?page=MyApp/data_rumah" class="btn-action" style="background: #39cccc;">
            <i class="fa fa-archive"></i> Arsip & Laporan
        </a>
    </div>
</div>

<div class="row">
    <!-- Latest table -->
    <div class="col-md-7">
        <div class="dashboard-card">
            <div class="card-title">
                <i class="fa fa-clock-o text-blue"></i> Pengajuan Pengunjung Terbaru
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pemohon</th>
                            <th>Jenis Surat</th>
                            <th>ID/Ref</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1;
                        while($row = $latest_query->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?= $i++ ?>.</td>
                            <td><b><?= $row['pemohon'] ?></b></td>
                            <td><?= $row['jenis'] ?></td>
                            <td><span class="text-danger"><?= $row['ref'] ?></span></td>
                            <td>
                                <span class="status-badge bg-<?= $row['status'] ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-md-5">
        <div class="dashboard-card">
            <div class="card-title">
                <i class="fa fa-line-chart text-green"></i> Tren Pelayanan Per Bulan
            </div>
            <div style="height: 250px;">
                <canvas id="serviceTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('serviceTrendChart').getContext('2d');
        
        // Gradient fill
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(60, 141, 188, 0.4)');
        gradient.addColorStop(1, 'rgba(60, 141, 188, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [{
                    label: 'Jumlah Pelayanan',
                    data: <?= json_encode($chart_data) ?>,
                    backgroundColor: gradient,
                    borderColor: '#3c8dbc',
                    borderWidth: 3,
                    pointBackgroundColor: '#3c8dbc',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f4f4f4'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>

</script>