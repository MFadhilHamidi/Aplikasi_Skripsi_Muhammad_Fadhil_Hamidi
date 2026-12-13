<?php
include 'inc/koneksi.php';
$res = $koneksi->query("DESCRIBE tb_data_rumah");
while($row = $res->fetch_assoc()){
    print_r($row);
}
?>
