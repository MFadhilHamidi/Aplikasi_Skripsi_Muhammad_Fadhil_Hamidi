<?php
if(isset($_GET['kode'])){
            $id = $_GET['kode'];
            
            // Hapus relasi data untuk menghindari foreign key constraint error
            mysqli_query($koneksi, "DELETE FROM tb_data_bnikah WHERE id_pengguna='$id'");
            mysqli_query($koneksi, "DELETE FROM tb_data_mampu WHERE id_pengguna='$id'");
            mysqli_query($koneksi, "DELETE FROM tb_data_mati WHERE id_pengguna='$id'");
            mysqli_query($koneksi, "DELETE FROM tb_data_rumah WHERE id_pengguna='$id'");
            mysqli_query($koneksi, "DELETE FROM tb_pengaduan WHERE id_pengguna='$id'");
            mysqli_query($koneksi, "DELETE FROM tb_survey WHERE id_pengguna='$id'");

            $sql_hapus = "DELETE FROM tb_pengguna WHERE id_pengguna='$id'";
            $query_hapus = mysqli_query($koneksi, $sql_hapus);

            if ($query_hapus) {
                echo "<script>
                Swal.fire({title: 'Hapus Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/data_pengguna';
                    }
                })</script>";
                }else{
                echo "<script>
                Swal.fire({title: 'Hapus Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/data_pengguna';
                    }
                })</script>";
            }
        }

