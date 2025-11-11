<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Permohonan Cuti Besar</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            margin: 1.5cm;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-underline {
            text-decoration: underline;
        }
        .font-bold {
            font-weight: bold;
        }
        .font-italic {
            font-style: italic;
        }
        .header-title {
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
        }
        .header-subtitle {
            font-weight: bold;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-left: 20px; /* Menjorokkan tabel data diri */
        }
        .content-table td {
            padding: 2px 0;
        }
        .content-table .label {
            width: 150px; /* Lebar kolom label */
            vertical-align: top;
        }
        .content-table .separator {
            width: 15px; /* Lebar kolom titik dua */
            vertical-align: top;
        }
        .content-table .value {
            vertical-align: top;
        }
        .signature-container {
            width: 100%;
            margin-top: 30px;
        }
        .signature-box {
            display: inline-block;
            width: 49%;
            text-align: center;
            vertical-align: top;
        }
        .signature-space {
            height: 60px;
        }
        .footer-note {
            margin-top: 50px;
            font-size: 10pt;
        }
        .logo-container {
            position: absolute;
            top: 1cm;
            left: 1.5cm;
        }
        .logo {
            width: 60px; /* Sesuaikan ukuran logo */
        }
        .header-block {
            text-align: center;
            margin-bottom: 20px;
        }
        .address-block {
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- Logo bisa ditambahkan di sini jika ada file gambarnya -->
    <!-- <div class="logo-container">
        <img src="/path/to/your/logo.png" alt="Logo" class="logo">
    </div> -->

    <div class="header-block">
        <div class="header-title">PERMOHONAN CUTI BESAR</div>
        <div class="header-subtitle">PEGAWAI RS PKU MUHAMMADIYAH GAMPING-SLEMAN</div>
    </div>

    <div class="text-right">
        Sleman, <?= esc($tanggal_surat) ?>
    </div>

    <div class="address-block">
        <table>
            <tr>
                <td style="width: 80px;">Hal</td>
                <td>: <span class="font-bold text-underline">Permohonan Cuti Besar</span></td>
            </tr>
        </table>
        <br>
        Kepada Yth.<br>
        BPH RS PKU Muhammadiyah Gamping<br>
        melalui Direktur RS PKU Muhammadiyah Gamping
    </div>

    <p class="font-bold font-italic">Assalamu'alaikum wr.wb.</p>

    <p>Yang bertandatangan dibawah ini saya :</p>

    <table class="content-table">
        <tr>
            <td class="label">Nama</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($nama) ?></td>
        </tr>
        <tr>
            <td class="label">NIK/NBM</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($nik_nbm) ?></td>
        </tr>
        <tr>
            <td class="label">Pangkat/Gol.Rung</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($pangkat) ?></td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($jabatan) ?></td>
        </tr>
        <tr>
            <td class="label">Unit Kerja</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($unit_kerja) ?></td>
        </tr>
    </table>

    <p>
        Dengan ini mengajukan permohonan cuti besar selama 01 (satu) bulan terhitung mulai tanggal 01
        bulan <?= esc($tanggal_mulai_bln) ?> tahun <?= esc($tanggal_mulai_thn) ?> sampai dengan
        tanggal <?= esc($tanggal_selesai_tgl) ?> bulan <?= esc($tanggal_selesai_bln) ?> tahun <?= esc($tanggal_selesai_thn) ?>.
        Selama menjalankan cuti besar jika ada hal-hal mendesak saya bisa dihubungi di ;
    </p>

    <table class="content-table">
        <tr>
            <td class="label">Alamat</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($alamat) ?></td>
        </tr>
        <tr>
            <td class="label">No Hp</td>
            <td class="separator">:</td>
            <td class="value"><?= esc($no_hp) ?></td>
        </tr>
    </table>

    <p>Demikian permohonan ini saya buat dengan sebenar-benarnya, atas perhatian dan terkabulnya disampaikan banyak terima kasih.</p>
    <p class="font-bold font-italic">Wassalamu'alaikum wr.wb.</p>

    <div class="signature-container">
        <div class="signature-box">
            <p>Hormat saya,</p>
            <div class="signature-space"></div>
            <p>( <?= esc($nama) ?> )</p>
        </div>
        <div class="signature-box">
            <p>Menyetujui,<br>Atasan Langsung</p>
            <div class="signature-space"></div>
            <p>(...............................)</p>
        </div>
    </div>

    <div class="text-center" style="margin-top: 30px;">
        <p>Mengetahui,<br>Manajer</p>
        <div class="signature-space"></div>
        <p>(...............................)</p>
    </div>

    <div class="footer-note">
        <p><span class="font-bold">NB :</span> Cuti besar dimulai tanggal 01 s.d akhir bulan, pada bulan tsb</p>
    </div>

</body>
</html>