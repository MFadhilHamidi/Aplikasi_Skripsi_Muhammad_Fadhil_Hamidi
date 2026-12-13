<?php
include "../../inc/koneksi.php";

if (isset($_POST['simpan'])) {
    $id_dokumen  = $_POST['id_dokumen'];
    $wali_nama   = $_POST['wali_nama'];
    $wali_ttl    = $_POST['wali_ttl'];
    $wali_agama  = $_POST['wali_agama'];
    $wali_pekerjaan = $_POST['wali_pekerjaan'];
    $wali_alamat = $_POST['wali_alamat'];
    $hubungan    = $_POST['hubungan'];
    $nama        = $_POST['nama'];
    $ttl         = $_POST['ttl'];
    $agama       = $_POST['agama'];
    $pekerjaan   = $_POST['pekerjaan'];
    $alamat      = $_POST['alamat'];
    $keperluan   = $_POST['keperluan'];
    $saksi1      = $_POST['saksi1'];
    $saksi2      = $_POST['saksi2'];
    $ketua_rt    = $_POST['ketua_rt'];
    $nomor       = $_POST['nomor'];
    $tanggal     = $_POST['tanggal'];
    $petugas     = $_POST['petugas'];

    $query = $koneksi->query("INSERT INTO tb_form_dokumen 
        (id_dokumen, wali_nama, wali_ttl, wali_agama, wali_pekerjaan, wali_alamat, hubungan, nama, ttl, agama, pekerjaan, alamat, keperluan, saksi1, saksi2, ketua_rt, nomor, tanggal, petugas)
        VALUES ('$id_dokumen','$wali_nama','$wali_ttl','$wali_agama','$wali_pekerjaan','$wali_alamat','$hubungan',
                '$nama','$ttl','$agama','$pekerjaan','$alamat','$keperluan','$saksi1','$saksi2','$ketua_rt','$nomor','$tanggal','$petugas')");

    if ($query) {
        echo "<script>alert('Data form berhasil disimpan'); window.location='../../index.php?page=MyApp/data_dokumen';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data'); window.history.back();</script>";
    }
}
