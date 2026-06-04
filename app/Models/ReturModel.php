<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturModel extends Model
{
    protected $table         = 'retur';
    protected $primaryKey    = 'id_retur';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['no_retur', 'tanggal_retur', 'id_barang', 'jumlah_retur', 'jenis_retur', 'keterangan', 'id_user'];

    public function getReturWithRelations()
    {
        return $this->select('retur.*, barang.kode_barang, barang.nama_barang, barang.satuan, users.nama_user')
            ->join('barang', 'barang.id_barang = retur.id_barang', 'left')
            ->join('users', 'users.id_user = retur.id_user', 'left')
            ->orderBy('retur.id_retur', 'DESC')
            ->findAll();
    }

    public function getByIdWithRelations($id)
    {
        return $this->select('retur.*, barang.kode_barang, barang.nama_barang, barang.satuan, users.nama_user')
            ->join('barang', 'barang.id_barang = retur.id_barang', 'left')
            ->join('users', 'users.id_user = retur.id_user', 'left')
            ->where('retur.id_retur', $id)
            ->first();
    }

    public function getByDateRange($start, $end)
    {
        return $this->select('retur.*, barang.kode_barang, barang.nama_barang, barang.satuan, users.nama_user')
            ->join('barang', 'barang.id_barang = retur.id_barang', 'left')
            ->join('users', 'users.id_user = retur.id_user', 'left')
            ->where('tanggal_retur >=', $start)
            ->where('tanggal_retur <=', $end)
            ->orderBy('retur.id_retur', 'DESC')
            ->findAll();
    }

    public function generateNoRetur()
    {
        $prefix = 'RT';
        $date   = date('Ymd');
        $last = $this->like('no_retur', $prefix . $date, 'after')->orderBy('id_retur', 'DESC')->first();
        if (!$last) {
            return $prefix . $date . '001';
        }
        $num = (int) substr($last['no_retur'], -3) + 1;
        return $prefix . $date . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
