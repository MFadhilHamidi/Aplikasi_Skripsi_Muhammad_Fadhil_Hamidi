<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$level = $_SESSION['ses_level'];
?>
<style>
    /* Modern UI Styles for Archive */
    .v-header {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
        color: #333;
        margin-top: 10px;
    }
    .v-header i { font-size: 30px; color: #8a6d3b; }
    .v-header h3 { font-weight: 700; margin: 0; text-transform: uppercase; letter-spacing: 1px; color: #444; border-bottom: 3px solid #f39c12; padding-bottom: 5px; }

    .table-container-v {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 25px;
        border-top: 5px solid #f39c12;
    }
    .badge-id {
        background: #f0f0f0;
        padding: 5px 12px;
        border-radius: 6px;
        font-family: 'Courier New', Courier, monospace;
        font-weight: 700;
        font-size: 12px;
        color: #555;
    }
    .status-pill {
        display: inline-block;
        padding: 8px 18px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
        color: white;
        text-transform: capitalize;
    }
    .pill-waiting { background: #f39c12; box-shadow: 0 3px 8px rgba(243, 156, 18, 0.3); }
    .pill-ready { background: #00c0ef; box-shadow: 0 3px 8px rgba(0, 192, 239, 0.3); }
    .pill-done { background: #00a65a; box-shadow: 0 3px 8px rgba(0, 166, 90, 0.3); }
    .pill-denied { background: #dd4b39; box-shadow: 0 3px 8px rgba(221, 75, 57, 0.3); }

    .action-btn-v {
        width: 32px; height: 32px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; color: white; border: none; font-size: 14px; transition: all 0.2s; margin: 0 2px;
    }
    .btn-v-view { background: #3c8dbc; }
    .btn-v-reject { background: #dd4b39; }
    .btn-v-print { background: #00a65a; }
    .action-btn-v:hover { opacity: 0.8; color: white; transform: translateY(-2px); }
</style>

<!-- Main content -->
<section class="content">
    <div class="v-header">
        <i class="fa fa-archive"></i>
        <h3>ARSIP SURAT KELURAHAN</h3>
    </div>

    <div class="table-container-v">
        <div class="table-responsive">
            <table id="example1" class="table table-bordered table-striped" style="width: 100%;">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th>No</th>
                        <th>ID Surat</th>
                        <th>Jenis Pelayanan</th>
                        <th>Nama Pemohon</th>
                        <th>Status Terakhir</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query gabungan untuk mengambil semua data pelayanan beserta tipe layanannya
                    $sql = "
                        SELECT id_rumah AS id_surat, 'Belum Memiliki Rumah' AS jenis_pelayanan, 'rumah' AS type_layanan, pemohon AS nama_pemohon, status AS status_terakhir 
                        FROM tb_data_rumah WHERE status = 'selesai'
                        UNION ALL
                        SELECT id_mampu AS id_surat, 'Tidak Mampu' AS jenis_pelayanan, 'mampu' AS type_layanan, pemohon AS nama_pemohon, status AS status_terakhir 
                        FROM tb_data_mampu WHERE status = 'selesai'
                        UNION ALL
                        SELECT id_bnikah AS id_surat, 'Belum Pernah Nikah' AS jenis_pelayanan, 'bnikah' AS type_layanan, pemohon AS nama_pemohon, status AS status_terakhir 
                        FROM tb_data_bnikah WHERE status = 'selesai'
                        UNION ALL
                        SELECT id_mati AS id_surat, 'Kematian' AS jenis_pelayanan, 'mati' AS type_layanan, pemohon AS nama_pemohon, status AS status_terakhir 
                        FROM tb_data_mati WHERE status = 'selesai'
                        ORDER BY id_surat DESC
                    ";
                    
                    $query = mysqli_query($koneksi, $sql);
                    while ($data = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
                        $status = $data['status_terakhir'];
                        $type = $data['type_layanan'];
                        $id_surat = $data['id_surat'];
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><span class="badge-id"><?php echo $id_surat; ?></span></td>
                        <td><strong><?php echo $data['jenis_pelayanan']; ?></strong></td>
                        <td><?php echo $data['nama_pemohon']; ?></td>
                        <td>
                            <?php 
                            if ($status == 'pelayanan_cetak' || $status == 'accepted') {
                                echo "<span class='status-pill pill-ready'><i class='fa fa-print'></i> Siap Cetak</span>";
                            } elseif ($status == 'denied') {
                                echo "<span class='status-pill pill-denied'><i class='fa fa-times'></i> Ditolak</span>";
                            } elseif ($status == 'verified') {
                                echo "<span class='status-pill' style='background-color: #39cccc;'><i class='fa fa-check'></i> Menunggu Persetujuan Lurah</span>";
                            } elseif ($status == 'selesai') {
                                echo "<span class='status-pill pill-done'><i class='fa fa-archive'></i> Diarsipkan</span>";
                            } else {
                                echo "<span class='status-pill pill-waiting'><i class='fa fa-clock-o'></i> Proses</span>";
                            }
                            ?>
                        </td>
                        <td align="center">
                            <?php if ($level !== 'Lurah'): ?>
                                <a href="?page=MyApp/form_cetak_<?php echo $type; ?>&id=<?php echo $id_surat; ?>&print=true" class="action-btn-v btn-v-print" title="Cetak Surat"><i class="fa fa-print"></i></a>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:12px;"><i class="fa fa-eye"></i> Hanya Lihat</span>
                            <?php endif; ?>

                            <?php if ($level == 'Administrator'): ?>
                            <a href="?page=MyApp/del_arsip_layanan&kode=<?php echo $id_surat; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data arsip ini?')" class="action-btn-v btn-v-reject" title="Hapus"><i class="fa fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
