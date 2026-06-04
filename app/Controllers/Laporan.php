<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\SupplierModel;
use App\Models\BarangMasukModel;
use App\Models\BarangKeluarModel;
use App\Models\ReturModel;

class Laporan extends BaseController
{
    public function index()
    {
        $data['title'] = 'Laporan';
        return view('laporan/index', $data);
    }

    public function barang()
    {
        $data['title']      = 'Laporan Data Barang';
        $data['barang']     = (new BarangModel())->getBarangWithKategori();
        $data['excel_url']  = 'barang';
        $data['show_filter'] = false;
        return view('laporan/template', $data);
    }

    public function supplier()
    {
        $data['title']      = 'Laporan Supplier';
        $data['supplier']   = (new SupplierModel())->findAll();
        $data['excel_url']  = 'supplier';
        $data['show_filter'] = false;
        return view('laporan/template', $data);
    }

    public function barangMasuk()
    {
        $start = $this->request->getGet('start') ?? date('Y-m-01');
        $end   = $this->request->getGet('end') ?? date('Y-m-d');

        $data['title']        = 'Laporan Barang Masuk';
        $data['masuk']        = (new BarangMasukModel())->getByDateRange($start, $end);
        $data['start']        = $start;
        $data['end']          = $end;
        $data['excel_url']    = 'masuk';
        $data['show_filter']  = true;
        return view('laporan/barang_masuk', $data);
    }

    public function barangKeluar()
    {
        $start = $this->request->getGet('start') ?? date('Y-m-01');
        $end   = $this->request->getGet('end') ?? date('Y-m-d');

        $data['title']        = 'Laporan Barang Keluar';
        $data['keluar']       = (new BarangKeluarModel())->getByDateRange($start, $end);
        $data['start']        = $start;
        $data['end']          = $end;
        $data['excel_url']    = 'keluar';
        $data['show_filter']  = true;
        return view('laporan/barang_keluar', $data);
    }

    public function retur()
    {
        $start = $this->request->getGet('start') ?? date('Y-m-01');
        $end   = $this->request->getGet('end') ?? date('Y-m-d');

        $data['title']        = 'Laporan Retur';
        $data['retur']        = (new ReturModel())->getByDateRange($start, $end);
        $data['start']        = $start;
        $data['end']          = $end;
        $data['excel_url']    = 'retur';
        $data['show_filter']  = true;
        return view('laporan/retur', $data);
    }

    public function stok()
    {
        $data['title']        = 'Laporan Stok';
        $data['barang']       = (new BarangModel())->getBarangWithKategori();
        $data['excel_url']    = 'stok';
        $data['show_filter']  = false;
        return view('laporan/stok', $data);
    }

    public function transaksiPeriode()
    {
        $start = $this->request->getGet('start') ?? date('Y-m-01');
        $end   = $this->request->getGet('end') ?? date('Y-m-d');

        $masukModel  = new BarangMasukModel();
        $keluarModel = new BarangKeluarModel();

        $data['title']        = 'Laporan Transaksi Per Periode';
        $data['masuk']        = $masukModel->getByDateRange($start, $end);
        $data['keluar']       = $keluarModel->getByDateRange($start, $end);
        $data['start']        = $start;
        $data['end']          = $end;
        $data['excel_url']    = 'masuk';
        $data['show_filter']  = true;
        return view('laporan/transaksi_periode', $data);
    }

    public function exportExcel($jenis)
    {
        $start = $this->request->getGet('start') ?? date('Y-m-01');
        $end   = $this->request->getGet('end') ?? date('Y-m-d');

        $filename = 'laporan_' . $jenis . '_' . date('YmdHis') . '.xls';

        header("Content-type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=$filename");
        header("Pragma: no-cache");
        header("Expires: 0");

        switch ($jenis) {
            case 'barang':
                $data['barang'] = (new BarangModel())->getBarangWithKategori();
                return view('laporan/excel_barang', $data);
            case 'supplier':
                $data['supplier'] = (new SupplierModel())->findAll();
                return view('laporan/excel_supplier', $data);
            case 'masuk':
                $data['masuk'] = (new BarangMasukModel())->getByDateRange($start, $end);
                $data['start'] = $start;
                $data['end']   = $end;
                return view('laporan/excel_masuk', $data);
            case 'keluar':
                $data['keluar'] = (new BarangKeluarModel())->getByDateRange($start, $end);
                $data['start']  = $start;
                $data['end']    = $end;
                return view('laporan/excel_keluar', $data);
            case 'retur':
                $data['retur'] = (new ReturModel())->getByDateRange($start, $end);
                $data['start'] = $start;
                $data['end']   = $end;
                return view('laporan/excel_retur', $data);
            case 'stok':
                $data['barang'] = (new BarangModel())->getBarangWithKategori();
                return view('laporan/excel_stok', $data);
        }
    }
}
