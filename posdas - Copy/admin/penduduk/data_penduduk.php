<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ Filtering Logic
// ============================================================
$filter_rt = $_GET['rt'] ?? '';
$filter_rw = $_GET['rw'] ?? '';
$search    = $_GET['search'] ?? '';

$query = "SELECT * FROM tb_penduduk WHERE 1=1";

if (!empty($filter_rt)) {
    $query .= " AND rt = '" . $koneksi->real_escape_string($filter_rt) . "'";
}
if (!empty($filter_rw)) {
    $query .= " AND rw = '" . $koneksi->real_escape_string($filter_rw) . "'";
}
if (!empty($search)) {
    $query .= " AND (nama_pengguna LIKE '%" . $koneksi->real_escape_string($search) . "%' OR nik LIKE '%" . $koneksi->real_escape_string($search) . "%')";
}

$query .= " ORDER BY id_penduduk DESC";
$sql_penduduk = $koneksi->query($query);

// Get unique RTs and RWs for filters
$rt_list = $koneksi->query("SELECT DISTINCT rt FROM tb_penduduk ORDER BY rt ASC");
$rw_list = $koneksi->query("SELECT DISTINCT rw FROM tb_penduduk ORDER BY rw ASC");
?>

<style>
    .page-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .page-header-custom h2 {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        margin: 0;
    }
    .breadcrumb-custom {
        font-size: 13px;
        color: #777;
    }
    .main-box-custom {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 20px;
        border-top: 4px solid #3c8dbc;
    }
    .filter-box {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 25px;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }
    .filter-group {
        flex: 1;
        min-width: 200px;
    }
    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
        color: #555;
    }
    .filter-control {
        width: 100%;
        height: 38px;
        border-radius: 6px;
        border: 1px solid #ddd;
        padding: 0 10px;
    }
    .btn-cari {
        background: #00c0ef;
        color: white;
        height: 38px;
        border-radius: 6px;
        padding: 0 25px;
        font-weight: 600;
        border: none;
    }
    .btn-header {
        border-radius: 6px;
        font-weight: 600;
        padding: 8px 15px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-badge {
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
        color: white;
    }


    .action-btns {
        display: flex;
        gap: 5px;
        justify-content: center;
    }
    .btn-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        color: white;
        border: none;
    }
</style>

<div class="page-header-custom">
    <h2><i class="fa fa-users"></i> Manajemen Data Penduduk</h2>
    <div class="breadcrumb-custom">
        <i class="fa fa-home"></i> Kelurahan Alalak Selatan
    </div>
</div>

<div class="main-box-custom">
    <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
        <div style="display: flex; gap: 10px;">
            <?php if (isset($_SESSION['ses_level']) && ($_SESSION['ses_level'] == 'Administrator' || $_SESSION['ses_level'] == 'Petugas')): ?>
            <a href="?page=MyApp/add_penduduk" class="btn btn-primary btn-header"><i class="fa fa-plus-circle"></i> Tambah Penduduk</a>
            <?php endif; ?>
        </div>
        <?php if (isset($_SESSION['ses_level']) && $_SESSION['ses_level'] !== 'Lurah'): ?>
        <a href="?page=MyApp/print_penduduk" class="btn btn-default btn-header" style="border: 1px solid #ddd;"><i class="fa fa-print"></i> Laporan</a>
        <?php endif; ?>
    </div>

    <form method="GET" action="index.php">
        <input type="hidden" name="page" value="MyApp/data_penduduk">
        <div class="filter-box">
            <div class="filter-group">
                <label>Filter RT</label>
                <select name="rt" class="filter-control">
                    <option value="">Semua RT</option>
                    <?php while($rt = $rt_list->fetch_assoc()): ?>
                        <option value="<?= $rt['rt'] ?>" <?= $filter_rt == $rt['rt'] ? 'selected' : '' ?>>RT <?= $rt['rt'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Filter RW</label>
                <select name="rw" class="filter-control">
                    <option value="">Semua RW</option>
                    <?php while($rw = $rw_list->fetch_assoc()): ?>
                        <option value="<?= $rw['rw'] ?>" <?= $filter_rw == $rw['rw'] ? 'selected' : '' ?>>RW <?= $rw['rw'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group" style="flex: 2;">
                <label>Pencarian Nama/NIK</label>
                <input type="text" name="search" class="filter-control" placeholder="Cari..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn-cari">Cari</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped" id="example1">
            <thead style="background: #fdfdfd;">
                <tr>
                    <th width="50">No</th>
                    <th>NIK</th>
                    <th>No KK</th>
                    <th>Nama Lengkap</th>
                    <th width="50">L/P</th>
                    <th>Tempat, Tgl Lahir</th>
                    <th>Alamat</th>
                    <th>Agama</th>
                    <th>Pekerjaan</th>
                    <th>Status Kawin</th>
                    <th>No WA</th>
                    <th>Email</th>
                    <th>RT/RW</th>

                    <?php if (isset($_SESSION['ses_level']) && ($_SESSION['ses_level'] == 'Administrator' || $_SESSION['ses_level'] == 'Petugas')): ?>
                    <th width="100">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($data = $sql_penduduk->fetch_assoc()): 
                    $jk = ($data['jenis_kelamin'] == 'Laki-laki') ? 'L' : 'P';
                ?>
                <tr>
                    <td align="center"><?= $no++ ?></td>
                    <td><?= $data['nik'] ?></td>
                    <td><?= $data['no_kk'] ?></td>
                    <td><b><?= $data['nama_pengguna'] ?? $data['nama'] ?? '' ?></b></td>
                    <td align="center"><?= $jk ?></td>
                    <td><?= $data['tempat_lahir'] ?>, <?= $data['tgl_lahir'] ?></td>
                    <td><?= $data['alamat'] ?></td>
                    <td><?= $data['agama'] ?></td>
                    <td><?= $data['pekerjaan'] ?></td>
                    <td><?= $data['status_perkawinan'] ?></td>
                    <td><?= $data['no_wa'] ?></td>
                    <td><?= $data['email'] ?></td>
                    <td align="center"><?= $data['rt'] ?>/<?= $data['rw'] ?></td>

                    <?php if (isset($_SESSION['ses_level']) && ($_SESSION['ses_level'] == 'Administrator' || $_SESSION['ses_level'] == 'Petugas')): ?>
                    <td>
                        <div class="action-btns">
                            <a href="?page=MyApp/edit_penduduk&kode=<?= $data['id_penduduk'] ?>" class="btn-icon bg-green" title="Edit">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="?page=MyApp/del_penduduk&kode=<?= $data['id_penduduk'] ?>" class="btn-icon bg-red" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
