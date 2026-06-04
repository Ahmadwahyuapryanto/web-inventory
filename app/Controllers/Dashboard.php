<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\SupplierModel;
use App\Models\BarangMasukModel;
use App\Models\BarangKeluarModel;
use App\Models\ReturModel;
use App\Models\KategoriModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel       = new BarangModel();
        $supplierModel     = new SupplierModel();
        $barangMasukModel  = new BarangMasukModel();
        $barangKeluarModel = new BarangKeluarModel();
        $returModel        = new ReturModel();
        $kategoriModel     = new KategoriModel();

        $data['title']           = 'Dashboard';
        $data['total_barang']    = $barangModel->countAll();
        $data['total_supplier']  = $supplierModel->countAll();
        $data['total_masuk']     = $barangMasukModel->countAll();
        $data['total_keluar']    = $barangKeluarModel->countAll();
        $data['total_retur']     = $returModel->countAll();
        $data['total_kategori']  = $kategoriModel->countAll();

        // Total nilai barang masuk
        $totalNilaiMasuk = $barangMasukModel->selectSum('total_harga')->get()->getRowArray();
        $data['total_nilai_masuk'] = $totalNilaiMasuk['total_harga'] ?? 0;

        // Total stok barang
        $totalStok = $barangModel->selectSum('stok')->get()->getRowArray();
        $data['total_stok'] = $totalStok['stok'] ?? 0;

        // Stok minimum
        $data['stok_minimum'] = $barangModel->getStokMinimum();

        // Stok info per barang
        $data['stok_barang'] = $barangModel->getBarangWithKategori();

        // Chart data - monthly transactions
        $currentYear = date('Y');
        $dataMasuk = $barangMasukModel->getMonthlyStats($currentYear);
        $dataKeluar = $barangKeluarModel->getMonthlyStats($currentYear);

        $chartMasuk = array_fill(1, 12, 0);
        $chartKeluar = array_fill(1, 12, 0);

        foreach ($dataMasuk as $row) {
            $chartMasuk[(int)$row['bulan']] = (int)$row['total_jumlah'];
        }
        foreach ($dataKeluar as $row) {
            $chartKeluar[(int)$row['bulan']] = (int)$row['total_jumlah'];
        }

        $data['chart_masuk'] = implode(',', $chartMasuk);
        $data['chart_keluar'] = implode(',', $chartKeluar);

        // Transaksi terbaru
        $data['transaksi_terbaru'] = array_merge(
            array_map(function($x) { $x['jenis'] = 'masuk'; return $x; }, $barangMasukModel->getBarangMasukWithRelations()),
            array_map(function($x) { $x['jenis'] = 'keluar'; $x['tanggal_masuk'] = $x['tanggal_keluar']; return $x; }, $barangKeluarModel->getBarangKeluarWithRelations())
        );
        usort($data['transaksi_terbaru'], function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        $data['transaksi_terbaru'] = array_slice($data['transaksi_terbaru'], 0, 5);

        return view('dashboard/index', $data);
    }
}
