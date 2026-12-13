<section class="content-header">
    <h1 style="text-align:center;">
        Data Surat Pernyataan
    </h1>
    <ol class="breadcrumb">
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                <b>E-Perpustakaan</b>
            </a>
        </li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="?page=MyApp/add_surat" title="Tambah Data" class="btn btn-primary">
                <i class="glyphicon glyphicon-plus"></i> Tambah Data</a>
        </div>
        <!-- /.box-header -->

        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Surat</th>
                            <th>Nama Wali</th>
                            <th>Nama yang Dinyatakan</th>
                            <th>Keperluan</th>
                            <th>Tanggal</th>
                            <th>Kelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = $koneksi->query("SELECT * FROM tb_surat_pernyataan ORDER BY id_surat DESC");
                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['id_surat']; ?></td>
                                <td><?php echo $data['wali_nama']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['keperluan']; ?></td>
                                <td><?php echo $data['tanggal']; ?></td>
                                <td>
                                    <!-- tombol edit -->
                                    <a href="?page=MyApp/edit_surat&kode=<?php echo $data['id_surat']; ?>"
                                        title="Ubah" class="btn btn-success btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>

                                    <!-- tombol hapus -->
                                    <a href="?page=MyApp/del_surat&kode=<?php echo $data['id_surat']; ?>"
                                        onclick="return confirm('Yakin Hapus Data Ini ?')"
                                        title="Hapus" class="btn btn-danger btn-sm">
                                        <i class="glyphicon glyphicon-trash"></i>
                                    </a>

                                    <!-- tombol cetak -->
                                    <a href="admin/surat/cetak_surat.php?id=<?php echo $data['id_surat']; ?>"
                                        target="_blank"
                                        title="Cetak" class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-print"></i>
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