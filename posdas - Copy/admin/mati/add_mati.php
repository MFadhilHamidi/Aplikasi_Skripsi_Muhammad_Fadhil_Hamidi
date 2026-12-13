<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ CEK LOGIN
// ============================================================
if (!isset($_SESSION['ses_id']) || !isset($_SESSION['ses_level'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../../login.php';</script>";
    exit;
}

$level      = $_SESSION['ses_level'];
$id_user    = $_SESSION['ses_id'];
$nama_user  = $_SESSION['ses_nama'];

// ============================================================
// ✅ Helper Upload File
// ============================================================
function uploadBerkas($input, $folder)
{
    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    if (empty($_FILES[$input]['name'])) {
        return false;
    }

    $file_name = $_FILES[$input]['name'];
    $tmp_name  = $_FILES[$input]['tmp_name'];
    $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        return false;
    }

    $new_name = $input . "_" . time() . "_" . rand(100, 999) . "." . $ext;
    move_uploaded_file($tmp_name, $folder . $new_name);

    return $new_name;
}
?>

<section class="content-header">
    <h1 style="text-align:center; color:black;">
        FORM TAMBAH DATA SURAT KEMATIAN
    </h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Isi Data Mati</h3>
        </div>

        <div class="box-body">
            <form method="POST" enctype="multipart/form-data">

                <!-- ✅ Nama Pengguna -->
                <div class="form-group">
                    <label>Nama Pengguna</label>
                    <input type="text" class="form-control"
                        value="<?= htmlspecialchars($nama_user); ?>" readonly>
                </div>

                <!-- ✅ Nama Pemohon -->
                <div class="form-group">
                    <label>Nama Pelapor</label>
                    <input type="text" name="pemohon" class="form-control"
                        placeholder="Masukkan Nama Pelapor" required>
                </div>

                <!-- ✅ Hubungan -->
                <div class="form-group">
                    <label>Hubungan:</label>
                    <select name="keperluan" class="form-control" required>
                        <option value="">-- Pilih Hubungan Dengan yang Meninggal --</option>
                        <option value="suami">Suami</option>
                        <option value="istri">Istri</option>
                        <option value="anak kandung">Anak Kandung</option>
                        <option value="anak angkat">Anak Angkat</option>
                        <option value="ayah">Ayah</option>
                        <option value="ibu">Ibu</option>
                        <option value="kakak">Kakak</option>
                        <option value="adik">Adik</option>
                        <option value="cucu">Cucu</option>
                        <option value="kakek">Kakek</option>
                        <option value="nenek">Nenek</option>
                        <option value="paman">Paman</option>
                        <option value="bibi">Bibi</option>
                        <option value="keponakan">Keponakan</option>
                        <option value="mertua">Mertua</option>
                        <option value="menantu">Menantu</option>
                        <option value="sepupu">Sepupu</option>
                        <option value="tetangga">Tetangga</option>
                        <option value="ketua rt">Ketua RT</option>
                        <option value="ketua rw">Ketua RW</option>
                        <option value="kerabat lainnya">Kerabat Lainnya</option>
                        <option value="tidak ada hubungan keluarga">Tidak Ada Hubungan Keluarga</option>
                    </select>
                </div>

                <!-- ✅ FILE INPUTS (MATCH data_mati.php EXACTLY) -->
                <?php
                $input_files = [
                    "surat_rt"       => "Surat Pengantar Kematian dari RT",
                    "fotocopy_ktp"   => "Fotocopy KTP yang Meninggal",
                    "fotocopy_kk"    => "Fotocopy Kartu Keluarga yang Meninggal",
                    "ktp_pelapor"    => "Fotocopy KTP Pelapor",
                    "saksi_1"        => "Fotocopy Kartu Keluarga Pelapor"
                ];

                foreach ($input_files as $key => $label) {
                    echo '
                        <div class="form-group">
                            <label>' . $label . '</label>
                            <input type="file" name="' . $key . '" class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                    ';
                }
                ?>

                <div class="text-center">
                    <button type="submit" name="simpan" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Data
                    </button>
                    <a href="?page=MyApp/data_mati" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

    <?php
    // ============================================================
    // ✅ PROSES SIMPAN
    // ============================================================
    if (isset($_POST['simpan'])) {

        // ✅ Generate ID
        $cek = $koneksi->query("SELECT id_mati FROM tb_data_mati ORDER BY id_mati DESC LIMIT 1");
        $row = $cek->fetch_assoc();
        $id_mati = $row ? "M" . str_pad(substr($row['id_mati'], 1) + 1, 3, "0", STR_PAD_LEFT) : "M001";

        $folderUpload = "uploads/";
        if (!is_dir($folderUpload)) mkdir($folderUpload, 0777, true);

        // ✅ Upload semua file
        $uploads = [];
        foreach ($input_files as $key => $label) {
            $up = uploadBerkas($key, $folderUpload);
            if (!$up) {
                echo "<script>alert('Upload untuk $label gagal atau format salah!');</script>";
                exit;
            }
            $uploads[$key] = $up;
        }

        $pemohon   = $koneksi->real_escape_string($_POST['pemohon']);
        $keperluan = $koneksi->real_escape_string($_POST['keperluan']);

        // ✅ Insert data (MATCH data_mati.php exactly)
        $sql = $koneksi->query("
            INSERT INTO tb_data_mati
            (id_mati, nama, pemohon, keperluan, saksi_1, fotocopy_ktp, fotocopy_kk, surat_rt, ktp_pelapor, status, file_acc, reject_reason, id_pengguna)
            VALUES
            ('$id_mati', '$nama_user', '$pemohon', '$keperluan',
            '{$uploads['saksi_1']}',
            '{$uploads['fotocopy_ktp']}', '{$uploads['fotocopy_kk']}',
            '{$uploads['surat_rt']}', '{$uploads['ktp_pelapor']}',
            'pending', '', '', '$id_user')
        ");

        if ($sql) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='?page=MyApp/data_mati';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
    }
    ?>
</section>