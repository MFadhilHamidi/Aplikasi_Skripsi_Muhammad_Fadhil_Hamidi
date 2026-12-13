<?php
include "inc/koneksi.php";
echo "--- tb_data_rumah ---\n";
$result = $koneksi->query("SELECT id_rumah, id_pengguna FROM tb_data_rumah");
while ($row = $result->fetch_assoc()) {
    echo "ID Rumah: " . $row['id_rumah'] . " | ID Pengguna: " . $row['id_pengguna'] . "\n";
}

echo "\n--- tb_pengguna ---\n";
$result = $koneksi->query("SELECT id_pengguna, nama_pengguna, level FROM tb_pengguna");
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id_pengguna'] . " | Name: " . $row['nama_pengguna'] . " | Level: " . $row['level'] . "\n";
}
?>
