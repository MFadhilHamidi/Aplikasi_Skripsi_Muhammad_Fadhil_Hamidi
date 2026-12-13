<?php
function isiAtauTitik($teks, $panjang = 40)
{
    return !empty(trim($teks)) ? $teks : str_repeat(".", $panjang);
}

function isiAtauTitik1($teks, $panjang = 81)
{
    return !empty(trim($teks)) ? $teks : str_repeat(".", $panjang);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $wali_nama      = isiAtauTitik1($_POST['wali_nama']);
    $wali_ttl       = isiAtauTitik1($_POST['wali_ttl']);
    $wali_agama     = isiAtauTitik1($_POST['wali_agama']);
    $wali_pekerjaan = isiAtauTitik1($_POST['wali_pekerjaan']);
    $wali_alamat    = isiAtauTitik1($_POST['wali_alamat']);
    $hubungan       = isiAtauTitik1($_POST['hubungan']);

    $nama           = isiAtauTitik1($_POST['nama']);
    $ttl            = isiAtauTitik1($_POST['ttl']);
    $agama          = isiAtauTitik1($_POST['agama']);
    $pekerjaan      = isiAtauTitik1($_POST['pekerjaan']);
    $alamat         = isiAtauTitik1($_POST['alamat']);

    $keperluan      = isiAtauTitik($_POST['keperluan'], 80);
    $saksi1         = isiAtauTitik($_POST['saksi1']);
    $saksi2         = isiAtauTitik($_POST['saksi2']);
    $ketua_rt       = isiAtauTitik($_POST['ketua_rt']);
    $nomor          = isiAtauTitik($_POST['nomor']);
    $tanggal        = isiAtauTitik($_POST['tanggal']);
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Cetak Surat Pernyataan</title>
        <style>
            body {
                font-family: "Times New Roman", serif;
                margin: 50px;
                line-height: 1.6;
                font-size: 14pt;
            }

            .center {
                text-align: center;
            }

            .dot-line {
                display: inline-block;
                border-bottom: 1px dotted black;
                /* garis titik bawah */
                min-width: 200px;
                /* panjang default, bisa disesuaikan */
                text-align: left;
            }

            .materai {
                position: absolute;
                /* bisa dikontrol bebas */
                width: 120px;
                height: 80px;
                border: 1px solid black;
                text-align: center;
                background: #fff;
                /* atur posisi di sini */
                top: 930px;
                /* jarak dari atas kertas */
                right: 300px;
                /* jarak dari kiri kertas */
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            td {
                vertical-align: top;
                padding: 2px;
            }

            .right {
                text-align: right
            }
        </style>
    </head>

    <body onload="window.print(); setTimeout(function(){ window.location.href='index.php?page=MyApp/form_surat'; }, 500);">


        <h3 class="center"><u>SURAT PERNYATAAN BELUM PERNAH MENIKAH</u></h3><br>

        <p>Yang bertanda tangan dibawah ini (Orang Tua / Wali):</p>
        <table>
            <tr>
                <td width="45%"><span style="margin-left:30px;"> 1. Nama</td></span>
                <td>: <?= $wali_nama ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">2. Tempat / Tanggal lahir (umur)</td></span>
                <td>: <?= $wali_ttl ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">3. Agama</td></span>
                <td>: <?= $wali_agama ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">4. Pekerjaan</td></span>
                <td>: <?= $wali_pekerjaan ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">5. Alamat</td></span>
                <td>: <?= $wali_alamat ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">6. Hubungan keluarga dengan yang diterangkan</td></span>
                <td>: <?= $hubungan ?></td>
            </tr>
        </table>

        <p>Menyatakan dengan sebenarnya :</p>
        <table>
            <tr>
                <td width="45%"><span style="margin-left:30px;">1. Nama dan Bin / Binti</td> </span>
                <td>: <?= $nama ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">2. Tempat / Tanggal lahir (umur)</td></span>
                <td>: <?= $ttl ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;" style="font-weight:bold;">3. Agama</td></span>
                <td>: <?= $agama ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;" style="font-weight:bold;">4. Pekerjaan</td></span>
                <td>: <?= $pekerjaan ?></td>
            </tr>
            <tr>
                <td><span style="margin-left:30px;">5. Alamat</td></span>
                <td>: <?= $alamat ?></td>
            </tr>
        </table>

        <p>Yang bersangkutan adalah benar-benar belum pernah Nikah / Kawin dan Surat Pernyataan ini dipergunakan </p>
        <p>untuk <?= $keperluan ?>......................................................................................</p>
        <p>................................................................................................................................................................................</p>
        <br>
        <p>Demikian Pernyataan ini saya buat dengan sebenarnya dan apabila dikemudian hari ternyata tidak benar, saya</p>
        <p></p> bersedia untuk dituntut sesuai dengan Peraturan dan Undang-undang yang berlaku.</p>

        <p><span style="margin-left:560px; margin-top: 30px; display:inline-block;">
                Banjarmasin, <?= str_repeat(".", 30) ?><br><br>
            </span></p>

        <p><span style="margin-left:600px; position:absolute;">
                Yang Menyatakan,<br><br>
            </span></p>

        <div class="materai">Materai<br>10.000,-</div>
        <br><br><br><br>

        <p><span style="margin-left:580px; margin-top:20px; position:absolute;">
                ........................................<br><br>
            </span></p>

        <p><span style="margin-left:580px; margin-top:10px; font-weight:bold; position:absolute;">
                ____________________<br><br>
            </span></p>

        <p><span style="margin-top: -40px; position:absolute;">Saksi :</span></p>
        <tr>
            <span style="margin-top: -15px; position:absolute;">
                <td>1. <?= $saksi1 ?></td>
                <td>: <?= str_repeat(".", 40) ?></td>
            </span>
        </tr>
        <table></table>
        <tr>
            <span style="margin-top:15px; position:absolute;">
                <td>2. <?= $saksi2 ?></td>
                <td>: <?= str_repeat(".", 40) ?></td>
            </span>
        </tr>

        <br><br>
        <p class="center" style="font-weight: bold;"><b>MENGETAHUI :</b></p>
        <table>
            <tr>
                <td width="50%">Ketua RT <?= $ketua_rt ?> Kel. Alalak Selatan<br>
                    Nomor : <?= $nomor ?><br>
                    Tanggal : <?= $tanggal ?><br><br><br><br><span style="margin-left: 50px;">
                        <?= str_repeat(".", 40) ?>
                    </span>
                    <span style="margin-left: -187px; margin-top:-1px; font-weight:bold; position:absolute;">
                        ____________________<br><br>
                    </span>
                </td>
                <td class="center">Lurah Alalak Selatan<br><br><br><br><br><br>
                    <?= str_repeat(".", 40) ?>
                    <span style="margin-left: -187px; margin-top:-1px; font-weight:bold; position:absolute;">
                        ____________________<br><br>
                    </span>
                </td>
            </tr>
        </table>

    </body>

    </html>
<?php
} else {
    // FORM INPUT
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Form Surat Pernyataan Belum Pernah Menikah</title>
        <style>
            label {
                display: block;
                margin-top: 10px;
            }

            input,
            textarea {
                width: 100%;
                padding: 6px;
                margin-top: 3px;
            }

            button {
                margin-top: 20px;
                padding: 10px 20px;
            }
        </style>
    </head>

    <body>
        <h2>Form Surat Pernyataan Belum Pernah Menikah</h2>
        <form method="POST">
            <h3>Data Orang Tua / Wali</h3>
            <label>Nama</label><input type="text" name="wali_nama">
            <label>Tempat / Tanggal Lahir (Umur)</label><input type="text" name="wali_ttl">
            <label>Agama</label><input type="text" name="wali_agama">
            <label>Pekerjaan</label><input type="text" name="wali_pekerjaan">
            <label>Alamat</label><textarea name="wali_alamat"></textarea>
            <label>Hubungan keluarga dengan yang diterangkan</label><input type="text" name="hubungan">

            <h3>Data yang Diterangkan</h3>
            <label>Nama dan Bin / Binti</label><input type="text" name="nama">
            <label>Tempat / Tanggal Lahir (Umur)</label><input type="text" name="ttl">
            <label>Agama</label><input type="text" name="agama">
            <label>Pekerjaan</label><input type="text" name="pekerjaan">
            <label>Alamat</label><textarea name="alamat"></textarea>

            <h3>Lainnya</h3>
            <label>Untuk keperluan</label><textarea name="keperluan"></textarea>
            <label>Saksi 1</label><input type="text" name="saksi1">
            <label>Saksi 2</label><input type="text" name="saksi2">
            <label>Ketua RT</label><input type="text" name="ketua_rt">
            <label>Nomor</label><input type="text" name="nomor">
            <label>Tanggal</label><input type="date" name="tanggal">

            <button type="submit">Cetak Surat</button>
        </form>
    </body>

    </html>
<?php } ?>