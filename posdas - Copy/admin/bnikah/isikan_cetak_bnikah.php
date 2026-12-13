<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (isset($_POST['confirm'])) {
        if ($_POST['confirm'] == 'yes') {
            // Update status menjadi pelayanan_pending
            $update = $koneksi->query("UPDATE tb_data_bnikah SET status='pelayanan_pending' WHERE id_bnikah='$id'");

            if ($update) {
                echo "<script>
                    alert('Pelayanan berhasil dikonfirmasi. Silakan lanjut ke form cetak.');
                    window.location='index.php?page=MyApp/form_cetak_bnikah&id={$id}';
                </script>";
            } else {
                echo "<script>alert('Gagal memproses data.'); window.history.back();</script>";
            }
        } else {
            echo "<script>window.location='index.php?page=MyApp/data_bnikah';</script>";
        }
    } else {
        // Tampilan konfirmasi awal
        echo "
        <section class='content'>
            <div class='box box-warning'>
                <div class='box-header with-border'>
                    <h3 class='box-title'>Konfirmasi Pelayanan</h3>
                </div>
                <div class='box-body' style='text-align:center;'>
                    <p style='font-size:16px;'>
                        Setelah menekan <strong>Konfirmasi</strong>, data tidak dapat diubah lagi.<br>
                        Anda akan diarahkan ke halaman Form Cetak.
                    </p>
                    <form method='POST'>
                        <button type='submit' name='confirm' value='yes' class='btn btn-success'>
                            <i class='fa fa-check'></i> Konfirmasi
                        </button>
                        <button type='submit' name='confirm' value='no' class='btn btn-danger'>
                            <i class='fa fa-times'></i> Batal
                        </button>
                    </form>
                </div>
            </div>
        </section>";
    }
}
