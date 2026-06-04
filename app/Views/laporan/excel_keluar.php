<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f6c23e; color: white; }
        h2, h3 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>UD JAYA LESTARI</h2>
    <h3>Laporan Barang Keluar</h3>
    <p style="text-align: center;">Periode: <?= tgl_indo($start) ?> s/d <?= tgl_indo($end) ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tujuan</th>
                <th>Penerima</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($keluar as $k): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $k['no_transaksi'] ?></td>
                <td><?= $k['tanggal_keluar'] ?></td>
                <td><?= $k['nama_barang'] ?></td>
                <td><?= $k['jumlah'] ?></td>
                <td><?= $k['tujuan'] ?? '-' ?></td>
                <td><?= $k['penerima'] ?? '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
