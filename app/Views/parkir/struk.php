<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir</title>
    <style>
        body { font-family: monospace; width: 300px; margin: 20px auto; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; }
        .btn-kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }
        .btn-kembali:hover {
            background-color: #0056b3;
        }
        .btn-cetak {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            border: none;
            cursor: pointer;
        }
        .btn-cetak:hover {
            background-color: #218838;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="center">
        <h3>STRUK PARKIR</h3>
        <p>Sistem Parkir Sederhana</p>
    </div>
    <div class="line"></div>
    <table>
        <tr><td>Plat Nomor</td><td>: <?= $parkir['plat_nomor'] ?></td></tr>
        <tr><td>Jenis</td><td>: <?= ucfirst($parkir['jenis_kendaraan']) ?></td></tr>
        <tr><td>Area</td><td>: <?= $parkir['nama_area'] ?? '-' ?></td></tr>
        <tr><td>Masuk</td><td>: <?= date('d/m/Y H:i', strtotime($parkir['waktu_masuk'])) ?></td></tr>
        <tr><td>Keluar</td><td>: <?= date('d/m/Y H:i', strtotime($parkir['waktu_keluar'])) ?></td></tr>
        <tr><td>Durasi</td><td>: <?= $parkir['durasi_jam'] ?> jam</td></tr>
        <tr><td>Petugas</td><td>: <?= $parkir['petugas'] ?? '-' ?></td></tr>
    </table>
    <div class="line"></div>
    <table>
        <tr><td><strong>TOTAL BAYAR</strong></td><td><strong>: Rp <?= number_format($parkir['biaya_total'], 0, ',', '.') ?></strong></td></tr>
    </table>
    <div class="line"></div>
    <div class="center">
        <p>Terima Kasih</p>
        <div class="no-print">
            <button onclick="window.print()" class="btn-cetak">🖨️ Cetak Struk</button>
            <br>
            <a href="<?= base_url('parkir') ?>" class="btn-kembali">← Kembali ke Daftar Parkir</a>
        </div>
    </div>
</body>
</html>
