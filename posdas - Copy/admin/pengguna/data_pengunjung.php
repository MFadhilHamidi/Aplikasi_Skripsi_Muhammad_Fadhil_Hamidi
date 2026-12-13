<section class="content-header">
    <h1 style="color: black;">
        Mengetahui Petugas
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
    <div class="box box-primary">

        <!-- Hapus tombol tambah -->

        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Jenis Kelamin</th>
                            <th>No. WA</th>
                            <th>Level</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        // Only show Petugas
                        $sql = $koneksi->query("
                            SELECT nama_pengguna, jenis_kelamin, no_wa, level
                            FROM tb_pengguna
                            WHERE level = 'Petugas'
                            ORDER BY id_pengguna ASC
                        ");

                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $data['nama_pengguna']; ?></td>
                                <td><?= $data['jenis_kelamin']; ?></td>
                                <td><?= $data['no_wa']; ?></td>
                                <td><?= $data['level']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</section>