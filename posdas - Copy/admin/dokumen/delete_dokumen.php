<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../../inc/koneksi.php"; // pastikan path benar

if (isset($_GET['id'])) {  // <-- pakai 'id'
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM tb_dokumen WHERE id_dokumen='$id'";
    $query_delete = mysqli_query($koneksi, $sql_delete);

    if ($query_delete) {
        echo "<script>
            alert('Data berhasil dihapus!');
            window.location = '../../index.php?page=MyApp/data_dokumen';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.location = '../../index.php?page=MyApp/data_dokumen';
        </script>";
    }
}
