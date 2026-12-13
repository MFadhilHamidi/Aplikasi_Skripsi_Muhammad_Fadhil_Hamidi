<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Cek apakah user adalah Administrator atau Petugas
if (!isset($_SESSION['ses_level']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas'])) {
    echo "<script>alert('Akses ditolak!'); window.location='index.php';</script>";
    exit;
}

// Tangkap target URL jika ada
$target = isset($_GET['target']) ? $_GET['target'] : '';

if (isset($_POST['tolak_berkas'])) {
    $target_url = $_POST['target'];
    $reason = $_POST['reason'];
    
    // Validasi URL target agar tidak kosong
    if (!empty($target_url) && !empty($reason)) {
        // Redirect ke target dengan membawa reason
        $redirect_url = $target_url . "&reason=" . urlencode($reason);
        echo "<script>window.location.href='" . $redirect_url . "';</script>";
        exit;
    } else {
        echo "<script>alert('Data tidak lengkap!');</script>";
    }
}
?>

<section class="content-header">
    <h1 style="color: black;">
        Form Penolakan Berkas
    </h1>
    <ol class="breadcrumb">
        <li><a href="?page=admin" style="color: black;"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active" style="color: black;">Tolak Berkas</li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="box box-danger">
                <div class="box-header with-border">
                    <h3 class="box-title" style="color: black;"><i class="fa fa-times-circle"></i> Alasan Penolakan</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" method="POST" action="">
                    <div class="box-body">
                        <input type="hidden" name="target" value="<?= htmlspecialchars($target, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="form-group">
                            <label for="reason" style="color: black;">Masukkan alasan penolakan berkas pelayanan:</label>
                            <textarea class="form-control" name="reason" id="reason" rows="5" placeholder="Contoh: KTP tidak jelas, Surat Pengantar RT kurang tanda tangan, dll..." required></textarea>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" name="tolak_berkas" class="btn btn-danger"><i class="fa fa-ban"></i> Tolak Berkas</button>
                        <button type="button" onclick="window.history.back()" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Kembali</button>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
