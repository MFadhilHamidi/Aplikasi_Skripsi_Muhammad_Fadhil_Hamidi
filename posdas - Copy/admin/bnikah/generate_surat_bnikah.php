<?php
include "../../inc/koneksi.php";  // ✅ fixed path (from admin/bnikah/ to inc/)

// your original code below — unchanged
$kode_urusan = "472.43";
$kode_desa = "RAH-ASN";
$tahun = date('Y');

// Ambil nomor terakhir untuk tahun berjalan
$sql = $koneksi->query("
    SELECT MAX(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_surat, '/', 2), '/', -1) AS UNSIGNED)) AS last_no
    FROM tb_data_bnikah
    WHERE no_surat IS NOT NULL 
    AND no_surat <> '' 
    AND RIGHT(no_surat, 4) = '$tahun'
");


$data = $sql->fetch_assoc();
$last_no = $data['last_no'] ? (int)$data['last_no'] : 0;
$next_no = str_pad($last_no + 1, 4, '0', STR_PAD_LEFT);

$no_surat = "$kode_urusan/$next_no/$kode_desa/$tahun";

echo $no_surat;
