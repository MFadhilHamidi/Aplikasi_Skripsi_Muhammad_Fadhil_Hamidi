<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "inc/koneksi.php";

// ============================================================
// ✅ Import Logic
// ============================================================
if (isset($_POST['btnImport'])) {
    $file_extension = pathinfo($_FILES['file_penduduk']['name'], PATHINFO_EXTENSION);
    
    if ($file_extension == 'csv') {
        $filename = $_FILES['file_penduduk']['tmp_name'];
        $handle = fopen($filename, "r");
        
        // Skip header row
        fgetcsv($handle, 1000, ",");
        
        $success_count = 0;
        $error_count = 0;
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Mapping columns based on instructions:
            // 0:NIK, 1:NO_KK, 2:Nama, 3:JK, 4:Tempat, 5:Tgl, 6:RT, 7:RW, 8:Alamat, 9:Agama, 10:Kawin, 11:Kerja, 12:Ekonomi
            if (count($data) >= 13) {
                $nik = mysqli_real_escape_string($koneksi, $data[0]);
                $no_kk = mysqli_real_escape_string($koneksi, $data[1]);
                $nama = mysqli_real_escape_string($koneksi, $data[2]);
                $jk = mysqli_real_escape_string($koneksi, $data[3]);
                $tempat = mysqli_real_escape_string($koneksi, $data[4]);
                $tgl = mysqli_real_escape_string($koneksi, $data[5]);
                $rt = mysqli_real_escape_string($koneksi, $data[6]);
                $rw = mysqli_real_escape_string($koneksi, $data[7]);
                $alamat = mysqli_real_escape_string($koneksi, $data[8]);
                $agama = mysqli_real_escape_string($koneksi, $data[9]);
                $kawin = mysqli_real_escape_string($koneksi, $data[10]);
                $kerja = mysqli_real_escape_string($koneksi, $data[11]);
                $ekonomi = mysqli_real_escape_string($koneksi, $data[12]);
                
                $sql_import = "INSERT INTO tb_penduduk (nik, no_kk, nama_pengguna, jenis_kelamin, tempat_lahir, tgl_lahir, rt, rw, alamat, agama, status_perkawinan, pekerjaan, status_penduduk) 
                               VALUES ('$nik', '$no_kk', '$nama', '$jk', '$tempat', '$tgl', '$rt', '$rw', '$alamat', '$agama', '$kawin', '$kerja', 'Aktif')";
                
                if (mysqli_query($koneksi, $sql_import)) {
                    $enc_password = base64_encode($nik);
                    $sql_pengguna = "INSERT INTO tb_pengguna (nik, no_kk, nama_pengguna, username, jenis_kelamin, tempat_lahir, tgl_lahir, alamat, agama, pekerjaan, rt, rw, status_perkawinan, password, level) 
                                     VALUES ('$nik', '$no_kk', '$nama', '$nik', '$jk', '$tempat', '$tgl', '$alamat', '$agama', '$kerja', '$rt', '$rw', '$kawin', '$enc_password', 'Pemohon')";
                    mysqli_query($koneksi, $sql_pengguna);
                    $success_count++;
                } else {
                    $error_count++;
                }
            }
        }
        fclose($handle);
        
        echo "<script>
            Swal.fire({
                title: 'Import Selesai', 
                text: '$success_count data berhasil diimport. $error_count gagal.', 
                icon: 'success', 
                confirmButtonText: 'OK'
            }).then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_penduduk'; }})
        </script>";
    } else {
        echo "<script>Swal.fire('Format Gagal', 'Hanya file .csv yang didukung saat ini.', 'error');</script>";
    }
}
?>

<style>
    .import-header {
        margin-bottom: 25px;
        color: #eee;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 24px;
    }
    .col-import {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border-top: 4px solid #3c8dbc;
        padding: 0;
        overflow: hidden;
    }
    .col-template {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border-top: 4px solid #f39c12;
        padding: 0;
        overflow: hidden;
    }
    .box-title-custom {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        font-size: 16px;
        font-weight: 600;
        color: #555;
    }
    .box-body-custom {
        padding: 20px;
    }
    .instruction-box {
        background: #00c0ef;
        color: white;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    .instruction-box h4 {
        margin-top: 0;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .instruction-box p, .instruction-box ol {
        margin: 5px 0;
        font-size: 13px;
        line-height: 1.6;
    }
    .btn-import {
        background: #00a65a;
        color: white;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 4px;
        border: none;
    }
    .btn-kembali {
        background: #f39c12;
        color: white;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 4px;
        border: none;
    }
    .btn-template {
        background: #fdfdfd;
        color: #333;
        border: 1px solid #ddd;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .btn-template:hover {
        background: #f5f5f5;
        border-color: #ccc;
    }
</style>

<div class="import-header">
    <i class="fa fa-file-excel-o"></i> Import Data Penduduk dari Excel
</div>

<div class="row">
    <!-- Upload Column -->
    <div class="col-md-7">
        <div class="col-import">
            <div class="box-title-custom">Upload File CSV / Excel</div>
            <form method="POST" enctype="multipart/form-data">
                <div class="box-body-custom">
                    <div class="instruction-box">
                        <h4><i class="fa fa-info-circle"></i> Petunjuk Import:</h4>
                        <p>1. Pastikan file dalam format <b>.csv</b> atau .xls.</p>
                        <p>2. Urutan kolom: <b>NIK, NO_KK, Nama, Jenis Kelamin (Laki-laki/Perempuan), Tempat Lahir, Tgl Lahir (YYYY-MM-DD), RT, RW, Alamat, Agama, Status Perkawinan, Pekerjaan, Status Ekonomi.</b></p>
                    </div>
                    
                    <div class="form-group">
                        <label style="font-weight: 700; color: #444;">Pilih File</label>
                        <input type="file" name="file_penduduk" class="form-control" accept=".csv" required style="border: 1px solid #ddd; height: auto; padding: 10px;">
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button type="submit" name="btnImport" class="btn-import">Proses Import</button>
                        <a href="?page=MyApp/data_penduduk" class="btn-kembali">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Download Column -->
    <div class="col-md-5">
        <div class="col-template">
            <div class="box-title-custom">Download Template</div>
            <div class="box-body-custom text-center">
                <p style="color: #666; margin-bottom: 20px;">Silahkan download template excel agar format data sesuai.</p>
                <a href="admin/penduduk/generate_template.php" class="btn-template">
                    <i class="fa fa-download"></i> Download Template .csv
                </a>
            </div>
        </div>
    </div>
</div>