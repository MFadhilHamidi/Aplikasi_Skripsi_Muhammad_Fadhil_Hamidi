<?php
// === Fungsi aman menampilkan teks atau strip ===
function safe($text)
{
    return htmlspecialchars($text ?? '-', ENT_QUOTES, 'UTF-8');
}

// === File JSON history ===
$history_file = 'history_rumah.json';

// === Hapus data jika ada request GET delete ===
if (isset($_GET['delete'])) {
    $index = (int) $_GET['delete'];
    if (file_exists($history_file)) {
        $data = json_decode(file_get_contents($history_file), true);
        if (isset($data[$index])) {
            unset($data[$index]);
            $data = array_values($data);
            file_put_contents($history_file, json_encode($data, JSON_PRETTY_PRINT));
        }
    }
    header("Location: ?page=MyApp/history_rumah");
    exit;
}

// === Ambil semua data ===
$entries = [];
if (file_exists($history_file)) {
    $json = file_get_contents($history_file);
    $entries = json_decode($json, true);
    if (!is_array($entries)) $entries = [];
}

// --- Normalize entries: ensure every entry has expected keys (prevents undefined in JS)
$normalized = [];
foreach ($entries as $e) {
    $normalized[] = [
        'nomor_surat'   => isset($e['nomor_surat']) ? $e['nomor_surat'] : '',
        'tanggal_surat' => isset($e['tanggal_surat']) ? $e['tanggal_surat'] : '',
        'nama'          => isset($e['nama']) ? $e['nama'] : '',
        'ttl'           => isset($e['ttl']) ? $e['ttl'] : '',
        'jenkel'        => isset($e['jenkel']) ? $e['jenkel'] : '',
        'suku'          => isset($e['suku']) ? $e['suku'] : '',
        'agama'         => isset($e['agama']) ? $e['agama'] : '',
        'status'        => isset($e['status']) ? $e['status'] : '',
        'pekerjaan'     => isset($e['pekerjaan']) ? $e['pekerjaan'] : '',
        'nik'           => isset($e['nik']) ? $e['nik'] : '',
        'alamat'        => isset($e['alamat']) ? $e['alamat'] : '',
        'keterangan'    => isset($e['keterangan']) ? $e['keterangan'] : '',
        'keperluan'     => isset($e['keperluan']) ? $e['keperluan'] : '',
        'created_at'    => isset($e['created_at']) ? $e['created_at'] : '',
        // add other keys here if needed
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Surat Keterangan Belum Memiliki Rumah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .actions a {
            display: block;
            margin: 5px 0;
            /* <-- add spacing between each button */
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            text-align: center;
            font-size: 14px;
        }

        .btn-view {
            background-color: #17a2b8;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .btn-print {
            background-color: #28a745;
        }

        .btn-view:hover {
            background-color: #138496;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-print:hover {
            background-color: #218838;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="top-menu">
        <a href="?page=MyApp/cetak_surat_rumah" class="btn-back">⬅ Kembali ke Form Surat</a>
    </div>

    <h2>📜 Riwayat Surat Keterangan Belum Memiliki Rumah</h2>

    <?php if (count($normalized) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Surat</th>
                    <th>Nomor Surat</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Keperluan</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($normalized as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= safe($item['tanggal_surat']) ?></td>
                        <td><?= safe($item['nomor_surat']) ?></td>
                        <td><?= safe($item['nama']) ?></td>
                        <td><?= safe($item['alamat']) ?></td>
                        <td><?= safe($item['keperluan']) ?></td>
                        <td><?= safe($item['created_at']) ?></td>
                        <td class="actions">
                            <a href="#" class="btn-view" onclick="showDetails(<?= $i ?>)">Lihat</a>
                            <a href="?page=MyApp/history_rumah&delete=<?= $i ?>" class="btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            <!-- Cetak: you can change the target to your print handler, e.g. pass index -->
                            <a href="?page=MyApp/cetak_surat_rumah&print_id=<?= $i ?>" class="btn-print">Cetak</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <script>
            // Use the normalized PHP array for JS
            const data = <?= json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?>;

            function safeText(v) {
                // return dash if empty or undefined
                return (v === undefined || v === null || String(v).trim() === '') ? '-' : String(v);
            }

            function showDetails(index) {
                const item = data[index] || {};
                let msg = `
📄 DETAIL SURAT

Nomor Surat: ${safeText(item.nomor_surat)}
Tanggal Surat: ${safeText(item.tanggal_surat)}
Nama: ${safeText(item.nama)}
Tempat/Tgl Lahir: ${safeText(item.ttl)}
Jenis Kelamin: ${safeText(item.jenkel)}
Suku/Bangsa: ${safeText(item.suku)}
Agama: ${safeText(item.agama)}
Status: ${safeText(item.status)}
Pekerjaan: ${safeText(item.pekerjaan)}
Nomor KTP/SIM: ${safeText(item.nik)}
Alamat: ${safeText(item.alamat)}
Keterangan: ${safeText(item.keterangan)}
Keperluan: ${safeText(item.keperluan)}
Dibuat Pada: ${safeText(item.created_at)}
`;
                alert(msg);
            }
        </script>
    <?php else: ?>
        <div class="empty">Belum ada data riwayat surat.</div>
    <?php endif; ?>
</body>

</html>