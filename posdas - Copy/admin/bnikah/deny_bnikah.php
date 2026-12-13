<?php
include "../../inc/koneksi.php";
session_start();

if (!isset($_SESSION['ses_id']) || !in_array($_SESSION['ses_level'], ['Administrator', 'Petugas', 'Lurah'])) {
    echo "<script>alert('Akses ditolak!'); window.location='../../login.php';</script>";
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>window.location='../../index.php?page=MyApp/data_bnikah';</script>";
    exit;
}

// Get applicant info
$q_app = $koneksi->query("SELECT pemohon FROM tb_data_bnikah WHERE id_bnikah = '$id'");
$d_app = $q_app->fetch_assoc();

$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_reason = mysqli_real_escape_string($koneksi, $_POST['reject_reason']);
    $rejected_by   = $_SESSION['ses_nama'];
    $rejected_at   = date('Y-m-d H:i:s');

    $query = $koneksi->query("UPDATE tb_data_bnikah SET status='denied', reject_reason='$reject_reason', rejected_by='$rejected_by', rejected_at='$rejected_at' WHERE id_bnikah='$id'");
    if ($query) $success = true;
    else $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Penolakan Berkas Nikah | POSDAS</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../../dist/css/AdminLTE.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f7f6; font-family: 'Source Sans Pro', sans-serif; }
        .deny-card {
            max-width: 600px;
            margin: 80px auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border-top: 5px solid #dd4b39;
        }
        .deny-header {
            padding: 30px;
            text-align: center;
            background: #fff;
        }
        .deny-header i { font-size: 50px; color: #dd4b39; margin-bottom: 15px; }
        .deny-header h2 { margin: 0; font-weight: 700; color: #333; font-size: 24px; }
        .deny-header p { color: #888; margin-top: 5px; }
        
        .deny-body { padding: 0 40px 40px; }
        .form-label { font-weight: 700; color: #555; margin-bottom: 10px; display: block; }
        .reason-box {
            width: 100%;
            border: 2px solid #eee;
            border-radius: 10px;
            padding: 15px;
            font-size: 15px;
            transition: border-color 0.3s;
            min-height: 120px;
        }
        .reason-box:focus { border-color: #dd4b39; outline: none; }
        
        .btn-deny-submit {
            background: #dd4b39;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn-deny-submit:hover { background: #c23321; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(221, 75, 57, 0.3); }
        
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #aaa;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .btn-back:hover { color: #333; }
        
        .applicant-badge {
            display: inline-block;
            background: #fdf2f2;
            color: #d9534f;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="deny-card">
    <div class="deny-header">
        <i class="fa fa-heart"></i>
        <i class="fa fa-times-circle" style="font-size: 30px; margin-left: -15px;"></i>
        <h2>Penolakan Berkas Nikah</h2>
        <p>Silakan berikan alasan penolakan untuk pemohon berikut</p>
    </div>
    <div class="deny-body">
        <div class="text-center">
            <span class="applicant-badge"><?= htmlspecialchars($d_app['pemohon'] ?? 'Unknown') ?> (<?= $id ?>)</span>
        </div>
        <form method="POST">
            <label class="form-label">Alasan Penolakan / Perbaikan:</label>
            <textarea name="reject_reason" class="reason-box" placeholder="Contoh: Foto saksi tidak sesuai ketentuan." required></textarea>
            
            <button type="submit" class="btn-deny-submit">KONFIRMASI PENOLAKAN</button>
            <a href="../../index.php?page=MyApp/data_bnikah" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali ke Daftar</a>
        </form>
    </div>
</div>

<?php if ($success): ?>
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: 'Berkas nikah telah ditolak.',
        icon: 'success',
        confirmButtonColor: '#dd4b39'
    }).then(() => {
        window.location = '../../index.php?page=MyApp/data_bnikah';
    });
</script>
<?php endif; ?>

<?php if ($error): ?>
<script>
    Swal.fire({
        title: 'Gagal!',
        text: 'Terjadi kesalahan saat memproses penolakan.',
        icon: 'error'
    });
</script>
<?php endif; ?>

</body>
</html>