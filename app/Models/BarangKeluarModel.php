<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangKeluarModel extends Model
{
    protected $table         = 'barang_keluar';
    protected $primaryKey    = 'id_keluar';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['no_transaksi', 'tanggal_keluar', 'id_barang', 'jumlah', 'tujuan', 'penerima', 'keterangan', 'id_user'];

    public function getBarangKeluarWithRelations()
    {
        return $this->select('barang_keluar.*, barang.kode_barang, barang.nama_barang, barang.satuan, barang.harga, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_keluar.id_barang', 'left')
            ->join('users', 'users.id_user = barang_keluar.id_user', 'left')
            ->orderBy('barang_keluar.id_keluar', 'DESC')
            ->findAll();
    }

    public function getByIdWithRelations($id)
    {
        return $this->select('barang_keluar.*, barang.kode_barang, barang.nama_barang, barang.satuan, barang.harga, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_keluar.id_barang', 'left')
            ->join('users', 'users.id_user = barang_keluar.id_user', 'left')
            ->where('barang_keluar.id_keluar', $id)
            ->first();
    }

    public function getByDateRange($start, $end)
    {
        return $this->select('barang_keluar.*, barang.kode_barang, barang.nama_barang, barang.satuan, barang.harga, users.nama_user')
            ->join('barang', 'barang.id_barang = barang_keluar.id_barang', 'left')
            ->join('users', 'users.id_user = barang_keluar.id_user', 'left')
            ->where('tanggal_keluar >=', $start)
            ->where('tanggal_keluar <=', $end)
            ->orderBy('barang_keluar.id_keluar', 'DESC')
            ->findAll();
    }

    public function getTotalByDateRange($start, $end)
    {
        return $this->selectSum('jumlah')
            ->where('tanggal_keluar >=', $start)
            ->where('tanggal_keluar <=', $end)
            ->get()->getRowArray();
    }

    public function getMonthlyStats($year = null)
    {
        $year = $year ?? date('Y');
        return $this->select('MONTH(tanggal_keluar) as bulan, SUM(jumlah) as total_jumlah')
            ->where('YEAR(tanggal_keluar)', $year)
            ->groupBy('MONTH(tanggal_keluar)')
            ->orderBy('bulan', 'ASC')
            ->findAll();
    }

    public function generateNoTransaksi()
    {
        $prefix = 'BK';
        $date   = date('Ymd');
        $last = $this->like('no_transaksi', $prefix . $date, 'after')->orderBy('id_keluar', 'DESC')->first();
        if (!$last) {
            return $prefix . $date . '001';
        }
        $num = (int) substr($last['no_transaksi'], -3) + 1;
        return $prefix . $date . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
