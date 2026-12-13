<?php
include "inc/koneksi.php";

if (isset($_POST['accept'])) {
    $id = $_POST['id_dokumen'];
    $sql = "UPDATE tb_dokumen SET status='Accepted' WHERE id_dokumen='$id'";
    mysqli_query($koneksi, $sql);

    echo "<script>alert('Dokumen diterima, silakan upload file tambahan.');window.location='index.php?page=MyApp/data_dokumen';</script>";
} elseif (isset($_POST['deny'])) {
    $id = $_POST['id_dokumen'];
    $sql = "UPDATE tb_dokumen SET status='Denied' WHERE id_dokumen='$id'";
    mysqli_query($koneksi, $sql);

    echo "<script>alert('Dokumen ditolak');window.location='index.php?page=MyApp/data_dokumen';</script>";
} elseif (isset($_POST['upload_file'])) {
    $id = $_POST['id_dokumen'];
    $file_acc = "";

    if (!empty($_FILES['file_acc']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file_acc']['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        if (in_array($ext, $allowed)) {
            $file_acc = "acc_" . time() . "." . $ext;
            move_uploaded_file($_FILES['file_acc']['tmp_name'], "uploads/" . $file_acc);

            $sql = "UPDATE tb_dokumen SET file_acc='$file_acc' WHERE id_dokumen='$id'";
            mysqli_query($koneksi, $sql);
        } else {
            echo "<script>alert('Format file tidak valid (hanya PDF/JPG/PNG).');window.location='index.php?page=MyApp/data_dokumen';</script>";
            exit;
        }
    }

    echo "<script>alert('File berhasil diupload');window.location='index.php?page=MyApp/data_dokumen';</script>";
}
