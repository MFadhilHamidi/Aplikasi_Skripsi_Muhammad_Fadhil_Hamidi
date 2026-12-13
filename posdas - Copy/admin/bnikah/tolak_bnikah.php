<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../inc/koneksi.php";

if (!isset($_SESSION['ses_id']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas'])) {
    echo "<script>alert('Akses ditolak!'); window.location='../../index.php';</script>";
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['reason'])) {
    echo "<script>alert('Data tidak lengkap!'); window.location='../../index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

$id = htmlspecialchars($_GET['id'], ENT_QUOTES, 'UTF-8');
$reason = htmlspecialchars($_GET['reason'], ENT_QUOTES, 'UTF-8');
$rejected_by = $_SESSION['ses_nama'];

$query = $koneksi->query("SELECT * FROM tb_data_bnikah WHERE id_bnikah='$id'");
$data = $query->fetch_assoc();

if ($data) {
    // Update status to denied
    $update = $koneksi->query("UPDATE tb_data_bnikah SET status='denied', reject_reason='$reason', rejected_by='$rejected_by', rejected_at=NOW() WHERE id_bnikah='$id'");

    if ($update) {
        echo "<script>
            alert('Berkas berhasil ditolak dan dikembalikan ke Pemohon.');
            window.location='../../index.php?page=MyApp/data_bnikah';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menolak data!');
            window.location='../../index.php?page=MyApp/data_bnikah';
        </script>";
    }
} else {
    echo "<script>
        alert('Data Belum Nikah tidak ditemukan di database!');
        window.location='../../index.php?page=MyApp/data_bnikah';
    </script>";
}
?>
