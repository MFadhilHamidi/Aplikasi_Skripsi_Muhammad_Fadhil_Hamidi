<?php
include "../../inc/koneksi.php";
session_start();

if (!isset($_SESSION['ses_id']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas'])) {
    echo "<script>alert('Akses ditolak!'); window.location='../../login.php';</script>";
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>window.location='../../index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

$update = $koneksi->query("UPDATE tb_data_bnikah SET status='verified' WHERE id_bnikah='$id'");
if ($update) {
    echo "<script>alert('Berkas berhasil diverifikasi!'); window.location='../../index.php?page=MyApp/data_bnikah';</script>";
} else {
    echo "<script>alert('Gagal memverifikasi berkas!'); window.location='../../index.php?page=MyApp/data_bnikah';</script>";
}
?>
