<?php
if (isset($_GET['kode'])) {
    $kode = $_GET['kode'];

    if (isset($_POST['confirm'])) {
        if ($_POST['confirm'] == 'yes') {
            // Update status to pelayanan_lurah_pending
            $update = $koneksi->query("UPDATE tb_data_mati SET status='pelayanan_lurah_pending' WHERE id_mati='$kode'");

            if ($update) {
                echo "<script>
                    alert('Pelayanan Lurah dimulai! Silakan upload file ACC.');
                    window.location='index.php?page=MyApp/isi_pelayanan_cetak_mati&id={$kode}';
                </script>";
            } else {
                echo "<script>alert('Gagal memproses data.'); window.history.back();</script>";
            }
        } else {
            // Cancel
            echo "<script>window.location='index.php?page=MyApp/data_mati';</script>";
        }
    } else {
        // Show confirmation screen
        echo "
        <section class='content'>
            <div class='box box-warning'>
                <div class='box-header'>
                    <h3>Konfirmasi Pelayanan Lurah</h3>
                </div>
                <div class='box-body' style='text-align:center;'>
                    <p style='font-size:16px;'>
                        Pelayanan Lurah adalah proses dimana operator akan membantu mengunggah berkas ACC untuk mati ini.<br><br>
                        Apakah anda ingin melanjutkan?
                    </p>
                    <form method='POST'>
                        <button type='submit' name='confirm' value='yes' class='btn btn-success'>Iya</button>
                        <button type='submit' name='confirm' value='no' class='btn btn-danger'>Batal</button>
                    </form>
                </div>
            </div>
        </section>";
    }
}
