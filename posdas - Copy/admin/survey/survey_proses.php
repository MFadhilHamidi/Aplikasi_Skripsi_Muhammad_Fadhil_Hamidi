<?php
// ============================================================
// ✅ SESSION & DATABASE CONNECTION
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../inc/koneksi.php"; // adjust if needed

// ============================================================
// ✅ CHECK LOGIN
// ============================================================
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_nama'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu!');
        window.location='../../login.php';
    </script>";
    exit;
}

// ============================================================
// ✅ HANDLE FORM SUBMISSION
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect & sanitize
    $id_pengguna = $koneksi->real_escape_string($_SESSION['ses_id']);
    $nama        = $koneksi->real_escape_string($_POST['nama']);
    $pelayanan   = $koneksi->real_escape_string($_POST['pelayanan']);
    $kecepatan   = "-";
    $keramahan   = "-";
    $kemudahan   = "-";
    $hasil       = isset($_POST['hasil']) ? $koneksi->real_escape_string($_POST['hasil']) : '';
    $saran       = isset($_POST['saran']) ? $koneksi->real_escape_string($_POST['saran']) : '';
    $id_transaksi = isset($_POST['id_transaksi']) ? $koneksi->real_escape_string($_POST['id_transaksi']) : '';

    // Validation
    if (
        empty($nama) || empty($pelayanan) || empty($hasil)
    ) {
        echo "<script>
            alert('Semua field wajib diisi!');
            window.history.back();
        </script>";
        exit;
    }

    // ============================================================
    // ✅ INSERT DATA INTO DATABASE
    // ============================================================
    $sql = "INSERT INTO tb_survey 
            (id_pengguna, id_transaksi, nama, pelayanan, kecepatan, keramahan, kemudahan, hasil, saran, tanggal)
            VALUES 
            ('$id_pengguna', '$id_transaksi', '$nama', '$pelayanan', '$kecepatan', '$keramahan', '$kemudahan', '$hasil', '$saran', NOW())";

    if ($koneksi->query($sql)) {
        if (!empty($id_transaksi)) {
            echo "<script>
                alert('Terima Kasih Sudah Mengisi Survey!');
                window.location='index.php';
            </script>";
        } else {
            echo "<script>
                alert('Terima Kasih Sudah Mengisi Survey!');
                window.location='?page=MyApp/survey_form';
            </script>";
        }
    } else {
        echo "<script>
            alert('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
            window.history.back();
        </script>";
    }
} else {
    // Prevent direct access
    echo "<script>
        alert('Akses tidak valid.');
        window.location='?page=MyApp/survey_form';
    </script>";
    exit;
}
