<?php
require 'inc/koneksi.php';
$koneksi->query('ALTER TABLE tb_pengguna ADD pass_asli VARCHAR(50) AFTER password');
echo "Done";
?>
