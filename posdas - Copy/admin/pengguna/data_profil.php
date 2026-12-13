<?php
$level = $_SESSION['ses_level'];

if ($level == 'Administrator' && isset($_GET['id_profil'])) {
    $data_id = $_GET['id_profil'];
} else {
    $data_id = $_SESSION["ses_id"];
}

$sql = $koneksi->query("SELECT * FROM tb_pengguna WHERE id_pengguna = '$data_id'");
$data = $sql->fetch_assoc();

if (isset($_POST['Ubah'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    
    $admin_update = "";
    if ($level == 'Administrator') {
        $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
        $no_kk = mysqli_real_escape_string($koneksi, $_POST['no_kk']);
        $nama_pengguna = mysqli_real_escape_string($koneksi, $_POST['nama_pengguna']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
        $tgl_lahir = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $agama = mysqli_real_escape_string($koneksi, $_POST['agama']);
        $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
        $rt = mysqli_real_escape_string($koneksi, $_POST['rt']);
        $rw = mysqli_real_escape_string($koneksi, $_POST['rw']);
        $status_perkawinan = mysqli_real_escape_string($koneksi, $_POST['status_perkawinan']);
        $no_wa = mysqli_real_escape_string($koneksi, $_POST['no_wa']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        
        $admin_update = ", nik='$nik', no_kk='$no_kk', nama_pengguna='$nama_pengguna', jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir', tgl_lahir='$tgl_lahir', alamat='$alamat', agama='$agama', pekerjaan='$pekerjaan', rt='$rt', rw='$rw', status_perkawinan='$status_perkawinan', no_wa='$no_wa', email='$email'";
    }

    if (!empty($_POST['password'])) {
        $password = mysqli_real_escape_string($koneksi, base64_encode($_POST['password']));
        $update_query = "UPDATE tb_pengguna SET username='$username', password='$password' $admin_update WHERE id_pengguna='$data_id'";
    } else {
        $update_query = "UPDATE tb_pengguna SET username='$username' $admin_update WHERE id_pengguna='$data_id'";
    }
    
    $update = $koneksi->query($update_query);
    
    if ($update) {
        if ($data_id == $_SESSION["ses_id"]) {
            $_SESSION["ses_username"] = $username;
        }
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_profil" . ($level == 'Administrator' ? "&id_profil=$data_id" : "") . "';
            }
        })</script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
        }).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_profil" . ($level == 'Administrator' ? "&id_profil=$data_id" : "") . "';
            }
        })</script>";
    }
}
?>

<section class="content-header">
    <h1 style="color: black;">
        Profil Akun
    </h1>
    <ol class="breadcrumb">
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                <b>POSDAS</b>
            </a>
        </li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Detail Profil</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="box-body">
                        
                        <?php if ($level == 'Administrator') { ?>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label text-danger"><b>Pilih Profil Lain (Admin)</b></label>
                            <div class="col-sm-8">
                                <select class="form-control select2" onchange="window.location.href='?page=MyApp/data_profil&id_profil='+this.value">
                                    <option value="">-- Pilih Profil (Nama - NIK) --</option>
                                    <?php
                                    $sql_pengguna = $koneksi->query("SELECT id_pengguna, nama_pengguna, nik FROM tb_pengguna");
                                    while ($row_pengguna = $sql_pengguna->fetch_assoc()) {
                                        $selected = ($data_id == $row_pengguna['id_pengguna']) ? 'selected' : '';
                                        echo "<option value='".$row_pengguna['id_pengguna']."' $selected>".$row_pengguna['nama_pengguna']." - ".$row_pengguna['nik']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <?php } ?>
                        <?php $readonly = ($level == 'Administrator') ? '' : 'readonly'; ?>
                        
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NIK</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="nik" value="<?php echo htmlspecialchars($data['nik']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">No. KK</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="no_kk" value="<?php echo htmlspecialchars($data['no_kk']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nama Lengkap</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="nama_pengguna" value="<?php echo htmlspecialchars($data['nama_pengguna']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Jenis Kelamin</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="jenis_kelamin" value="<?php echo htmlspecialchars($data['jenis_kelamin']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tempat Lahir</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="tempat_lahir" value="<?php echo htmlspecialchars($data['tempat_lahir']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                            <div class="col-sm-6">
                                <?php if ($level == 'Administrator') { ?>
                                    <input type="date" class="form-control" name="tgl_lahir" value="<?php echo htmlspecialchars($data['tgl_lahir']); ?>">
                                <?php } else { ?>
                                    <input type="text" class="form-control" name="tgl_lahir" value="<?php echo htmlspecialchars($data['tgl_lahir']); ?>" readonly>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Alamat</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Agama</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="agama" value="<?php echo htmlspecialchars($data['agama']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Pekerjaan</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="pekerjaan" value="<?php echo htmlspecialchars($data['pekerjaan']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">RT / RW</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" name="rt" value="<?php echo htmlspecialchars($data['rt']); ?>" <?php echo $readonly; ?>>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" name="rw" value="<?php echo htmlspecialchars($data['rw']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Status Perkawinan</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="status_perkawinan" value="<?php echo htmlspecialchars($data['status_perkawinan']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">No WA</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="no_wa" value="<?php echo htmlspecialchars($data['no_wa']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" <?php echo $readonly; ?>>
                            </div>
                        </div>
                        
                        <hr>
                        <h4><b>Akun Login (Bisa Diubah)</b></h4>
                        
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-6">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                            </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <input type="submit" name="Ubah" value="Simpan Perubahan" class="btn btn-primary">
                        <?php
                            $kembali = 'index.php'; // default
                            if ($level == 'Administrator') {
                                $kembali = '?page=admin';
                            } elseif ($level == 'Petugas') {
                                $kembali = '?page=petugas';
                            } elseif ($level == 'Lurah') {
                                $kembali = '?page=lurah';
                            } elseif ($level == 'Pemohon' || $level == 'Pengunjung') {
                                $kembali = '?page=pemohon';
                            }
                        ?>
                        <a href="<?php echo $kembali; ?>" title="Kembali" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
