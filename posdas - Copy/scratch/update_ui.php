<?php
$files = [
    'c:\Xampp New\htdocs\posdas - Copy\admin\mampu\data_mampu.php' => [
        'title' => 'PELAYANAN SURAT TIDAK MAMPU (SKTM)',
        'icon' => 'fa-file-text-o',
        'table' => 'tb_data_mampu',
        'id_field' => 'id_mampu',
    ],
    'c:\Xampp New\htdocs\posdas - Copy\admin\mati\data_mati.php' => [
        'title' => 'PELAYANAN SURAT KEMATIAN',
        'icon' => 'fa-bed',
        'table' => 'tb_data_mati',
        'id_field' => 'id_mati',
    ],
    'c:\Xampp New\htdocs\posdas - Copy\admin\bnikah\data_bnikah.php' => [
        'title' => 'PELAYANAN SURAT BELUM PERNAH NIKAH',
        'icon' => 'fa-heart',
        'table' => 'tb_data_bnikah',
        'id_field' => 'id_bnikah',
    ]
];

$css_to_add = <<<CSS
    /* Global & Admin Styles */
    .v-header { display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 25px; color: #333; }
    .v-header i { font-size: 30px; color: #3c8dbc; }
    .v-header h3 { font-weight: 700; margin: 0; text-transform: uppercase; letter-spacing: 1px; }

    .stats-container { display: flex; gap: 20px; margin-bottom: 30px; }
    .stat-box-v { flex: 1; background: #fff; border-radius: 12px; display: flex; align-items: center; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); position: relative; overflow: hidden; }
    .stat-box-v .icon-v { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: white; margin-right: 20px; }
    .stat-box-v .info-v h4 { margin: 0; font-size: 13px; font-weight: 700; color: #777; text-transform: uppercase; }
    .stat-box-v .info-v h3 { margin: 5px 0 0; font-size: 28px; font-weight: 800; color: #333; }
    .bg-v-total { background: #00c0ef; } .bg-v-waiting { background: #f39c12; } .bg-v-ready { background: #00a65a; }

    /* Pemohon Premium Styles */
    .progress-tracker-container { background: #fff; border-radius: 15px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e0e0e0; }
    .tracker { display: flex; align-items: center; justify-content: space-between; margin-top: 20px; padding: 0 20px; }
    .step { display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2; }
    .step-icon { width: 45px; height: 45px; border-radius: 50%; background: #fff; border: 3px solid #ccc; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #ccc; font-size: 18px; transition: all 0.3s; }
    .step.active .step-icon { border-color: #28a745; color: #28a745; }
    .step-label { margin-top: 10px; font-size: 13px; font-weight: 600; color: #888; }
    .step.active .step-label { color: #28a745; }
    .step-line { flex: 1; height: 4px; background: #ccc; margin: 0 -20px; position: relative; top: -15px; z-index: 1; transition: all 0.3s; }
    .step-line.active { background: #28a745; }

    .stat-card-p { border-radius: 12px; display: flex; align-items: center; padding: 20px; color: white; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .stat-card-p .icon-p { font-size: 40px; margin-right: 20px; opacity: 0.8; }
    .stat-card-p .label-p { font-size: 12px; font-weight: 700; opacity: 0.9; letter-spacing: 1px; }
    .stat-card-p .value-p { font-size: 32px; font-weight: 800; line-height: 1; margin-top: 5px; }
    .bg-p-blue { background: linear-gradient(135deg, #00c6ff, #0072ff); }
    .bg-p-orange { background: linear-gradient(135deg, #f6d365, #fda085); }
    .bg-p-green { background: linear-gradient(135deg, #11998e, #38ef7d); }

CSS;

foreach ($files as $file => $data) {
    $content = file_get_contents($file);
    
    // 1. Inject CSS
    if (strpos($content, '.v-header {') === false) {
        $content = preg_replace('/<style>/', "<style>\n" . $css_to_add, $content);
    }
    
    // 2. Add PHP tracking logic if missing
    if (strpos($content, '$step1 = $step2 = $step3 = $step4') === false) {
        $php_tracker = <<<PHP
    // Tracker logic added
    \$res_latest = \$koneksi->query("SELECT status FROM {$data['table']} WHERE id_pengguna = '\$id_user' ORDER BY {$data['id_field']} DESC LIMIT 1");
    \$latest = \$res_latest->fetch_assoc();
    \$latest_status = \$latest ? \$latest['status'] : '';

    \$step1 = \$step2 = \$step3 = \$step4 = '';
    if (\$latest_status) {
        \$step1 = 'active'; 
        if (in_array(\$latest_status, ['menunggu', 'accepted', 'pelayanan_cetak', 'pelayanan_pending'])) {
            \$step2 = 'active';
        }
        if (in_array(\$latest_status, ['pelayanan_cetak', 'pelayanan_pending', 'accepted'])) {
            \$step3 = 'active';
        }
        if (in_array(\$latest_status, ['accepted', 'pelayanan_cetak', 'selesai'])) {
            \$step4 = 'active';
        }
    }

PHP;
        $content = preg_replace('/(\$stats_p = \$res_p->fetch_assoc\(\);[\r\n\s]*)}[\r\n\s]*\?>/', "$1\n$php_tracker}\n?>", $content);
    }

    // 3. Replace HTML (Header & Stats)
    $html_replacement = <<<HTML
<section class="content">
    
    <!-- Header Page -->
    <div class="v-header">
        <i class="fa {$data['icon']}"></i>
        <h3>{$data['title']}</h3>
    </div>

    <?php if (is_admin_or_petugas(\$level)): ?>
        <!-- Statistics Dashboard Admin -->
        <div class="stats-container">
            <div class="stat-box-v">
                <div class="icon-v bg-v-total"><i class="fa {$data['icon']}"></i></div>
                <div class="info-v">
                    <h4>TOTAL DATA</h4>
                    <h3><?= \$stats['total'] ?></h3>
                </div>
            </div>
            <div class="stat-box-v">
                <div class="icon-v bg-v-waiting"><i class="fa fa-clock-o"></i></div>
                <div class="info-v">
                    <h4>MENUNGGU VERIFIKASI</h4>
                    <h3><?= \$stats['waiting'] ?></h3>
                </div>
            </div>
            <div class="stat-box-v">
                <div class="icon-v bg-v-ready"><i class="fa fa-print"></i></div>
                <div class="info-v">
                    <h4>SIAP CETAK</h4>
                    <h3><?= \$stats['ready'] ?></h3>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Progress Tracker Pemohon -->
        <div class="progress-tracker-container">
            <div class="text-center mb-3">
                <h5 style="font-weight: 700; color: #555;"><i class="fa fa-map-marker"></i> Melacak Pengajuan Terakhir Anda</h5>
            </div>
            <div class="tracker">
                <div class="step <?= \$step1 ?>">
                    <div class="step-icon">1</div>
                    <div class="step-label">Pengajuan</div>
                </div>
                <div class="step-line <?= \$step2 ?>"></div>
                <div class="step <?= \$step2 ?>">
                    <div class="step-icon">2</div>
                    <div class="step-label">Verifikasi</div>
                </div>
                <div class="step-line <?= \$step3 ?>"></div>
                <div class="step <?= \$step3 ?>">
                    <div class="step-icon">3</div>
                    <div class="step-label">Pencetakan</div>
                </div>
                <div class="step-line <?= \$step4 ?>"></div>
                <div class="step <?= \$step4 ?>">
                    <div class="step-icon">4</div>
                    <div class="step-label">Siap Cetak</div>
                </div>
            </div>
        </div>

        <!-- Stats Pemohon -->
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card-p bg-p-blue">
                    <div class="icon-p"><i class="fa fa-files-o"></i></div>
                    <div class="info-p">
                        <div class="label-p">TOTAL PENGAJUAN</div>
                        <div class="value-p"><?= \$stats_p['total'] ?: 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-p bg-p-orange">
                    <div class="icon-p"><i class="fa fa-hourglass-half"></i></div>
                    <div class="info-p">
                        <div class="label-p">SEDANG DIPROSES</div>
                        <div class="value-p"><?= \$stats_p['proses'] ?: 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-p bg-p-green">
                    <div class="icon-p"><i class="fa fa-check-circle"></i></div>
                    <div class="info-p">
                        <div class="label-p">SELESAI / SESUAI</div>
                        <div class="value-p"><?= \$stats_p['selesai'] ?: 0 ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
HTML;

    $pattern = '/<section class="content">[\s\S]*?(?=<\?php if \(!is_admin_or_petugas\(\$level\)\): \?>\s*<!-- Form -->)/i';
    
    $content = preg_replace($pattern, $html_replacement . "\n\n    ", $content);
    
    file_put_contents($file, $content);
}
echo "Done.";
?>
