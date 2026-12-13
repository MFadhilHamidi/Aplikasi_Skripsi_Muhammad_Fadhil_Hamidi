<?php
include "inc/koneksi.php";

// 1. Alter the table to include 'Pemohon' in the ENUM
$alter = $koneksi->query("ALTER TABLE tb_pengguna MODIFY COLUMN level ENUM('Administrator', 'Petugas', 'Pengunjung', 'Lurah', 'Pemohon') NOT NULL");

if ($alter) {
    echo "Table altered successfully.\n";
    // 2. Update levels that were 'Pengunjung' or became empty back to 'Pemohon'
    // Since they became empty string after my failed update, I'll update empty levels too
    $update = $koneksi->query("UPDATE tb_pengguna SET level = 'Pemohon' WHERE level = 'Pengunjung' OR level = ''");
    if ($update) {
        echo "Successfully updated " . $koneksi->affected_rows . " rows to Pemohon.\n";
    } else {
        echo "Error updating rows: " . $koneksi->error . "\n";
    }
} else {
    echo "Error altering table: " . $koneksi->error . "\n";
}
?>
