<?php
require 'inc/koneksi.php';
$res = $koneksi->query('DESCRIBE tb_pengguna');
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
