<?php
if (isset($_POST['id']) && isset($_POST['status'])) {
	$id = $_POST['id'];
	$status = $_POST['status'];

	$sql_update = "UPDATE tb_pengaduan SET status='$status' WHERE id_pengaduan='$id'";
	$query_update = mysqli_query($koneksi, $sql_update);

	if ($query_update) {
		echo "<script>
            Swal.fire({title: 'Status Diperbarui', text: 'Status pengaduan telah diubah.', icon: 'success', confirmButtonText: 'OK'
            }).then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengaduan'; } })
        </script>";
	} else {
		echo "<script>
            Swal.fire({title: 'Gagal Memperbarui', text: 'Silahkan coba kembali', icon: 'error', confirmButtonText: 'OK'
            }).then((result) => { if (result.value) { window.location = 'index.php?page=MyApp/data_pengaduan'; } })
        </script>";
	}
} else {
	echo "<script>window.location = 'index.php?page=MyApp/data_pengaduan';</script>";
}
?>
