<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ✅ CHECK LOGIN & AKSES (HANYA PETUGAS & ADMINISTRATOR)
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='login.php';</script>";
    exit;
}

$level = $_SESSION['ses_level'];
if ($level !== "Petugas" && $level !== "Administrator") {
    echo "<script>alert('Akses Ditolak! Hanya Petugas dan Administrator yang dapat mengakses halaman ini.');window.location='index.php';</script>";
    exit;
}

// ✅ CREATE TABLE IF NOT EXISTS
$sql_create_table = "
CREATE TABLE IF NOT EXISTS tb_laporan_qr (
    id_qr INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_laporan VARCHAR(255) NOT NULL,
    url_laporan VARCHAR(255) NOT NULL,
    file_qr VARCHAR(255) NOT NULL,
    tanggal DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$koneksi->query($sql_create_table);

$qr_dir = 'uploads_barcode/';
if (!is_dir($qr_dir)) {
    mkdir($qr_dir, 0777, true);
}

// Opsi Laporan
$opsi_laporan = [
    'Laporan Data Penduduk' => 'admin/laporan/cetak_laporan_penduduk.php',
    'Laporan Pelayanan Surat' => 'admin/laporan/cetak_laporan_surat.php',
    'Laporan Pengaduan' => 'admin/laporan/cetak_laporan_pengaduan.php',
    'Statistik & Grafik' => 'admin/laporan/cetak_statistik.php',
    'Laporan Survey' => 'admin/laporan/cetak_laporan_survey.php',
    'Laporan Arsip Surat' => 'admin/laporan/cetak_laporan_arsip.php',
    'Log Aktivitas Sistem' => 'admin/laporan/cetak_laporan_log.php',
    'Laporan Bantuan Sosial' => 'admin/laporan/cetak_laporan_bansos.php',
    'Laporan Kegiatan' => 'admin/laporan/cetak_laporan_kegiatan.php'
];

// ✅ HANDLE UPLOAD (Petugas / Admin)
if (isset($_POST['Simpan'])) {
    $nama_laporan = $_POST['nama_laporan'];
    $url_laporan = $opsi_laporan[$nama_laporan] ?? '';
    
    if ($url_laporan == '') {
        echo "<script>Swal.fire({title: 'Gagal', text: 'Pilihan laporan tidak valid.', icon: 'error'});</script>";
    } else {
        if (isset($_FILES['file_qr']['name']) && $_FILES['file_qr']['name'] != '') {
            $nama_file = $_FILES['file_qr']['name'];
            $tmp_file = $_FILES['file_qr']['tmp_name'];
            
            $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            $ext_allowed = array('png', 'jpg', 'jpeg');
            
            if (in_array($ext, $ext_allowed)) {
                $new_file_name = 'qr_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $qr_file_path = $qr_dir . $new_file_name;
                
                if (move_uploaded_file($tmp_file, $qr_file_path)) {
                    $tanggal = date('Y-m-d H:i:s');
                    $sql_insert = "INSERT INTO tb_laporan_qr (nama_laporan, url_laporan, file_qr, tanggal) VALUES ('$nama_laporan', '$url_laporan', '$qr_file_path', '$tanggal')";
                    if ($koneksi->query($sql_insert)) {
                        echo "<script>
                            Swal.fire({title: 'Berhasil', text: 'QR Code untuk $nama_laporan berhasil ditambahkan.', icon: 'success'}).then(() => {
                                window.location = '?page=MyApp/setuju';
                            });
                        </script>";
                    } else {
                        echo "<script>Swal.fire({title: 'Gagal', text: 'Gagal menyimpan ke database.', icon: 'error'});</script>";
                    }
                } else {
                    echo "<script>Swal.fire({title: 'Gagal', text: 'Gagal menyimpan file.', icon: 'error'});</script>";
                }
            } else {
                echo "<script>Swal.fire({title: 'Gagal', text: 'Hanya file gambar (PNG/JPG) yang diperbolehkan.', icon: 'error'});</script>";
            }
        } else {
            echo "<script>Swal.fire({title: 'Gagal', text: 'Pilih file gambar terlebih dahulu.', icon: 'error'});</script>";
        }
    }
}

// ✅ HANDLE HAPUS (Hanya Administrator)
if (isset($_GET['hapus']) && $level == 'Administrator') {
    $id_hapus = (int)$_GET['hapus'];
    $cek = $koneksi->query("SELECT * FROM tb_laporan_qr WHERE id_qr='$id_hapus'");
    if ($cek->num_rows > 0) {
        $data_hapus = $cek->fetch_assoc();
        if (file_exists($data_hapus['file_qr'])) {
            unlink($data_hapus['file_qr']);
        }
        $koneksi->query("DELETE FROM tb_laporan_qr WHERE id_qr='$id_hapus'");
        echo "<script>
            Swal.fire({title: 'Berhasil', text: 'Data Laporan beserta QR Code berhasil dihapus.', icon: 'success'}).then(() => {
                window.location = '?page=MyApp/setuju';
            });
        </script>";
    }
}

// Ambil data laporan
$query_laporan = $koneksi->query("SELECT * FROM tb_laporan_qr ORDER BY id_qr DESC");
?>

<section class="content-header" style="margin-bottom: 20px;">
    <h1 style="color: black;">
        Pengaturan Cetak Laporan QR Code
    </h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Buat Cetakan Laporan dengan QR Code</h3>
        </div>
        <form role="form" method="POST" action="?page=MyApp/setuju" enctype="multipart/form-data">
            <div class="box-body">
                <div class="alert alert-info">
                    Pilih laporan dari daftar di bawah, dan unggah QR Code. Sistem akan merekamnya ke dalam tabel sehingga Anda dapat langsung mencetaknya nanti dengan QR Code tersebut.
                </div>
                
                <div class="form-group">
                    <label>Pilih Jenis Laporan</label>
                    <select name="nama_laporan" class="form-control" required>
                        <option value="">-- Pilih Laporan --</option>
                        <?php foreach($opsi_laporan as $nama => $url): ?>
                            <option value="<?= $nama ?>"><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="file_qr">Pilih File QR Code (PNG/JPG)</label>
                    <input type="file" class="form-control" name="file_qr" id="file_qr" accept=".png, .jpg, .jpeg" required>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="Simpan" class="btn btn-primary"><i class="fa fa-save"></i> Tambahkan Laporan</button>
            </div>
        </form>
    </div>

    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Hasil Laporan dengan QR Code</h3>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead style="background-color:#f9f9f9;">
                        <tr>
                            <th width="40" class="text-center">No</th>
                            <th>Tanggal Dibuat</th>
                            <th>Jenis Laporan</th>
                            <th class="text-center">QR Code</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($query_laporan->num_rows > 0) {
                            while($data = $query_laporan->fetch_assoc()): 
                        ?>
                            <tr>
                                <td align="center"><?= $no++ ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($data['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($data['nama_laporan']) ?></td>
                                <td align="center">
                                    <a href="<?= $data['file_qr'] ?>" target="_blank">
                                        <img src="<?= $data['file_qr'] ?>" style="width:50px; border:1px solid #ddd; border-radius:4px;">
                                    </a>
                                </td>
                                <td align="center">
                                    <a href="<?= $data['url_laporan'] ?>?qr_id=<?= $data['id_qr'] ?>" target="_blank" class="btn btn-success btn-sm">
                                        <i class="fa fa-print"></i> Cetak
                                    </a>
                                    <?php if ($level == 'Administrator'): ?>
                                    <a href="?page=MyApp/setuju&hapus=<?= $data['id_qr'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus laporan ini?');">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php 
                            endwhile; 
                        } else {
                            echo "<tr><td colspan='5' align='center'>Belum ada laporan dengan QR Code yang dibuat.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
