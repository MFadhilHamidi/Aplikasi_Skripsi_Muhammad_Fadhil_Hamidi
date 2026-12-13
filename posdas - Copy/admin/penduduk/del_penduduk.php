<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

if (isset($_GET['kode'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['kode']);
    
    // Get nik to delete from tb_pengguna
    $sql_cek = "SELECT nik FROM tb_penduduk WHERE id_penduduk='$id'";
    $query_cek = mysqli_query($koneksi, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
    $nik = $data_cek['nik'];

    $sql_hapus = "DELETE FROM tb_penduduk WHERE id_penduduk='$id'";
    $query_hapus = mysqli_query($koneksi, $sql_hapus);

    if ($nik) {
        $sql_hapus_pengguna = "DELETE FROM tb_pengguna WHERE nik='$nik'";
        mysqli_query($koneksi, $sql_hapus_pengguna);
    }

    if ($query_hapus) {
        echo "<script>
            Swal.fire({title: 'Hapus Data Berhasil', icon: 'success', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_penduduk'; }})
        </script>";
    } else {
        echo "<script>
            Swal.fire({title: 'Hapus Data Gagal', icon: 'error', confirmButtonText: 'OK'})
            .then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_penduduk'; }})
        </script>";
    }
}
?>
