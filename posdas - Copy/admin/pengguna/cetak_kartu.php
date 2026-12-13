<?php
include "../../inc/koneksi.php";

if (isset($_GET['kode'])) {
    $kode = $_GET['kode'];
    $sql = $koneksi->query("SELECT * FROM tb_pengguna WHERE id_pengguna='$kode'");
    $data = $sql->fetch_assoc();
} else {
    echo "ID Pengguna tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak ID Card Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .id-card-wrapper {
            background: #fff;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            overflow: hidden;
            border: 2px solid #333;
        }
        .id-card-header {
            background-color: #007bff;
            color: #fff;
            text-align: center;
            padding: 15px 0;
        }
        .id-card-header h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .id-card-body {
            padding: 20px;
        }
        .id-card-body table {
            width: 100%;
        }
        .id-card-body table td {
            padding: 8px 0;
            font-size: 16px;
        }
        .id-card-body table td:first-child {
            font-weight: bold;
            width: 40%;
        }
        .id-card-footer {
            background-color: #f9f9f9;
            text-align: center;
            padding: 10px 0;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #ddd;
        }
        @page {
            size: 352px 230px;
            margin: 0;
        }
        @media print {
            html, body {
                width: 352px;
                height: 230px;
                background-color: #fff;
                margin: 0 !important;
                padding: 0 !important;
                display: block;
                overflow: hidden;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .id-card-wrapper {
                box-shadow: none;
                margin: 0;
                border: none;
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                border-radius: 0;
                page-break-after: avoid;
                page-break-before: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<div class="id-card-wrapper">
    <div class="id-card-header">
        <h2>ID Card Pengguna</h2>
    </div>
    <div class="id-card-body">
        <table>
            <tr>
                <td>Nama</td>
                <td>: <?= $data['nama_pengguna']; ?></td>
            </tr>
            <tr>
                <td>Username</td>
                <td>: <?= $data['username']; ?></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>: <?= base64_decode($data['password']); ?></td>
            </tr>
        </table>
    </div>
    <div class="id-card-footer">
        Gunakan ID Card ini untuk login ke sistem.
    </div>
</div>

<script>
    window.onafterprint = function() {
        window.history.back();
    };
    window.print();
</script>

</body>
</html>
