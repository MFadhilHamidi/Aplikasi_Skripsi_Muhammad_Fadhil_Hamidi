<?php
// admin/penduduk/generate_template.php

$filename = "template_penduduk.csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Header row based on the requirements
$header = [
    'NIK',
    'NO_KK',
    'Nama',
    'Jenis Kelamin (Laki-laki/Perempuan)',
    'Tempat Lahir',
    'Tgl Lahir (YYYY-MM-DD)',
    'RT',
    'RW',
    'Alamat',
    'Agama',
    'Status Perkawinan',
    'Pekerjaan',
    'Status Ekonomi (Mampu/Tidak-Mampu)'
];

fputcsv($output, $header);

// Add a sample row
$sample = [
    '6371xxxxxxxxxxxx',
    '6371xxxxxxxxxxxx',
    'Contoh Nama',
    'Laki-laki',
    'Banjarmasin',
    '1990-01-01',
    '01',
    '01',
    'Jl. Contoh No. 1',
    'Islam',
    'Belum Kawin',
    'Karyawan',
    'Mampu'
];

fputcsv($output, $sample);

fclose($output);
exit;
?>
