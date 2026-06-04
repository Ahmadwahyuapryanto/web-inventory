<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table         = 'barang';
    protected $primaryKey    = 'id_barang';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode_barang', 'nama_barang', 'id_kategori', 'jenis_barang', 'harga', 'satuan', 'stok', 'stok_minimum', 'deskripsi'];

    public function getBarangWithKategori()
    {
        return $this->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
            ->orderBy('barang.id_barang', 'DESC')
            ->findAll();
    }

    public function searchBarang($keyword)
    {
        return $this->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
            ->like('barang.kode_barang', $keyword)
            ->orLike('barang.nama_barang', $keyword)
            ->orLike('barang.jenis_barang', $keyword)
            ->orderBy('barang.id_barang', 'DESC')
            ->findAll();
    }

    public function getStokMinimum()
    {
        return $this->where('stok <= stok_minimum')->findAll();
    }

    public function getTotalStok()
    {
        return $this->selectSum('stok')->get()->getRowArray();
    }

    public function generateKode()
    {
        $prefix = 'BRG';
        $last = $this->orderBy('id_barang', 'DESC')->first();
        if (!$last) {
            return $prefix . '001';
        }
        $num = (int) substr($last['kode_barang'], 3) + 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
