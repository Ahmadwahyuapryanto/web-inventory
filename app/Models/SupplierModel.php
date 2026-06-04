<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table         = 'supplier';
    protected $primaryKey    = 'id_supplier';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode_supplier', 'nama_supplier', 'alamat', 'no_telp', 'email', 'keterangan'];

    public function searchSupplier($keyword)
    {
        return $this->like('kode_supplier', $keyword)
            ->orLike('nama_supplier', $keyword)
            ->orLike('no_telp', $keyword)
            ->orderBy('id_supplier', 'DESC')
            ->findAll();
    }

    public function generateKode()
    {
        $prefix = 'SUP';
        $last = $this->orderBy('id_supplier', 'DESC')->first();
        if (!$last) {
            return $prefix . '001';
        }
        $num = (int) substr($last['kode_supplier'], 3) + 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
