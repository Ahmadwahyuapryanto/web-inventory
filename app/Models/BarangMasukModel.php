<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangMasukModel extends Model
{
    protected $table         = 'barang_masuk';
    protected $primaryKey    = 'id_masuk';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['no_transaksi', 'tanggal_masuk', 'id_supplier', 'id_barang', 'jumlah', 'harga', 'total_harga', 'keterangan', 'id_user'];

    public function getBarangMasukWithRelations()
    {
        return $this->select('barang_masuk.*, barang.kode_barang, barang.nama_barang, barang.satuan, supplier.nama_supplier, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_masuk.id_barang', 'left')
            ->join('supplier', 'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('users', 'users.id_user = barang_masuk.id_user', 'left')
            ->orderBy('barang_masuk.id_masuk', 'DESC')
            ->findAll();
    }

    public function getByIdWithRelations($id)
    {
        return $this->select('barang_masuk.*, barang.kode_barang, barang.nama_barang, barang.satuan, supplier.nama_supplier, supplier.alamat, supplier.no_telp, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_masuk.id_barang', 'left')
            ->join('supplier', 'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('users', 'users.id_user = barang_masuk.id_user', 'left')
            ->where('barang_masuk.id_masuk', $id)
            ->first();
    }

    public function getByDateRange($start, $end)
    {
        return $this->select('barang_masuk.*, barang.kode_barang, barang.nama_barang, barang.satuan, supplier.nama_supplier, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_masuk.id_barang', 'left')
            ->join('supplier', 'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('users', 'users.id_user = barang_masuk.id_user', 'left')
            ->where('tanggal_masuk >=', $start)
            ->where('tanggal_masuk <=', $end)
            ->orderBy('barang_masuk.id_masuk', 'DESC')
            ->findAll();
    }

    public function getTotalByDateRange($start, $end)
    {
        return $this->selectSum('jumlah')->selectSum('total_harga')
            ->where('tanggal_masuk >=', $start)
            ->where('tanggal_masuk <=', $end)
            ->get()->getRowArray();
    }

    public function getMonthlyStats($year = null)
    {
        $year = $year ?? date('Y');
        return $this->select('MONTH(tanggal_masuk) as bulan, SUM(jumlah) as total_jumlah, SUM(total_harga) as total_nilai')
            ->where('YEAR(tanggal_masuk)', $year)
            ->groupBy('MONTH(tanggal_masuk)')
            ->orderBy('bulan', 'ASC')
            ->findAll();
    }

    public function generateNoTransaksi()
    {
        $prefix = 'BM';
        $date   = date('Ymd');
        $last = $this->like('no_transaksi', $prefix . $date, 'after')->orderBy('id_masuk', 'DESC')->first();
        if (!$last) {
            return $prefix . $date . '001';
        }
        $num = (int) substr($last['no_transaksi'], -3) + 1;
        return $prefix . $date . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
