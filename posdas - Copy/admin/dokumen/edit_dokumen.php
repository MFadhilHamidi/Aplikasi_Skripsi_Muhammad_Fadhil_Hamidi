<?php
// ambil kode dari parameter URL
if (isset($_GET['kode'])) {
    $sql_cek = "SELECT * FROM tb_pengunjung WHERE id_pengunjung='" . $_GET['kode'] . "'";
    $query_cek = mysqli_query($koneksi, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<section class="content-header">
    <h1>Edit Dokumen</h1>
    <ol class="breadcrumb">
        <li>
            <a href="index.php"><i class="fa fa-home"></i> <b>E-Perpustakaan</b></a>
        </li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Form Edit Dokumen</h3>
                </div>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label>ID Dokumen</label>
                            <input type="text" name="id_pengunjung" class="form-control" value="<?php echo $data_cek['id_pengunjung']; ?>" readonly />
                        </div>

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $data_cek['nama']; ?>" required />
                        </div>

                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="no_telp" class="form-control" value="<?php echo $data_cek['no_telp']; ?>" required />
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-Laki" <?php if ($data_cek['jenis_kelamin'] == "Laki-Laki") echo "selected"; ?>>Laki-Laki</option>
                                <option value="Perempuan" <?php if ($data_cek['jenis_kelamin'] == "Perempuan") echo "selected"; ?>>Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Umur</label>
                            <input type="number" name="umur" class="form-control" value="<?php echo $data_cek['umur']; ?>" required />
                        </div>

                        <div class="form-group">
                            <label>Dokumen (PDF/JPG/DOCX)</label><br>
                            <?php if (!empty($data_cek['dokumen'])) { ?>
                                <p>
                                    File lama: <a href="uploads/<?php echo $data_cek['dokumen']; ?>" target="_blank"><?php echo $data_cek['dokumen']; ?></a>
                                </p>
                            <?php } ?>
                            <input type="file" name="dokumen" class="form-control">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah file</small>
                        </div>
                    </div>

                    <div class="box-footer">
                        <input type="submit" name="Ubah" value="Simpan Perubahan" class="btn btn-warning">
                        <a href="?page=MyApp/data_dokumen" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
if (isset($_POST['Ubah'])) {
    // jika ada file baru diupload
    if (!empty($_FILES['dokumen']['name'])) {
        $nama_file = $_FILES['dokumen']['name'];
        $tmp_file = $_FILES['dokumen']['tmp_name'];
        $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
        $allowed = array('pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx');

        if (in_array(strtolower($ext), $allowed)) {
            $lokasi = "uploads/" . $nama_file;
            move_uploaded_file($tmp_file, $lokasi);

            $sql_ubah = "UPDATE tb_pengunjung SET
                nama='" . $_POST['nama'] . "',
                no_telp='" . $_POST['no_telp'] . "',
                jenis_kelamin='" . $_POST['jenis_kelamin'] . "',
                umur='" . $_POST['umur'] . "',
                dokumen='" . $nama_file . "'
                WHERE id_pengunjung='" . $_POST['id_pengunjung'] . "'";
        } else {
            echo "<script>
            Swal.fire({title: 'Format file tidak diizinkan', text:'', icon:'error'});
            </script>";
            exit;
        }
    } else {
        // jika tidak upload file baru
        $sql_ubah = "UPDATE tb_pengunjung SET
            nama='" . $_POST['nama'] . "',
            no_telp='" . $_POST['no_telp'] . "',
            jenis_kelamin='" . $_POST['jenis_kelamin'] . "',
            umur='" . $_POST['umur'] . "'
            WHERE id_pengunjung='" . $_POST['id_pengunjung'] . "'";
    }

    $query_ubah = mysqli_query($koneksi, $sql_ubah);
    mysqli_close($koneksi);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({
            title: 'Update Berhasil',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_dokumen';
            }
        });
        </script>";
    } else {
        echo "<script>
        Swal.fire({
            title: 'Update Gagal',
            icon: 'error',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_dokumen';
            }
        });
        </script>";
    }
}
?>