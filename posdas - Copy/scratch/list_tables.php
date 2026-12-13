<?php
include "inc/koneksi.php";
$result = $koneksi->query("SHOW TABLES");
echo "Tables in database:\n";
while ($row = $result->fetch_array()) {
    echo $row[0] . "\n";
}
?>
