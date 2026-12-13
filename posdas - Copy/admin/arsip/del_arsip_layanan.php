<?php
// Skrip Hapus Data File Arsip Terpadu dari Database
// Pastikan koneksi database ($koneksi) sudah di-include dari index.php

if(isset($_GET['kode'])){
    $kode = $_GET['kode'];
    
    // Tentukan tabel target berdasarkan awalan ID Surat
    $table_target = "";
    $id_column = "";
    
    if (strpos($kode, 'D') === 0) {
        $table_target = "tb_data_rumah";
        $id_column = "id_rumah";
    } elseif (strpos($kode, 'B') === 0) {
        $table_target = "tb_data_mampu";
        $id_column = "id_mampu";
    } elseif (strpos($kode, 'N') === 0) {
        $table_target = "tb_data_bnikah";
        $id_column = "id_bnikah";
    } elseif (strpos($kode, 'M') === 0) {
        $table_target = "tb_data_mati";
        $id_column = "id_mati";
    }

    if ($table_target != "") {
        // Ambil data file pendukung untuk dihapus fisiknya (jika ada)
        $sql_cek = "SELECT * FROM $table_target WHERE $id_column='$kode'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        
        if ($query_cek && mysqli_num_rows($query_cek) > 0) {
            $data = mysqli_fetch_array($query_cek);
            
            // Hapus file fisik/dokumen yang terlampir (opsional, disesuaikan folder sistem)
            $files_to_delete = ['fotocopy_ktp', 'fotocopy_kk', 'surat_rt', 'surat_miskin', 'file_acc'];
            foreach ($files_to_delete as $file_field) {
                if (!empty($data[$file_field]) && file_exists("admin/berkas/" . $data[$file_field])) {
                    unlink("admin/berkas/" . $data[$file_field]); // Asumsi penyimpanan di admin/berkas/
                }
            }
            
            // Hapus baris data dari tabel database
            $sql_hapus = "DELETE FROM $table_target WHERE $id_column='$kode'";
            $query_hapus = mysqli_query($koneksi, $sql_hapus);

            if ($query_hapus) {
                echo "<script>
                Swal.fire({title: 'Hapus Data Berhasil', text: 'Data arsip pelayanan beserta lampirannya telah terhapus permanen.', icon: 'success', confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/data_arsip_layanan';
                    }
                })</script>";
            } else {
                echo "<script>
                Swal.fire({title: 'Hapus Data Gagal', text: 'Terjadi kesalahan sistem.', icon: 'error', confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'index.php?page=MyApp/data_arsip_layanan';
                    }
                })</script>";
            }
        } else {
            echo "<script>
            Swal.fire({title: 'Data Tidak Ditemukan', text: '', icon: 'warning', confirmButtonText: 'OK'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=MyApp/data_arsip_layanan';
                }
            })</script>";
        }
    } else {
        echo "<script>
        Swal.fire({title: 'Format ID Tidak Dikenali', text: 'Sistem tidak dapat menentukan asal jenis layanan.', icon: 'error', confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_arsip_layanan';
            }
        })</script>";
    }
}
?>
