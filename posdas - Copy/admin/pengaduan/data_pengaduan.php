<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ Fetch Statistics or Data
// ============================================================
$query = "SELECT p.*, u.nama_pengguna 
          FROM tb_pengaduan p 
          LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id_pengguna 
          ORDER BY p.id_pengaduan DESC";
$sql_pengaduan = $koneksi->query($query);
?>

<style>
    .page-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .page-header-custom h2 {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 700;
        margin: 0;
        color: #333;
    }
    .main-box-custom {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 25px;
        border-top: 4px solid #3c8dbc;
    }
    .status-badge {
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: white;
    }
    .bg-selesai { background: #28a745; }
    .bg-proses { background: #f39c12; }
    .bg-pending { background: #00c0ef; }
    .bg-ditolak { background: #dd4b39; }

    .btn-action {
        border-radius: 6px;
        font-weight: 600;
        padding: 6px 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        transition: all 0.2s;
    }
    .btn-balas {
        background: #3c8dbc;
        color: white;
    }
    .btn-hapus {
        background: #dd4b39;
        color: white;
    }
    .btn-balas:hover, .btn-hapus:hover {
        opacity: 0.85;
        color: white;
    }
</style>

<div class="page-header-custom">
    <h2><i class="fa fa-comments"></i> Manajemen Pengaduan Masyarakat</h2>
</div>


<div class="main-box-custom">
    <div class="table-responsive">
        <table class="table table-bordered table-striped" id="example1">
            <thead style="background: #fdfdfd;">
                <tr>
                    <th width="40">No</th>
                    <th width="120">Tanggal</th>
                    <th>Pelapor</th>
                    <th>Subjek</th>
                    <th width="200">Status & Balasan</th>
                    <?php if ($data_level != 'Pemohon' && $data_level != 'Pengunjung' && $data_level != 'Lurah'): ?>
                    <th width="180">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($data = $sql_pengaduan->fetch_assoc()): 
                    $status_lower = strtolower($data['status']);
                    $status_class = 'bg-pending';
                    if ($status_lower == 'proses') $status_class = 'bg-proses';
                    if ($status_lower == 'diterima') $status_class = 'bg-selesai';
                    if ($status_lower == 'ditolak') $status_class = 'bg-ditolak';
                    
                    $tgl = date('d-m-Y', strtotime($data['tanggal']));
                ?>
                <tr>
                    <td align="center"><?= $no++ ?></td>
                    <td align="center"><?= $tgl ?></td>
                    <td><?= $data['nama_pengguna'] ?: 'Anonim' ?></td>
                    <td><b><?= htmlspecialchars($data['judul']) ?></b></td>
                    <td align="center">
                        <?php if (in_array(strtolower($data['status']), ['diterima', 'ditolak'])): ?>
                            <span class="status-badge <?= $status_class ?>">
                                <?= ucfirst($data['status']) ?>
                            </span>
                        <?php else: ?>
                            <span style="font-size: 12px; color: #777; font-style: italic;">Menunggu Tanggapan</span>
                        <?php endif; ?>
                        
                        <?php if (!empty($data['balasan'])): ?>
                        <div style="margin-top: 8px; font-size: 12px; color: #444; text-align: left; background: #fdfdfd; padding: 6px; border-radius: 4px; border: 1px solid #ddd;">
                            <strong>Balasan:</strong><br>
                            <?= nl2br(htmlspecialchars($data['balasan'])) ?>
                        </div>
                        <?php endif; ?>
                    </td>
                    <?php if ($data_level != 'Pemohon' && $data_level != 'Pengunjung' && $data_level != 'Lurah'): ?>
                    <td align="center">
                        <a href="?page=MyApp/reply_pengaduan&kode=<?= $data['id_pengaduan'] ?>" class="btn-action btn-balas" title="Balas / Update">
                            <i class="fa fa-reply"></i> Balas / Update
                        </a>
                        <a href="?page=MyApp/del_pengaduan&kode=<?= $data['id_pengaduan'] ?>" class="btn-action btn-hapus" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
