<?php
if (isset($_GET['kode'])) {
    $id = $_GET['kode'];

    // Ubah status data menjadi 'accepted'
    $sql_update = "UPDATE tb_data_bnikah SET status='verified' WHERE id_bnikah='$id'";
    $query_update = mysqli_query($koneksi, $sql_update);

    if ($query_update) {
        echo "<script>
            Swal.fire({
                title: 'Data Diterima',
                text: 'Berkas Belum Pernah Nikah telah berhasil disetujui.',
                icon: 'success',
                confirmButtonColor: '#3c8dbc'
            }).then(() => {
                window.location='?page=MyApp/form_cetak_bnikah&id=$id';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menyetujui data.',
                icon: 'error'
            }).then(() => {
                window.location='?page=MyApp/data_bnikah';
            });
        </script>";
    }
}
?>
