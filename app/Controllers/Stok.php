<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\BarangMasukModel;
use App\Models\BarangKeluarModel;

class Stok extends BaseController
{
    protected $barangModel;
    protected $barangMasukModel;
    protected $barangKeluarModel;

    public function __construct()
    {
        $this->barangModel       = new BarangModel();
        $this->barangMasukModel  = new BarangMasukModel();
        $this->barangKeluarModel = new BarangKeluarModel();
    }

    public function index()
    {
        $data['title']        = 'Manajemen Stok';
        $data['barang']       = $this->barangModel->getBarangWithKategori();
        $data['stok_minimum'] = $this->barangModel->getStokMinimum();

        // Hitung total nilai stok
        $barangList = $this->barangModel->findAll();
        $totalNilai = 0;
        foreach ($barangList as $b) {
            $totalNilai += $b['stok'] * $b['harga'];
        }
        $data['total_nilai_stok'] = $totalNilai;

        // Total barang masuk bulan ini
        $bulanIni = date('Y-m');
        $masukBulanIni = $this->barangMasukModel
            ->where('DATE_FORMAT(tanggal_masuk, "%Y-%m")', $bulanIni)
            ->selectSum('jumlah')
            ->get()->getRowArray();
        $data['masuk_bulan_ini'] = $masukBulanIni['jumlah'] ?? 0;

        $keluarBulanIni = $this->barangKeluarModel
            ->where('DATE_FORMAT(tanggal_keluar, "%Y-%m")', $bulanIni)
            ->selectSum('jumlah')
            ->get()->getRowArray();
        $data['keluar_bulan_ini'] = $keluarBulanIni['jumlah'] ?? 0;

        return view('stok/index', $data);
    }

    public function opname()
    {
        $data['title']  = 'Stock Opname';
        $data['barang'] = $this->barangModel->getBarangWithKategori();
        return view('stok/opname', $data);
    }

    public function saveOpname()
    {
        $barangIds = $this->request->getPost('id_barang');
        $stokFisik = $this->request->getPost('stok_fisik');

        if (!$barangIds) {
            return redirect()->back()->with('error', 'Tidak ada data untuk disimpan');
        }

        $updated = 0;
        foreach ($barangIds as $key => $id) {
            $barang = $this->barangModel->find($id);
            if ($barang) {
                $stokSistem = (int)$barang['stok'];
                $stokReal   = (int)($stokFisik[$key] ?? 0);
                if ($stokSistem != $stokReal) {
                    $this->barangModel->update($id, ['stok' => $stokReal]);
                    $updated++;
                }
            }
        }

        return redirect()->to('/stok')->with('success', "Stock opname selesai. $updated item diupdate.");
    }
}
