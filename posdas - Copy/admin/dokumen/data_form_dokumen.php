<?php
include "inc/koneksi.php";
?>

<section class="content-header">
    <h1 style="text-align:center;">
        Data Form Dokumen
    </h1>
    <ol class="breadcrumb">
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                <b>Kelurahan Alalak Selatan</b>
            </a>
        </li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="?page=form_dokumen" title="Tambah Data" class="btn btn-primary">
                <i class="glyphicon glyphicon-plus"></i> Tambah Form Dokumen
            </a>
        </div>

        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Wali</th>
                            <th>Hubungan</th>
                            <th>Nama Diterangkan</th>
                            <th>Keperluan</th>
                            <th>Tanggal</th>
                            <th>Ketua RT</th>
                            <th>Kelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = $koneksi->query("SELECT * FROM tb_form_dokumen ORDER BY id_form DESC");
                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['wali_nama']; ?></td>
                                <td><?php echo $data['hubungan']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['keperluan']; ?></td>
                                <td><?php echo $data['tanggal']; ?></td>
                                <td><?php echo $data['ketua_rt']; ?></td>
                                <td>
                                    <a href="?page=MyApp/view_form_dokumen&id=<?php echo $data['id_form']; ?>"
                                        title="Lihat Detail" class="btn btn-info btn-sm">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>

                                    <a href="?page=edit_form_dokumen&id=<?php echo $data['id_form']; ?>"
                                        title="Edit" class="btn btn-success btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="?page=del_form_dokumen&id=<?php echo $data['id_form']; ?>"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        title="Hapus" class="btn btn-danger btn-sm">
                                        <i class="glyphicon glyphicon-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>