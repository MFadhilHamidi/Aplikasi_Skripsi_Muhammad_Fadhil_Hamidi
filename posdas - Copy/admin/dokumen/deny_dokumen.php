<?php
if (isset($_GET['kode'])) {
    $id = $_GET['kode'];

    // update status jadi denied
    $sql_update = "UPDATE tb_dokumen SET status='denied' WHERE id_dokumen='$id'";
    $query_update = mysqli_query($koneksi, $sql_update);

    if ($query_update) {
        echo "<script>
            alert('Dokumen berhasil ditolak!');
            window.location='index.php?page=MyApp/data_dokumen';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menolak dokumen!');
            window.location='index.php?page=MyApp/data_dokumen';
        </script>";
    }
}
