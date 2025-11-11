<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pengajuan Cuti Besar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
            color: #495057;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .main-container {
            background-color: #fff;
            padding: 40px 50px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
        }
        h1 {
            color: #343a40;
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 500;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .button {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 15px 30px;
            text-align: center;
            text-decoration: none;
            display: block;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            width: 100%;
            box-sizing: border-box; /* Tambahkan ini agar padding tidak menambah lebar */
        }
        .button:hover {
            background-color: #0056b3;
        }
        .button-container {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 10px; /* Jarak antar tombol */
        }
        .button.back {
            background-color: #6c757d;
        }
        .button.back:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h1>Form Pengajuan Cuti Besar</h1>
        <form action="<?= site_url('cuti-besar/generate') ?>" method="post" target="_blank">
            <?= csrf_field() ?>
            <div class="form-group"><label for="nama">Nama</label><input type="text" id="nama" name="nama" required></div>
            <div class="form-group"><label for="nik_nbm">NIK/NBM</label><input type="text" id="nik_nbm" name="nik_nbm" required></div>
            <div class="form-group"><label for="pangkat">Pangkat/Gol. Ruang</label><input type="text" id="pangkat" name="pangkat" required></div>
            <div class="form-group"><label for="jabatan">Jabatan</label><input type="text" id="jabatan" name="jabatan" required></div>
            <div class="form-group"><label for="unit_kerja">Unit Kerja</label><input type="text" id="unit_kerja" name="unit_kerja" required></div>
            <div class="form-group"><label for="tanggal_mulai">Tanggal Mulai Cuti</label><input type="date" id="tanggal_mulai" name="tanggal_mulai" required></div>
            <div class="form-group"><label for="tanggal_selesai">Tanggal Selesai Cuti</label><input type="date" id="tanggal_selesai" name="tanggal_selesai" required></div>
            <div class="form-group"><label for="alamat">Alamat Selama Cuti</label><input type="text" id="alamat" name="alamat" required></div>
            <div class="form-group"><label for="no_hp">No. HP</label><input type="text" id="no_hp" name="no_hp" required></div>
            <div class="button-container">
                <button type="submit" class="button">Generate Dokumen</button>
                <a href="<?= site_url('/') ?>" class="button back">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>