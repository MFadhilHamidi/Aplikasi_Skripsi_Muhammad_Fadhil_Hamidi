<?php
// ============================================================
// ✅ SESSION & SECURITY
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ CEK LOGIN
// ============================================================
if (empty($_SESSION['ses_id']) || empty($_SESSION['ses_level'])) {
    echo "<script>
        alert('Anda harus login terlebih dahulu!');
        window.location='login.php';
    </script>";
    exit;
}

// ============================================================
// ✅ USER DATA
// ============================================================
$id_pengguna   = $_SESSION['ses_id'];
$nama_pengguna = $_SESSION['ses_nama'];
?>

<!-- ============================================================
✅ PAGE HEADER
============================================================ -->
<section class="content-header text-center">
    <h1 class="text-dark"><b>Saran dan Kritik Pelayanan Publik</b></h1>
    <p>Mohon berikan saran dan kritik untuk membantu kami meningkatkan kualitas pelayanan di <b>Kelurahan Alalak Selatan</b>.</p>
</section>

<!-- ============================================================
✅ SURVEY FORM
============================================================ -->
<section class="content">
    <div class="box box-primary survey-box">
        <div class="box-body">
            <form method="POST" action="?page=MyApp/survey_proses">
                <input type="hidden" name="id_pengguna" value="<?= $id_pengguna; ?>">

                <?php
                $trx = isset($_GET['trx']) ? $_GET['trx'] : '';
                $jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
                ?>
                <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($trx); ?>">

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label>Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" name="nama" class="form-control square-input"
                        value="<?= htmlspecialchars($nama_pengguna); ?>" readonly required>
                </div>

                <!-- Pelayanan -->
                <div class="form-group">
                    <label>Jenis Pelayanan <span style="color:red">*</span></label>
                    <select name="pelayanan" class="form-control square-input" required <?= !empty($jenis) ? 'style="pointer-events: none; background-color: #e9ecef;"' : '' ?>>
                        <option value="">-- Pilih Jenis Pelayanan --</option>
                        <option value="Belum Memiliki Rumah" <?= $jenis == 'Belum Memiliki Rumah' ? 'selected' : '' ?>>Belum Memiliki Rumah</option>
                        <option value="Surat Kematian" <?= $jenis == 'Surat Kematian' ? 'selected' : '' ?>>Surat Kematian</option>
                        <option value="Surat Tidak Mampu" <?= $jenis == 'Surat Tidak Mampu' ? 'selected' : '' ?>>Surat Tidak Mampu</option>
                        <option value="Belum Nikah" <?= $jenis == 'Belum Nikah' ? 'selected' : '' ?>>Belum Nikah</option>
                    </select>
                    <?php if (!empty($jenis)): ?>
                        <input type="hidden" name="pelayanan" value="<?= htmlspecialchars($jenis); ?>">
                    <?php endif; ?>
                </div>


                <!-- Hasil Pelayanan -->
                <div class="form-group">
                    <label>Hasil Pelayanan <span style="color:red">*</span></label>
                    <select name="hasil" class="form-control square-input" required>
                        <option value="">-- Pilih Hasil Pelayanan --</option>
                        <option value="Sesuai Harapan">Sesuai Harapan</option>
                        <option value="Tidak Sesuai Harapan">Tidak Sesuai Harapan</option>
                    </select>
                </div>

                <!-- Saran -->
                <div class="form-group">
                    <label>Saran dan Kritik</label>
                    <textarea name="saran" class="form-control square-input" rows="4"
                        placeholder="Tuliskan saran dan kritik Anda di sini..."></textarea>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg square-btn">
                        <i class="fa fa-paper-plane"></i> Kirim Saran dan Kritik
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ============================================================
✅ STYLES
============================================================ -->
<style>
    html,
    body {
        height: 100%;
        margin: 0;
        background: #f0f6ff;
        font-family: "Segoe UI", Arial, sans-serif;
    }

    /* ✅ Background Image (Transparent Overlay) */
    html::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('dist/img/bg3.png') no-repeat center center fixed;
        background-size: cover;
        opacity: 0.35;
        z-index: -1;
    }

    /* ✅ Form Container */
    .survey-box {
        max-width: 760px;
        margin: 30px auto;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid #ccc;
        border-radius: 0;
        padding: 40px 45px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    /* ✅ Headings */
    .content-header h1 {
        font-weight: bold;
        color: #111;
        margin-bottom: 10px;
    }

    .content-header p {
        color: #333;
        margin-bottom: 30px;
    }

    /* ✅ Form Fields */
    .square-input {
        border-radius: 0 !important;
        border: 1px solid #999;
        font-size: 15px;
        padding: 10px 14px;
        height: 46px;
        background: #fff;
        width: 100%;
        box-sizing: border-box;
        transition: border-color 0.2s ease;
    }

    .square-input:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: none;
    }

    textarea.square-input {
        min-height: 110px;
        resize: vertical;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 600;
        color: #000;
        display: block;
        margin-bottom: 6px;
    }

    /* ✅ Button */
    .square-btn {
        border-radius: 0;
        padding: 12px 28px;
        font-size: 16px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .square-btn:hover {
        background-color: #0056b3;
    }

    /* ✅ Adjust spacing to prevent edge overlap */
    .box-body {
        padding: 20px 25px;
    }

    /* ✅ Responsive fix */
    @media (max-width: 600px) {
        .survey-box {
            padding: 25px;
        }
    }
</style>