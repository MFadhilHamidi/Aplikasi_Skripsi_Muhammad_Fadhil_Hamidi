<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../inc/koneksi.php";

if (!isset($_SESSION['ses_id']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas', 'Lurah'])) {

    echo "<script>alert('Akses ditolak!'); window.location='../../login.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<script>alert('ID mati tidak ditemukan!'); window.location='../../index.php?page=MyApp/data_mati';</script>";
    exit;
}

$id = htmlspecialchars($_GET['id'], ENT_QUOTES, 'UTF-8');

// Ambil data mati dulu untuk hapus file terkait
$query = $koneksi->query("SELECT * FROM tb_data_mati WHERE id_mati='$id'");
$data = $query->fetch_assoc();

if ($data) {
    // Hapus file upload (KTP, KK, Surat RT)
    $upload_folder = "../../uploads/";
    foreach (['fotocopy_ktp', 'fotocopy_kk', 'surat_rt','saksi_1','saksi_2','surat_miskin'] as $file_col) {
        if (!empty($data[$file_col])) {
            $file_path = $upload_folder . $data[$file_col];
            if (file_exists($file_path)) unlink($file_path);
        }
    }

    // Hapus file ACC jika ada
    if (!empty($data['file_acc'])) {
        $acc_path = "../../file_acc/" . $data['file_acc'];
        if (file_exists($acc_path)) unlink($acc_path);
    }

    // Hapus JSON form data (💥 penting!)
    $json_form_path = "../../history_mati_" . $id . ".json";
    if (file_exists($json_form_path)) {
        unlink($json_form_path);
    }

    // 🔹 Ambil nomor surat (jika ada)
    $no_surat = $data['nomor_surat'] ?? null;

    // 🔹 Hapus surat dari tb_data_surat jika ada
    if (!empty($no_surat)) {
        $koneksi->query("DELETE FROM tb_data_surat WHERE no_surat = '$no_surat'");
    }

    // 🔹 Hapus data utama dari tb_data_mati
    $hapus = $koneksi->query("DELETE FROM tb_data_mati WHERE id_mati='$id'");

    if ($hapus) {
        echo "<script>
            alert('Data mati, surat terkait, dan file berhasil dihapus sepenuhnya!');
            window.location='../../index.php?page=MyApp/data_mati';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data mati!');
            window.location='../../index.php?page=MyApp/data_mati';
        </script>";
    }
} else {
    echo "<script>
        alert('Data mati tidak ditemukan di database!');
        window.location='../../index.php?page=MyApp/data_mati';
    </script>";
}
