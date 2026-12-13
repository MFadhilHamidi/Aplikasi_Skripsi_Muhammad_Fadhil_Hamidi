<?php
include "inc/koneksi.php";
$result = $koneksi->query("SELECT nama_pengguna, level FROM tb_pengguna");
while ($row = $result->fetch_assoc()) {
    echo "User: " . $row['nama_pengguna'] . " | Level: " . $row['level'] . "\n";
}
?>
