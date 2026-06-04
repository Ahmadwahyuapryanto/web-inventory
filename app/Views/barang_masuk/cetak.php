<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>FAKTUR BARANG MASUK - <?= $masuk['no_transaksi'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; color: #000; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .header h1 { margin: 5px 0; }
        .info { margin-bottom: 20px; }
        .info table { width: 100%; }
        .info td { padding: 3px; }
        table.detail { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.detail th, table.detail td { border: 1px solid #000; padding: 8px; text-align: left; }
        table.detail th { background: #f0f0f0; }
        .footer { margin-top: 50px; }
        .footer table { width: 100%; }
        .footer td { text-align: center; }
        .ttd { padding-top: 70px; }
        .no-print { text-align: right; margin-bottom: 20px; }
        .no-print button { padding: 10px 20px; color: #fff; border: none; border-radius: 5px; cursor: pointer; margin-left: 5px; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="background: #007bff;">Cetak</button>
        <button onclick="window.close()" style="background: #6c757d;">Tutup</button>
    </div>

    <div class="header">
        <h2>UD JAYA LESTARI</h2>
        <p>Jl. Raya No. 123, Telp: (021) 1234567</p>
        <h1>FAKTUR BARANG MASUK</h1>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="120">No. Transaksi</td>
                <td width="10">:</td>
                <td><strong><?= $masuk['no_transaksi'] ?></strong></td>
                <td width="120">Tanggal</td>
                <td width="10">:</td>
                <td><?= tgl_indo($masuk['tanggal_masuk']) ?></td>
            </tr>
            <tr>
                <td>Supplier</td>
                <td>:</td>
                <td><?= $masuk['nama_supplier'] ?? '-' ?></td>
                <td>User</td>
                <td>:</td>
                <td><?= $masuk['nama_user'] ?? '-' ?></td>
            </tr>
        </table>
    </div>

    <table class="detail">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><?= $masuk['kode_barang'] ?></td>
                <td><?= $masuk['nama_barang'] ?></td>
                <td><?= $masuk['jumlah'] ?></td>
                <td><?= $masuk['satuan'] ?></td>
                <td><?= rupiah($masuk['harga']) ?></td>
                <td><?= rupiah($masuk['total_harga']) ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" style="text-align: right;">TOTAL</th>
                <th><?= rupiah($masuk['total_harga']) ?></th>
            </tr>
        </tfoot>
    </table>

    <?php if (!empty($masuk['keterangan'])): ?>
    <p style="margin-top: 20px;"><strong>Keterangan:</strong> <?= $masuk['keterangan'] ?></p>
    <?php endif; ?>

    <div class="footer">
        <table>
            <tr>
                <td width="50%">Penerima,</td>
                <td width="50%">Hormat Kami,</td>
            </tr>
            <tr>
                <td class="ttd">( ___________ )</td>
                <td class="ttd">( <?= $masuk['nama_user'] ?? 'Admin' ?> )</td>
            </tr>
        </table>
    </div>
</body>
</html>
