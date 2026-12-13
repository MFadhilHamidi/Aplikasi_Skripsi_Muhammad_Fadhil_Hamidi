<?php
include "inc/koneksi.php";
$result = $koneksi->query("SELECT level FROM tb_pengguna WHERE nama_pengguna = 'Fadhil4'");
$row = $result->fetch_assoc();
$level = $row['level'];
echo "Level: [" . $level . "]\n";
echo "Length: " . strlen($level) . "\n";
foreach (str_split($level) as $char) {
    echo ord($char) . " ";
}
echo "\n";
?>
