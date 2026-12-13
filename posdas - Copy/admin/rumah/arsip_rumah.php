<?php
include "../../inc/koneksi.php";
session_start();

if (!isset($_SESSION['ses_id']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas'])) {
    echo "<script>alert('Akses ditolak!'); window.location='../../login.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_arsip = "UPDATE tb_data_rumah SET status='selesai' WHERE id_rumah='$id'";
    $query_arsip = mysqli_query($koneksi, $sql_arsip);

    if ($query_arsip) {
        header("Location: ../../index.php?page=MyApp/data_rumah");
    } else {
        header("Location: ../../index.php?page=MyApp/data_rumah");
    }
}
?>
