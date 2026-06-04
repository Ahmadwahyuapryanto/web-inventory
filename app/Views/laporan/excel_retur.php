<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Retur</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #e74a3b; color: white; }
        h2, h3 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>UD JAYA LESTARI</h2>
    <h3>Laporan Retur Barang</h3>
    <p style="text-align: center;">Periode: <?= tgl_indo($start) ?> s/d <?= tgl_indo($end) ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Retur</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Jenis</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($retur as $r): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $r['no_retur'] ?></td>
                <td><?= $r['tanggal_retur'] ?></td>
                <td><?= $r['nama_barang'] ?></td>
                <td><?= $r['jumlah_retur'] ?></td>
                <td><?= $r['jenis_retur'] == 'masuk' ? 'Retur Masuk' : 'Retur Keluar' ?></td>
                <td><?= $r['keterangan'] ?? '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
