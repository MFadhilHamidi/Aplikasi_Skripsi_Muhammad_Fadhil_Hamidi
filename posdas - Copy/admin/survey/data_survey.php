<?php
// ============================================================
// ✅ SESSION & SECURITY
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ SAFE ABSOLUTE INCLUDE
include dirname(__DIR__, 2) . "/inc/koneksi.php";

// ✅ CHECK LOGIN
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='../../login.php';</script>";
    exit;
}

// ✅ ALLOWED ROLES
$level = $_SESSION['ses_level'];
if ($level !== 'Administrator' && $level !== 'Petugas' && $level !== 'Lurah') {
    echo "<script>alert('Akses ditolak!');window.location='../../index.php';</script>";
    exit;
}

// ============================================================
// ✅ DELETE / RESET HANDLERS (use GET -> matches del_pengguna style)
// ============================================================
if (isset($_GET['delete']) && $level === 'Administrator') {
    $id = intval($_GET['delete']);
    $sql_hapus = "DELETE FROM tb_survey WHERE id_survey = $id";
    $query_hapus = $koneksi->query($sql_hapus);

    if ($query_hapus) {
        echo "<script>
        Swal.fire({title: 'Hapus Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_survey';
            }
        })</script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Hapus Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_survey';
            }
        })</script>";
    }
    exit;
}

if (isset($_GET['reset_all']) && $level === 'Administrator') {
    // TRUNCATE is fine; alternative: DELETE FROM tb_survey
    $sql_reset = "TRUNCATE TABLE tb_survey";
    $query_reset = $koneksi->query($sql_reset);

    if ($query_reset) {
        echo "<script>
        Swal.fire({title: 'Hapus Semua Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_survey';
            }
        })</script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Hapus Semua Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_survey';
            }
        })</script>";
    }
    exit;
}

// ============================================================
// ✅ FILTER HANDLING
// ============================================================
$whereClause = "1=1";
$params = [];

if (!empty($_GET['filter_nama'])) {
    $filter_nama = "%" . $_GET['filter_nama'] . "%";
    $whereClause .= " AND nama LIKE ?";
    $params[] = $filter_nama;
}

if (!empty($_GET['filter_tanggal'])) {
    $filter_tanggal = $_GET['filter_tanggal'];
    $whereClause .= " AND DATE(tanggal) = ?";
    $params[] = $filter_tanggal;
}

$sql = "SELECT * FROM tb_survey WHERE $whereClause ORDER BY tanggal DESC";
$stmt = $koneksi->prepare($sql);
if ($params) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$total_survey = $result->num_rows;

// ============================================================
// ✅ COUNT FUNCTIONS
// ============================================================
function countResponse($koneksi, $kolom, $value)
{
    $stmt = $koneksi->prepare("SELECT COUNT(*) as jml FROM tb_survey WHERE $kolom = ?");
    $stmt->bind_param("s", $value);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res['jml'] ?? 0;
}

// ============================================================
// ✅ CHART DATA
// ============================================================
$pelayanan_labels = ['Belum Memiliki Rumah', 'Surat Kematian', 'Surat Tidak Mampu', 'Belum Nikah'];
$pelayanan_counts = array_map(fn($val) => countResponse($koneksi, 'pelayanan', $val), $pelayanan_labels);

$hasil_labels = ['Sesuai Harapan', 'Tidak Sesuai Harapan'];
$hasil_counts = array_map(fn($val) => countResponse($koneksi, 'hasil', $val), $hasil_labels);
?>

<!-- include SweetAlert2 if not already included in layout -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

<section class="content-header">
    <h1 style="color:black;">📊 Statistik Saran dan Kritik Pelayanan Publik</h1>
    <p>Menampilkan hasil saran dan kritik masyarakat terhadap pelayanan di <b>Kelurahan Alalak Selatan</b>.</p>
</section>

<section class="content">

    <!-- 🔎 Filter Form -->
    <div class="box box-default" style="padding:20px;margin-bottom:25px;">
        <form method="GET" action="">
            <input type="hidden" name="page" value="MyApp/data_survey">
            <div class="row">
                <div class="col-md-4 col-sm-12 mb-2">
                    <input type="text" name="filter_nama" class="form-control" placeholder="Cari berdasarkan nama..."
                        value="<?= htmlspecialchars($_GET['filter_nama'] ?? '') ?>">
                </div>
                <div class="col-md-3 col-sm-12 mb-2">
                    <input type="date" name="filter_tanggal" class="form-control"
                        value="<?= htmlspecialchars($_GET['filter_tanggal'] ?? '') ?>">
                </div>
                <div class="col-md-5 col-sm-12 mb-2">
                    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Filter</button>
                    <a href="index.php?page=MyApp/data_survey" class="btn btn-default"><i class="fa fa-refresh"></i> Reset</a>
                    <?php if ($level !== 'Lurah'): ?>
                    <a href="index.php?page=MyApp/cetak_laporan_survey" class="btn btn-info"><i class="fa fa-print"></i> Cetak Laporan</a>
                    <?php endif; ?>

                    <?php if ($level === 'Administrator'): ?>
                        <!-- use GET link (so it behaves like del_pengguna.php) and confirm via onclick -->
                        <a href="index.php?page=MyApp/data_survey&reset_all=1"
                            class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus semua data saran dan kritik? Tindakan ini tidak dapat dikembalikan.');">
                            <i class="fa fa-trash"></i> Hapus Semua
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- 📈 Statistik Ringkas -->
    <div class="row text-center" style="margin-bottom:30px; display: flex; flex-wrap: wrap;">
        <div class="col-sm-6" style="width: 20%; padding: 0 15px;">
            <div class="small-box bg-blue">
                <div class="inner">
                    <h3><?= $total_survey ?></h3>
                    <p>Total Saran dan Kritik</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="width: 20%; padding: 0 15px;">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?= $pelayanan_counts[0] ?></h3>
                    <p>Belum Memiliki Rumah</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="width: 20%; padding: 0 15px;">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?= $pelayanan_counts[1] ?></h3>
                    <p>Surat Kematian</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="width: 20%; padding: 0 15px;">
            <div class="small-box bg-red">
                <div class="inner">
                    <h3><?= $pelayanan_counts[2] ?></h3>
                    <p>Surat Tidak Mampu</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="width: 20%; padding: 0 15px;">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3><?= $pelayanan_counts[3] ?></h3>
                    <p>Belum Nikah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 Grafik Statistik -->
    <div class="box box-primary" style="padding:25px;">
        <h3 class="box-title" style="margin-bottom:20px;"><i class="fa fa-chart-bar"></i> Grafik Statistik Saran dan Kritik</h3>
        <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap;">
            <div class="col-md-5 col-sm-10 mb-4" style="max-width: 400px; margin: 0 auto;">
                <canvas id="chartPelayanan"></canvas>
            </div>
            <div class="col-md-5 col-sm-10 mb-4" style="max-width: 400px; margin: 0 auto;">
                <canvas id="chartHasil"></canvas>
            </div>
        </div>
    </div>

    <!-- 🧾 Data Table -->
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-list"></i> Data Detail Saran dan Kritik</h3>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color:#0073b7; color:white;">
                    <tr>
                        <th style="text-align:center;">No</th>
                        <th>Nama</th>
                        <th>Pelayanan</th>
                        <th>Hasil</th>
                        <th>Saran dan Kritik</th>
                        <th>Tanggal</th>
                        <?php if ($level === 'Administrator'): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_survey > 0): $no = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td align="center"><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['pelayanan']) ?></td>
                                <td><?= htmlspecialchars($row['hasil']) ?></td>
                                <td style="text-align: left;"><?= htmlspecialchars($row['saran']) ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                                <?php if ($level === 'Administrator'): ?>
                                    <td>
                                        <a href="index.php?page=MyApp/data_survey&delete=<?= intval($row['id_survey']) ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data saran dan kritik ini?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $level === 'Administrator' ? 10 : 9 ?>" align="center">Belum ada data saran dan kritik.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- 📊 Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartColors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1'];
    const createChart = (id, type, labels, data, title) => {
        new Chart(document.getElementById(id), {
            type,
            data: {
                labels,
                datasets: [{
                    label: title,
                    data,
                    backgroundColor: chartColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: title
                    }
                }
            }
        });
    };
    createChart('chartPelayanan', 'pie', <?= json_encode($pelayanan_labels) ?>, <?= json_encode($pelayanan_counts) ?>, 'Jenis Pelayanan');
    createChart('chartHasil', 'doughnut', <?= json_encode($hasil_labels) ?>, <?= json_encode($hasil_counts) ?>, 'Hasil Pelayanan');
</script>

<style>
    .content-header h1 {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .small-box {
        padding: 18px;
        color: white;
        border-radius: 8px;
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.25);
    }

    .table th,
    .table td {
        vertical-align: middle !important;
        border: 1px solid #ccc !important;
        text-align: center;
        font-size: 14px;
    }

    .table th {
        background-color: #0073b7 !important;
        color: white;
    }

    .box {
        border-radius: 10px !important;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .box-primary>.box-header {
        background-color: #0073b7;
        color: white;
    }
</style>