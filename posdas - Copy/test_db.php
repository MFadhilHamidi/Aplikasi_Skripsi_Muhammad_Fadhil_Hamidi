<?php
include('inc/koneksi.php');
$res = $koneksi->query('ALTER TABLE tb_survey ADD id_transaksi VARCHAR(50) NULL AFTER id_pengguna');
if ($res) {
    echo "Column added successfully";
} else {
    echo "Error: " . $koneksi->error;
}
?>
