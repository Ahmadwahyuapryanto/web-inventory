<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #858796; color: white; }
        h2, h3 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>UD JAYA LESTARI</h2>
    <h3>Laporan Stok Barang</h3>
    <p style="text-align: center;">Tanggal Cetak: <?= tgl_indo(date('Y-m-d')) ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Min</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($barang as $b): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $b['kode_barang'] ?></td>
                <td><?= $b['nama_barang'] ?></td>
                <td><?= $b['nama_kategori'] ?? '-' ?></td>
                <td><?= $b['satuan'] ?></td>
                <td><?= $b['stok'] ?></td>
                <td><?= $b['stok_minimum'] ?></td>
                <td><?= $b['harga'] ?></td>
                <td><?= $b['stok'] * $b['harga'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
