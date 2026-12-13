<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ✅ CHECK LOGIN
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='login.php';</script>";
    exit;
}

$level = $_SESSION['ses_level'];
$id_pengguna = $_SESSION['ses_id'];
$nama_pengguna = $_SESSION['ses_nama'];

// ✅ CREATE TABLE IF NOT EXISTS
$sql_create_table = "
CREATE TABLE IF NOT EXISTS tb_pengumuman (
    id_pengumuman INT(11) AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATETIME NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    id_pengguna INT(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$koneksi->query($sql_create_table);

// ✅ UPDATE TABLE SCHEMA IF COLUMN IS MISSING (Migration)
$check_col = $koneksi->query("SHOW COLUMNS FROM tb_pengumuman LIKE 'id_pengguna'");
if ($check_col && $check_col->num_rows == 0) {
    $koneksi->query("ALTER TABLE tb_pengumuman ADD COLUMN id_pengguna INT(11) NOT NULL AFTER penulis");
}

// ✅ HANDLE DELETE
if (isset($_GET['delete'])) {
    $id_delete = intval($_GET['delete']);
    $sql_delete = "DELETE FROM tb_pengumuman WHERE id_pengumuman = $id_delete";
    if ($koneksi->query($sql_delete)) {
        echo "<script>
            Swal.fire({title: 'Berhasil', text: 'Pengumuman telah dihapus.', icon: 'success'}).then(() => {
                window.location = '?page=MyApp/data_pengumuman';
            });
        </script>";
    }
}

// ✅ HANDLE SAVE (ADD / EDIT)
if (isset($_POST['Simpan'])) {
    $judul = $koneksi->real_escape_string($_POST['judul']);
    $isi = $koneksi->real_escape_string($_POST['isi']);
    $tanggal = date('Y-m-d H:i:s');
    
    if (!empty($_POST['id_pengumuman'])) {
        // Edit
        $id_edit = intval($_POST['id_pengumuman']);
        $sql_simpan = "UPDATE tb_pengumuman SET judul='$judul', isi='$isi' WHERE id_pengumuman=$id_edit";
    } else {
        // Tambah Baru
        $sql_simpan = "INSERT INTO tb_pengumuman (judul, isi, tanggal, penulis, id_pengguna) 
                       VALUES ('$judul', '$isi', '$tanggal', '$nama_pengguna', '$id_pengguna')";
    }

    if ($koneksi->query($sql_simpan)) {
        echo "<script>
            Swal.fire({title: 'Berhasil', text: 'Pengumuman telah disimpan.', icon: 'success'}).then(() => {
                window.location = '?page=MyApp/data_pengumuman';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({title: 'Gagal', text: 'Terjadi kesalahan sistem.', icon: 'error'});
        </script>";
    }
}

// ✅ HANDLE EDIT POPULATION
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = intval($_GET['edit']);
    $res_edit = $koneksi->query("SELECT * FROM tb_pengumuman WHERE id_pengumuman = $id_edit");
    $edit_data = $res_edit->fetch_assoc();
}

// ✅ FETCH ALL ANNOUNCEMENTS
$query = "SELECT * FROM tb_pengumuman ORDER BY id_pengumuman DESC";
$sql_pengumuman = $koneksi->query($query);
?>

<!-- Content Header (Page header) -->
<section class="content-header" style="margin-bottom: 20px;">
    <?php if(in_array($level, ['Lurah', 'Petugas', 'Pemohon'])): ?>
        <h1 style="color: black;">
            Pengumuman
        </h1>
    <?php else: ?>
        <h1 style="color: black;">
            Kelola Pengumuman
        </h1>
    <?php endif; ?>
</section>

<!-- Main content -->
<section class="content">

    <?php if(!in_array($level, ['Lurah', 'Petugas', 'Pemohon'])): ?>
    <!-- Form Section -->
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><?= isset($edit_data) ? 'Edit Pengumuman' : 'Tambah Pengumuman' ?></h3>
        </div>
        <!-- /.box-header -->
        <!-- form start -->
        <form role="form" method="POST" action="?page=MyApp/data_pengumuman">
            <div class="box-body">
                <?php if(isset($edit_data)): ?>
                    <input type="hidden" name="id_pengumuman" value="<?= $edit_data['id_pengumuman'] ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="judul">Judul</label>
                    <input type="text" class="form-control" name="judul" id="judul" placeholder="Masukkan judul pengumuman" required 
                           value="<?= isset($edit_data) ? htmlspecialchars($edit_data['judul']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="isi">Isi Pengumuman</label>
                    <textarea class="form-control" name="isi" id="isi" rows="6" placeholder="Masukkan isi pengumuman..." required><?= isset($edit_data) ? htmlspecialchars($edit_data['isi']) : '' ?></textarea>
                </div>
            </div>
            <!-- /.box-body -->

            <div class="box-footer">
                <button type="submit" name="Simpan" class="btn btn-primary">Simpan</button>
                <?php if(isset($edit_data)): ?>
                    <a href="?page=MyApp/data_pengumuman" class="btn btn-default">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Table Section -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Pengumuman</h3>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead style="background-color:#f9f9f9;">
                        <tr>
                            <th width="40" class="text-center">No</th>
                            <th width="150" class="text-center">Tanggal</th>
                            <th>Judul</th>
                            <th>Isi Pengumuman</th>
                            <th width="150">Penulis</th>
                            <?php if(!in_array($level, ['Lurah', 'Petugas', 'Pemohon'])): ?>
                            <th width="100" class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($sql_pengumuman->num_rows > 0) {
                            while($data = $sql_pengumuman->fetch_assoc()): 
                        ?>
                            <tr>
                                <td align="center"><?= $no++ ?></td>
                                <td align="center"><?= date('d-m-Y H:i', strtotime($data['tanggal'])) ?></td>
                                <td><b><?= htmlspecialchars($data['judul']) ?></b></td>
                                <td><?= htmlspecialchars(strlen($data['isi']) > 150 ? substr($data['isi'], 0, 150) . '...' : $data['isi']) ?></td>
                                <td><?= htmlspecialchars($data['penulis']) ?></td>
                                <?php if(!in_array($level, ['Lurah', 'Petugas', 'Pemohon'])): ?>
                                <td align="center">
                                    <a href="?page=MyApp/data_pengumuman&edit=<?= $data['id_pengumuman'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fa fa-pencil-square-o"></i>
                                    </a>
                                    <a href="?page=MyApp/data_pengumuman&delete=<?= $data['id_pengumuman'] ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah anda yakin ingin menghapus pengumuman ini?')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php 
                            endwhile; 
                        } else {
                            $colspan = in_array($level, ['Lurah', 'Petugas', 'Pemohon']) ? 5 : 6;
                            echo "<tr><td colspan='$colspan' align='center'>Belum ada pengumuman yang ditambahkan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>
