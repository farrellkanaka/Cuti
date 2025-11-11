<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pratinjau Dokumen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            margin: 0;
            background-color: #525659; /* Warna latar belakang lebih gelap untuk kontras */
            color: #495057;
            display: flex;
            flex-direction: column; /* Mengatur layout secara vertikal */
            height: 100vh; /* Tinggi penuh */
        }
        .top-bar {
            background-color: #fff;
            padding: 10px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
            z-index: 10;
        }
        .top-bar h1 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 500;
        }
        .top-bar .actions {
            display: flex;
            gap: 15px;
        }
        .button {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #0056b3;
        }
        .button.back {
            background-color: #6c757d;
        }
        .button.back:hover {
            background-color: #5a6268;
        }
        .pdf-viewer {
            flex-grow: 1; /* Mengisi sisa ruang yang tersedia */
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>Pratinjau Dokumen</h1>
        <div class="actions">
            <a href="<?= esc($download_url) ?>" class="button" download>Unduh PDF</a>
            <a href="<?= site_url('cuti-besar') ?>" class="button back">Kembali ke Form</a>
        </div>
    </div>

    <iframe src="<?= esc($download_url) ?>" class="pdf-viewer" frameborder="0"></iframe>

</body>
</html>