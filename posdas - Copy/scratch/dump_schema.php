<?php
include "inc/koneksi.php";

$tables = ['tb_penduduk', 'tb_pengguna'];
foreach($tables as $t) {
    echo "TABLE: $t\n";
    $res = $koneksi->query("SHOW COLUMNS FROM $t");
    while($r = $res->fetch_assoc()) {
        echo $r['Field'] . " - " . $r['Type'] . "\n";
    }
    echo "\n";
}
?>
