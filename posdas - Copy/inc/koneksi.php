<?php
// Konfigurasi database
$host     = "localhost";   // host server
$user     = "root";        // username MySQL
$pass     = "";            // password MySQL (kosong default XAMPP)
$db       = "data_posdas_skripsi"; // nama database

// Membuat koneksi dengan OOP MySQLi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_errno) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

// Set charset UTF-8 (penting untuk data teks)
$koneksi->set_charset("utf8");

// --- AUTO-CLEANUP EXPIRED REJECTIONS ---
// Menghapus berkas yang ditolak setelah 1 hari
if (!function_exists('cleanup_expired_rejections')) {
    function cleanup_expired_rejections($koneksi) {
        $tables = [
            'tb_data_mampu' => ['id_mampu', ['fotocopy_ktp', 'fotocopy_kk', 'surat_rt', 'saksi_1', 'saksi_2', 'surat_miskin']],
            'tb_data_rumah' => ['id_rumah', ['fotocopy_ktp', 'fotocopy_kk', 'surat_rt']],
            'tb_data_bnikah' => ['id_bnikah', ['fotocopy_ktp', 'fotocopy_kk', 'surat_rt', 'ktp_bersangkutan', 'kk_bersangkutan', 'saksi_1', 'saksi_2']],
            'tb_data_mati' => ['id_mati', ['fotocopy_ktp', 'fotocopy_kk', 'surat_rt', 'ktp_pelapor', 'saksi_1']]
        ];

        $upload_dir = __DIR__ . '/../uploads/';

        foreach ($tables as $table => $config) {
            $id_col = $config[0];
            $file_cols = $config[1];

            // Cari data yang statusnya 'denied' dan sudah lebih dari 1 hari
            $sql = "SELECT * FROM $table WHERE status = 'denied' AND rejected_at < NOW() - INTERVAL 1 DAY";
            $res = $koneksi->query($sql);
            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    // Hapus file fisik
                    foreach ($file_cols as $col) {
                        if (!empty($row[$col])) {
                            $file_path = $upload_dir . $row[$col];
                            if (file_exists($file_path)) {
                                @unlink($file_path);
                            }
                        }
                    }
                    // Hapus row dari database
                    $del_id = $row[$id_col];
                    $koneksi->query("DELETE FROM $table WHERE $id_col = '$del_id'");
                }
            }
        }
    }
}

// Jalankan cleanup setiap kali koneksi dipanggil
cleanup_expired_rejections($koneksi);

// Fungsi untuk mengirim notifikasi WA
if (!function_exists('kirim_notif_wa')) {
    function kirim_notif_wa($koneksi, $table, $id_col, $id_val) {
        $q = $koneksi->query("SELECT id_pengguna FROM $table WHERE $id_col='$id_val'");
        if($q && $q->num_rows > 0) {
            $id_pengguna = $q->fetch_assoc()['id_pengguna'];
            $q_wa = $koneksi->query("SELECT no_wa FROM tb_pengguna WHERE id_pengguna='$id_pengguna'");
            if($q_wa && $q_wa->num_rows > 0) {
                $no_wa = $q_wa->fetch_assoc()['no_wa'];
                if(!empty($no_wa)) {
                    $pesan = "Informasi dari website Kelurahan Alalak Selatan : Bahwa Surat Keterangan sudah bisa di cetak. Sekalian lagi dari kami terima kasih telah menggunakan pelayanan kami.";
                    $token = 'TOKEN_FONNTE_ANDA'; // Silakan ganti dengan token Fonnte Anda
                    if(substr($no_wa, 0, 1) == '0') $no_wa = '62' . substr($no_wa, 1);
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                      CURLOPT_URL => 'https://api.fonnte.com/send',
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_ENCODING => '',
                      CURLOPT_MAXREDIRS => 10,
                      CURLOPT_TIMEOUT => 0,
                      CURLOPT_FOLLOWLOCATION => true,
                      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                      CURLOPT_CUSTOMREQUEST => 'POST',
                      CURLOPT_POSTFIELDS => array('target' => $no_wa,'message' => $pesan,'countryCode' => '62'),
                      CURLOPT_HTTPHEADER => array("Authorization: $token"),
                    ));
                    curl_exec($curl);
                    curl_close($curl);
                }
            }
        }
    }
}

// Fungsi untuk mengirim notifikasi Telegram
if (!function_exists('kirim_notif_telegram')) {
    function kirim_notif_telegram($koneksi, $table, $id_col, $id_val) {
        $q = $koneksi->query("SELECT id_pengguna FROM $table WHERE $id_col='$id_val'");
        if($q && $q->num_rows > 0) {
            $id_pengguna = $q->fetch_assoc()['id_pengguna'];
            $q_wa = $koneksi->query("SELECT no_wa FROM tb_pengguna WHERE id_pengguna='$id_pengguna'");
            if($q_wa && $q_wa->num_rows > 0) {
                $no_wa = $q_wa->fetch_assoc()['no_wa'];
                if(!empty($no_wa)) {
                    $pesan = urlencode("Informasi dari website Kelurahan Alalak Selatan : Bahwa Surat Keterangan sudah bisa di cetak. Sekalian lagi dari kami terima kasih telah menggunakan pelayanan kami.");
                    $token = ''; // Ganti dengan token bot Telegram dari BotFather
                    
                    // Note: Menggunakan nomor WA sebagai chat_id sesuai request,
                    // Walaupun Telegram API resminya membutuhkan chat_id.
                    $chat_id = $no_wa; 
                    
                    $url = "https://api.telegram.org/bot" . $token . "/sendMessage?chat_id=" . $chat_id . "&text=" . $pesan;
                    
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                      CURLOPT_URL => $url,
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_ENCODING => '',
                      CURLOPT_MAXREDIRS => 10,
                      CURLOPT_TIMEOUT => 0,
                      CURLOPT_FOLLOWLOCATION => true,
                      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                      CURLOPT_CUSTOMREQUEST => 'GET',
                    ));
                    curl_exec($curl);
                    curl_close($curl);
                }
            }
        }
    }
}


// Dummy function for kirim_notif_email to prevent undefined function error
if (!function_exists('kirim_notif_email')) {
    function kirim_notif_email($koneksi, $table, $id_col, $id_val) {
        // Implementasi email bisa ditambahkan di sini nantinya
        return true;
    }
}
