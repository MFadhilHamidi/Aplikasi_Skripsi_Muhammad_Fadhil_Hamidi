<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

$v_id = $_SESSION["ses_id"];
$v_nama = $_SESSION["ses_nama"];

// Safety check for ID
if (empty($v_id)) {
    echo "<div class='alert alert-danger'>Sesi telah berakhir. Silahkan login kembali.</div>";
    exit;
}

// 1. Total Pengajuan
$sql_rumah_total = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_rumah WHERE id_pengguna = '$v_id'");
$sql_mampu_total = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_mampu WHERE id_pengguna = '$v_id'");
$sql_bnikah_total = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_bnikah WHERE id_pengguna = '$v_id'");
$sql_mati_total = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_mati WHERE id_pengguna = '$v_id'");

$res_rumah = $sql_rumah_total ? $sql_rumah_total->fetch_assoc() : ['total' => 0];
$res_mampu = $sql_mampu_total ? $sql_mampu_total->fetch_assoc() : ['total' => 0];
$res_bnikah = $sql_bnikah_total ? $sql_bnikah_total->fetch_assoc() : ['total' => 0];
$res_mati = $sql_mati_total ? $sql_mati_total->fetch_assoc() : ['total' => 0];

$count_rumah = $res_rumah['total'] ?? 0;
$count_mampu = $res_mampu['total'] ?? 0;
$count_bnikah = $res_bnikah['total'] ?? 0;
$count_mati = $res_mati['total'] ?? 0;

$total_pengajuan = $count_rumah + $count_mampu + $count_bnikah + $count_mati;

// 2. Status Terakhir
$sql_status_latest = $koneksi->query("
    SELECT status FROM (
        SELECT status, id_rumah as id FROM tb_data_rumah WHERE id_pengguna = '$v_id'
        UNION ALL
        SELECT status, 0 as id FROM tb_data_mampu WHERE id_pengguna = '$v_id'
        UNION ALL
        SELECT status, 0 as id FROM tb_data_bnikah WHERE id_pengguna = '$v_id'
        UNION ALL
        SELECT status, 0 as id FROM tb_data_mati WHERE id_pengguna = '$v_id'
    ) as combined_status ORDER BY id DESC LIMIT 1
");

$latest_status_data = $sql_status_latest ? $sql_status_latest->fetch_assoc() : null;
$status_terakhir = $latest_status_data ? $latest_status_data['status'] : "Belum ada pengajuan";

// 3. Total Selesai
$sql_selesai_rumah = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_rumah WHERE id_pengguna = '$v_id' AND (status = 'accepted' OR status = 'pelayanan_cetak')");
$sql_selesai_mampu = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_mampu WHERE id_pengguna = '$v_id' AND (status = 'accepted' OR status = 'pelayanan_cetak')");
$sql_selesai_bnikah = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_bnikah WHERE id_pengguna = '$v_id' AND (status = 'accepted' OR status = 'pelayanan_cetak')");
$sql_selesai_mati = $koneksi->query("SELECT COUNT(*) as total FROM tb_data_mati WHERE id_pengguna = '$v_id' AND (status = 'accepted' OR status = 'pelayanan_cetak')");

$sel_rumah = $sql_selesai_rumah ? $sql_selesai_rumah->fetch_assoc() : ['total' => 0];
$sel_mampu = $sql_selesai_mampu ? $sql_selesai_mampu->fetch_assoc() : ['total' => 0];
$sel_bnikah = $sql_selesai_bnikah ? $sql_selesai_bnikah->fetch_assoc() : ['total' => 0];
$sel_mati = $sql_selesai_mati ? $sql_selesai_mati->fetch_assoc() : ['total' => 0];

$selesai_rumah = $sel_rumah['total'] ?? 0;
$selesai_mampu = $sel_mampu['total'] ?? 0;
$selesai_bnikah = $sel_bnikah['total'] ?? 0;
$selesai_mati = $sel_mati['total'] ?? 0;

$total_selesai = $selesai_rumah + $selesai_mampu + $selesai_bnikah + $selesai_mati;

// 4. Pengaduan Stats
$sql_p_diterima = $koneksi->query("SELECT COUNT(*) as total FROM tb_pengaduan WHERE id_pengguna = '$v_id' AND status = 'diterima'");
$sql_p_ditolak = $koneksi->query("SELECT COUNT(*) as total FROM tb_pengaduan WHERE id_pengguna = '$v_id' AND status = 'ditolak'");

$cp_diterima = $sql_p_diterima ? $sql_p_diterima->fetch_assoc() : ['total' => 0];
$cp_ditolak = $sql_p_ditolak ? $sql_p_ditolak->fetch_assoc() : ['total' => 0];

$count_p_diterima = $cp_diterima['total'] ?? 0;
$count_p_ditolak = $cp_ditolak['total'] ?? 0;

// 5. Recent Announcements
$sql_announcements = $koneksi->query("SELECT * FROM tb_pengumuman ORDER BY tanggal DESC LIMIT 3");

?>

<style>
    :root {
        --primary-blue: #0084ff;
        --primary-green: #00a65a;
        --primary-yellow: #f39c12;
        --primary-red: #dd4b39;
        --dark-bg: #2c3e50;
        --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    .dashboard-header {
        background: var(--glass-bg);
        border: 1px solid #ddd;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: var(--card-shadow);
        text-align: center;
    }

    .dashboard-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #333;
    }

    .dashboard-header p {
        margin-top: 10px;
        color: #666;
        line-height: 1.6;
    }

    .stat-card {
        border-radius: 12px;
        padding: 20px;
        color: white;
        margin-bottom: 20px;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card .icon {
        position: absolute;
        right: 15px;
        top: 15px;
        font-size: 50px;
        opacity: 0.2;
    }

    .stat-card .value {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-card .label {
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        display: block;
        margin-bottom: 10px;
    }

    .bg-blue-gradient { background: linear-gradient(135deg, #00c6ff, #0072ff); }
    .bg-dark-gradient { background: linear-gradient(135deg, #434343, #000000); }
    .bg-green-gradient { background: linear-gradient(135deg, #00b09b, #96c93d); }

    .quick-access-title {
        font-size: 22px;
        font-weight: 700;
        margin: 30px 0 20px;
        display: flex;
        align-items: center;
    }

    .quick-access-title i {
        margin-right: 10px;
        color: var(--primary-blue);
    }

    .access-card {
        background: white;
        border-radius: 12px;
        border-left: 5px solid transparent;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        box-shadow: var(--card-shadow);
    }

    .access-card:hover {
        transform: scale(1.02);
    }

    .access-card .header {
        padding: 10px 15px;
        font-weight: 700;
        color: white;
        border-radius: 7px 7px 0 0;
        font-size: 14px;
        display: flex;
        align-items: center;
    }

    .access-card .header i { margin-right: 8px; }

    .access-card .body {
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-rumah { border-left-color: var(--primary-blue); }
    .card-rumah .header { background-color: var(--primary-blue); }
    .card-sktm { border-left-color: var(--primary-yellow); }
    .card-sktm .header { background-color: var(--primary-yellow); }
    .card-nikah { border-left-color: var(--primary-green); }
    .card-nikah .header { background-color: var(--primary-green); }
    .card-mati { border-left-color: #00bcd4; }
    .card-mati .header { background-color: #00bcd4; }

    .announcement-card, .complaint-card {
        background: white;
        border-radius: 15px;
        box-shadow: var(--card-shadow);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-title-custom {
        padding: 15px 20px;
        background: var(--primary-blue);
        color: white;
        border-radius: 15px 15px 0 0;
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .announcement-list { padding: 15px; }
    .announcement-item {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }
    .announcement-item:last-child { border-bottom: none; }
    .announcement-item .title { font-weight: 700; color: #333; }
    .announcement-item .date { font-size: 12px; color: #999; }

    .complaint-status-row {
        padding: 15px;
        flex-grow: 1;
    }

    .complaint-bar {
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        color: white;
        font-weight: 700;
        transition: transform 0.2s;
    }

    .complaint-bar:hover { transform: scale(1.01); }
    .complaint-bar .icon-box {
        width: 35px;
        height: 35px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 15px;
        font-size: 18px;
    }

    .btn-pengaduan-baru {
        display: block;
        width: 90%;
        margin: 10px auto 20px;
        background-color: #00a65a;
        color: white;
        text-align: center;
        padding: 12px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-pengaduan-baru:hover {
        background-color: #008d4c;
        color: white;
    }
</style>

<!-- Content Header -->
<section class="content">
    <div class="container-fluid">
        
        <!-- Header Section -->
        <div class="dashboard-header" id="header_greeting">
            <h1>Selamat datang, <?php echo $v_nama; ?></h1>
            <p>Website ini dirancang untuk memudahkan proses pelayanan dokumen di Kantor Kelurahan Alalak Selatan. Melalui layanan ini, Anda dapat mengajukan permohonan, memantau status, serta memperoleh informasi terkait berkas secara lebih cepat dan efisien.</p>
        </div>



        <!-- Quick Access Section -->
        <div class="quick-access-title">
            <i class="fa fa-rocket"></i> Menu Akses Cepat
        </div>

        <div class="row">
            <!-- Rumah -->
            <div class="col-md-3 col-sm-6">
                <div class="access-card card-rumah">
                    <a href="?page=MyApp/data_rumah" style="text-decoration: none; color: inherit;">
                        <div class="header"><i class="fa fa-home"></i> Surat Rumah</div>
                        <div class="body">
                            <div>
                                <div style="font-size: 18px; font-weight: 700; color: #333;">Rumah</div>
                                <div style="font-size: 12px; color: #777;">Total: <?php echo $count_rumah; ?></div>
                            </div>
                            <div style="font-size: 12px; color: var(--primary-green); font-weight: bold;">Selesai: <?php echo $selesai_rumah; ?></div>
                        </div>
                    </a>
                </div>
            </div>
            <!-- SKTM -->
            <div class="col-md-3 col-sm-6">
                <div class="access-card card-sktm">
                    <a href="?page=MyApp/data_mampu" style="text-decoration: none; color: inherit;">
                        <div class="header"><i class="fa fa-file-text-o"></i> Surat SKTM</div>
                        <div class="body">
                            <div>
                                <div style="font-size: 18px; font-weight: 700; color: #333;">SKTM</div>
                                <div style="font-size: 12px; color: #777;">Total: <?php echo $count_mampu; ?></div>
                            </div>
                            <div style="font-size: 12px; color: var(--primary-green); font-weight: bold;">Selesai: <?php echo $selesai_mampu; ?></div>
                        </div>
                    </a>
                </div>
            </div>
            <!-- Nikah -->
            <div class="col-md-3 col-sm-6">
                <div class="access-card card-nikah">
                    <a href="?page=MyApp/data_bnikah" style="text-decoration: none; color: inherit;">
                        <div class="header"><i class="fa fa-heart"></i> Surat Belum Nikah</div>
                        <div class="body">
                            <div>
                                <div style="font-size: 18px; font-weight: 700; color: #333;">Nikah</div>
                                <div style="font-size: 12px; color: #777;">Total: <?php echo $count_bnikah; ?></div>
                            </div>
                            <div style="font-size: 12px; color: var(--primary-green); font-weight: bold;">Selesai: <?php echo $selesai_bnikah; ?></div>
                        </div>
                    </a>
                </div>
            </div>
            <!-- Kematian -->
            <div class="col-md-3 col-sm-6">
                <div class="access-card card-mati">
                    <a href="?page=MyApp/data_mati" style="text-decoration: none; color: inherit;">
                        <div class="header"><i class="fa fa-file-archive-o"></i> Surat Kematian</div>
                        <div class="body">
                            <div>
                                <div style="font-size: 18px; font-weight: 700; color: #333;">Kematian</div>
                                <div style="font-size: 12px; color: #777;">Total: <?php echo $count_mati; ?></div>
                            </div>
                            <div style="font-size: 12px; color: var(--primary-green); font-weight: bold;">Selesai: <?php echo $selesai_mati; ?></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="row" style="margin-top: 20px;">
            <!-- Announcements -->
            <div class="col-md-7">
                <div class="announcement-card">
                    <div class="card-title-custom">
                        <span><i class="fa fa-bullhorn"></i> Pengumuman Terbaru</span>
                        <a href="?page=MyApp/data_pengumuman" style="color: white; font-size: 12px; text-decoration: underline;">Lihat Semua</a>
                    </div>
                    <div class="announcement-list">
                        <?php if ($sql_announcements && $sql_announcements->num_rows > 0): ?>
                            <?php while ($row = $sql_announcements->fetch_assoc()): ?>
                                <div class="announcement-item">
                                    <div class="title"><?php echo $row['judul']; ?></div>
                                    <div class="date"><i class="fa fa-calendar"></i> <?php echo date('d M Y', strtotime($row['tanggal'])); ?></div>
                                    <div style="font-size: 13px; color: #666; margin-top: 5px;">
                                        <?php echo substr(strip_tags($row['isi']), 0, 100); ?>...
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center" style="padding: 20px; color: #999;">
                                <i class="fa fa-info-circle fa-2x"></i><br>Belum ada pengumuman
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Complaint Status -->
            <div class="col-md-5">
                <div class="complaint-card">
                    <div class="card-title-custom" style="background: #333;">
                        <span><i class="fa fa-comments"></i> Status Pengaduan</span>
                    </div>
                    <div class="complaint-status-row">
                        <div class="complaint-bar" style="background-color: var(--primary-green);">
                            <div class="icon-box"><i class="fa fa-check"></i></div>
                            <div style="flex-grow:1;">Diterima</div>
                            <div style="font-size: 20px;"><?php echo $count_p_diterima; ?></div>
                        </div>
                        <div class="complaint-bar" style="background-color: var(--primary-red);">
                            <div class="icon-box"><i class="fa fa-times"></i></div>
                            <div style="flex-grow:1;">Ditolak</div>
                            <div style="font-size: 20px;"><?php echo $count_p_ditolak; ?></div>
                        </div>
                    </div>
                    <a href="?page=MyApp/add_pengaduan" class="btn-pengaduan-baru">Kirim Pengaduan Baru</a>
                </div>
            </div>
        </div>

    </div>
</section>