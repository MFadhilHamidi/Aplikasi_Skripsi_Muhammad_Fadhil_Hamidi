<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// Cek login
if (!isset($_SESSION['ses_id']) || !isset($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login'); window.location='login.php';</script>";
    exit;
}

$level   = $_SESSION['ses_level'];
$id_user = $_SESSION['ses_id'];
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">
        DATA PERSYARATAN BELUM PERNAH NIKAH
    </h1>
    <ol class="breadcrumb">
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                <b>Kelurahan Alalak Selatan</b>
            </a>
        </li>
    </ol>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="?page=MyApp/add_dokumen" title="Tambah Data" class="btn btn-primary">
                <i class="glyphicon glyphicon-plus"></i> Tambah Data</a>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Dokumen</th>
                            <th>Nama</th>
                            <th>Saksi 1</th>
                            <th>Saksi 2</th>
                            <th>Surat RT</th>
                            <th>Fotocopy KTP</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        // Jika admin → lihat semua, jika pengunjung → lihat hanya data miliknya
                        if ($level == 'Administrator') {
                            $sql = $koneksi->query("SELECT * FROM tb_dokumen ORDER BY id_dokumen ASC");
                        } else {
                            $sql = $koneksi->query("SELECT * FROM tb_dokumen WHERE id_pengguna='$id_user' ORDER BY id_dokumen ASC");
                        }

                        $urut = 1;
                        while ($data = $sql->fetch_assoc()) {
                            $id_dokumen = "D" . str_pad($urut, 3, "0", STR_PAD_LEFT);
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $id_dokumen; ?></td>
                                <td><?= $data['Nama']; ?></td>
                                <td><?= $data['saksi_1']; ?></td>
                                <td><?= $data['saksi_2']; ?></td>

                                <td>
                                    <?php if (!empty($data['surat_rt'])) { ?>
                                        <a href="uploads/<?= $data['surat_rt']; ?>" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fa fa-file"></i> Lihat
                                        </a>
                                    <?php } else { ?>
                                        <span class='text-danger'>Belum ada</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if (!empty($data['fotocopy_ktp'])) { ?>
                                        <a href="uploads/<?= $data['fotocopy_ktp']; ?>" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fa fa-file"></i> Lihat
                                        </a>
                                    <?php } else { ?>
                                        <span class='text-danger'>Belum ada</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php
                                    if (!empty($data['file_acc'])) { ?>
                                        <a href="file_acc/<?= $data['file_acc']; ?>" target="_blank" class="btn btn-success btn-sm">
                                            <i class="fa fa-file"></i> Diterima
                                        </a>
                                    <?php } elseif ($data['status'] == 'Denied') { ?>
                                        <a href="admin/dokumen/delete_dokumen.php?id=<?= $data['id_dokumen']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
                                            <i class="fa fa-close"></i> Ditolak
                                        </a>
                                        <?php } else {
                                        if ($level == 'Administrator') { ?>
                                            <a href="?page=MyApp/accept_dokumen&kode=<?= $data['id_dokumen']; ?>"
                                                class="btn btn-primary btn-sm">
                                                <i class="fa fa-check"></i> Terima
                                            </a>
                                            <a href="?page=MyApp/deny_dokumen&kode=<?= $data['id_dokumen']; ?>"
                                                onclick="return confirm('Yakin menolak dokumen ini?')"
                                                class="btn btn-danger btn-sm">
                                                <i class="fa fa-times"></i> Tolak
                                            </a>
                                        <?php } else { ?>
                                            <span class='text-muted'>Menunggu verifikasi</span>
                                    <?php }
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php
                            $urut++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>