<?php
require 'inc/koneksi.php';

$res = $koneksi->query("SELECT id_pengguna, username, password, nik FROM tb_pengguna WHERE pass_asli IS NULL OR pass_asli = ''");

$common_passwords = ['123', '12345', '123456', 'admin', 'password', '1234', '12345678'];

$updated = 0;
while($row = $res->fetch_assoc()) {
    $id = $row['id_pengguna'];
    $hash = $row['password'];
    $username = $row['username'];
    $nik = $row['nik'];

    $passwords_to_try = $common_passwords;
    $passwords_to_try[] = $username;
    if (!empty($nik)) {
        $passwords_to_try[] = $nik;
    }

    $found = false;
    foreach($passwords_to_try as $p) {
        if (md5($p) === $hash) {
            // Found it!
            $koneksi->query("UPDATE tb_pengguna SET pass_asli = '$p' WHERE id_pengguna = '$id'");
            $updated++;
            $found = true;
            break;
        }
    }
}
echo "Updated $updated users.";
?>
