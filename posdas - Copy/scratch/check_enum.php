<?php
include "inc/koneksi.php";
$result = $koneksi->query("SHOW COLUMNS FROM tb_pengguna LIKE 'level'");
$row = $result->fetch_assoc();
echo "Type: " . $row['Type'] . "\n";
?>
