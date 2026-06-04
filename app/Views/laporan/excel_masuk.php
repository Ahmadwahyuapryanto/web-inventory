<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #36b9cc; color: white; }
        h2, h3 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>UD JAYA LESTARI</h2>
    <h3>Laporan Barang Masuk</h3>
    <p style="text-align: center;">Periode: <?= tgl_indo($start) ?> s/d <?= tgl_indo($end) ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($masuk as $m): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $m['no_transaksi'] ?></td>
                <td><?= $m['tanggal_masuk'] ?></td>
                <td><?= $m['nama_supplier'] ?? '-' ?></td>
                <td><?= $m['nama_barang'] ?></td>
                <td><?= $m['jumlah'] ?></td>
                <td><?= $m['harga'] ?></td>
                <td><?= $m['total_harga'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
