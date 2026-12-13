<?php
include "inc/koneksi.php";
$result = $koneksi->query("DESCRIBE tb_penduduk");
echo "Columns in tb_penduduk:\n";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}
?>
