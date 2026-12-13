<?php
include '../inc/koneksi.php';
$tables = ['tb_data_rumah', 'tb_data_mampu', 'tb_data_bnikah', 'tb_data_mati'];
foreach($tables as $t) {
    $res = $koneksi->query("SHOW COLUMNS FROM $t LIKE 'tanggal'");
    if($res->num_rows == 0) {
        $koneksi->query("ALTER TABLE $t ADD COLUMN tanggal DATETIME DEFAULT CURRENT_TIMESTAMP");
        echo "Added tanggal to $t\n";
    }
}
?>
