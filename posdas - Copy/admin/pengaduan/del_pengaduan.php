<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (isset($_GET['kode'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['kode']);
    
    // Optional: Delete photo if exists
    $cek = $koneksi->query("SELECT foto FROM tb_pengaduan WHERE id_pengaduan='$id'");
    $data_cek = $cek->fetch_assoc();
    if ($data_cek['foto']) {
        @unlink("uploads/pengaduan/" . $data_cek['foto']);
    }

    $sql_hapus = "DELETE FROM tb_pengaduan WHERE id_pengaduan='$id'";
    $query_hapus = mysqli_query($koneksi, $sql_hapus);

    if ($query_hapus) {
        echo "<script>
            Swal.fire({title: 'Hapus Berhasil', icon: 'success', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengaduan'; }})
        </script>";
    } else {
        echo "<script>Swal.fire('Hapus Gagal', 'Silahkan coba lagi.', 'error');</script>";
    }
}
?>
