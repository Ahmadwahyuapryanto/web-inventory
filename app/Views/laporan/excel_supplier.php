<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Supplier</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #1cc88a; color: white; }
        h2, h3 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>UD JAYA LESTARI</h2>
    <h3>Laporan Data Supplier</h3>
    <p style="text-align: center;">Tanggal Cetak: <?= tgl_indo(date('Y-m-d')) ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Email</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($supplier as $s): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $s['kode_supplier'] ?></td>
                <td><?= $s['nama_supplier'] ?></td>
                <td><?= $s['alamat'] ?? '-' ?></td>
                <td><?= $s['no_telp'] ?? '-' ?></td>
                <td><?= $s['email'] ?? '-' ?></td>
                <td><?= $s['keterangan'] ?? '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
