<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Barang</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #4e73df; color: white; }
        h2, h3 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>UD JAYA LESTARI</h2>
    <h3>Laporan Data Barang</h3>
    <p style="text-align: center;">Tanggal Cetak: <?= tgl_indo(date('Y-m-d')) ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Min</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($barang as $b): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $b['kode_barang'] ?></td>
                <td><?= $b['nama_barang'] ?></td>
                <td><?= $b['nama_kategori'] ?? '-' ?></td>
                <td><?= $b['jenis_barang'] ?? '-' ?></td>
                <td><?= $b['satuan'] ?></td>
                <td><?= $b['harga'] ?></td>
                <td><?= $b['stok'] ?></td>
                <td><?= $b['stok_minimum'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
