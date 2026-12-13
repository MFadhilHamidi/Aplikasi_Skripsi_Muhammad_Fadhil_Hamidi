<?php
include "inc/koneksi.php";

if (isset($_GET['kode'])) {
    $id = $_GET['kode'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama_file = $_FILES['file_acc']['name'];
        $tmp_file  = $_FILES['file_acc']['tmp_name'];
        $folder    = "uploads/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_baru = "ACC_MAMPU_" . $id . "_" . time() . "_" . $nama_file;
        move_uploaded_file($tmp_file, $folder . $nama_baru);

        $sql_update = "UPDATE tb_data_mampu 
                        SET status='accepted', file_acc='$nama_baru' 
                        WHERE id_mampu='$id'";
        $query_update = mysqli_query($koneksi, $sql_update);

        if ($query_update) {
            kirim_notif_wa($koneksi, 'tb_data_mampu', 'id_mampu', $id);
            kirim_notif_telegram($koneksi, 'tb_data_mampu', 'id_mampu', $id);
            echo "<script>
                alert('File berhasil diupload dan data mampu diterima!');
                window.location = 'index.php?page=MyApp/data_mampu';
            </script>";
        }
    }
?>
    <section class="content">
        <div class="box box-primary">
            <div class="box-header">
                <h3>Upload File Persetujuan Mampu</h3>
            </div>
            <div class="box-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Pilih File (PDF)</label>
                        <input type="file" name="file_acc" class="form-control" accept="application/pdf" required>
                    </div>
                    <button type="submit" class="btn btn-success">Upload & Simpan</button>
                </form>
            </div>
        </div>
    </section>
<?php } ?>
