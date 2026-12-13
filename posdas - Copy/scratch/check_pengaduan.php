<?php
include "inc/koneksi.php";
$result = $koneksi->query("DESCRIBE tb_pengaduan");
echo "Columns in tb_pengaduan:\n";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}
?>
