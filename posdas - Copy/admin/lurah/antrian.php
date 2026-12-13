<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (!isset($_SESSION['ses_id']) || $_SESSION['ses_level'] !== 'Administrator') {
    echo "<script>alert('Anda tidak memiliki akses Lurah/Administrator!');window.location='index.php';</script>";
    exit;
}

// Fetch all verified data from the 4 tables
$sql = "
    SELECT 'mampu' AS jenis, 'SKTM' AS label, id_mampu AS id, pemohon, status 
    FROM tb_data_mampu WHERE status='verified'
    UNION
    SELECT 'rumah' AS jenis, 'Rumah' AS label, id_rumah AS id, pemohon, status 
    FROM tb_data_rumah WHERE status='verified'
    UNION
    SELECT 'bnikah' AS jenis, 'Belum Nikah' AS label, id_bnikah AS id, pemohon, status 
    FROM tb_data_bnikah WHERE status='verified'
    UNION
    SELECT 'mati' AS jenis, 'Kematian' AS label, id_mati AS id, pemohon, status 
    FROM tb_data_mati WHERE status='verified'
";

$result = $koneksi->query($sql);
?>
<section class="content-header">
    <h1 style="text-align:center; color:black; margin-bottom: 20px;">
        Antrean Persetujuan Lurah
    </h1>
</section>

<section class="content">
    <style>
        .table-box-custom { background: #fff; border-top: 3px solid #00c0ef; box-shadow: 0 1px 1px rgba(0,0,0,0.1); border-radius: 3px; padding: 15px; }
        .action-btn-v {
            width: 32px; height: 32px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; color: white; border: none; font-size: 14px; transition: all 0.2s; margin: 0 2px; text-decoration: none;
        }
        .btn-v-approve { background: #3c8dbc; }
        .btn-v-reject { background: #dd4b39; }
        .action-btn-v:hover { opacity: 0.8; color: white; transform: translateY(-2px); }
        .status-pill { display: inline-block; padding: 5px 15px; border-radius: 15px; font-size: 12px; font-weight: bold; color: white; }
        .pill-verified { background: #00c0ef; box-shadow: 0 3px 8px rgba(0, 192, 239, 0.3); }
        .label-badge { display: inline-block; padding: 5px 10px; background: #eee; border-radius: 4px; font-weight: bold; font-size: 12px; color: #555; }
    </style>

    <div class="row">
        <div class="col-xs-12">
            <div class="table-box-custom">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-list"></i> Daftar Berkas Menunggu Finalisasi</h3>
                </div>
                <div class="box-body table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Layanan</th>
                                <th>Nama Pemohon</th>
                                <th>Jenis Surat</th>
                                <th>Status</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php $no = 1; while ($data = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($data['id']); ?></td>
                                    <td><b><?= htmlspecialchars($data['pemohon']); ?></b></td>
                                    <td><span class="label-badge"><?= $data['label']; ?></span></td>
                                    <td>
                                        <span class="status-pill pill-verified">Menunggu Lurah</span>
                                    </td>
                                    <td align="center">
                                        <a href="?page=MyApp/form_cetak_<?= $data['jenis']; ?>&id=<?= $data['id']; ?>" class="action-btn-v btn-v-approve" title="Setujui (Finalisasi Lurah)">
                                            <i class="fa fa-check"></i>
                                        </a>
                                        <a href="admin/<?= $data['jenis']; ?>/deny_<?= $data['jenis']; ?>.php?id=<?= $data['id']; ?>" class="action-btn-v btn-v-reject" title="Tolak" onclick="return confirm('Tolak data ini?')">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Tidak ada berkas yang menunggu persetujuan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
