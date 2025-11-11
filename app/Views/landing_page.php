<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Cuti</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            margin: 0;
            height: 100vh;
            background-color: #f4f6f9;
            color: #495057;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .main-container {
            background-color: #fff;
            padding: 40px 50px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #343a40;
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 500;
        }
        .button-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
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
            min-width: 250px;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="main-container">
        <h1>Pengajuan Cuti</h1>
        <div class="button-container">
            <a href="<?= site_url('cuti-besar') ?>" class="button">Cuti Besar</a>
            <a href="<?= site_url('cuti-alasan-penting') ?>" class="button">Cuti Alasan Penting</a>
            <a href="<?= site_url('cuti-haji') ?>" class="button">Cuti Haji</a>
            <a href="<?= site_url('cuti-umroh') ?>" class="button">Cuti Umroh</a>
            <a href="<?= site_url('tidak-cuti') ?>" class="button">Tidak Mengambil Cuti</a>
        </div>
    </div>



</body>
</html>