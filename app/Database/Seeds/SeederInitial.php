<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederInitial extends Seeder
{
    public function run()
    {
        // Insert default users
        $users = [
            [
                'nama_user' => 'Administrator',
                'username'  => 'admin',
                'password'  => password_hash('admin123', PASSWORD_DEFAULT),
                'email'     => 'admin@jayalestari.com',
                'role'      => 'admin',
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ],
            [
                'nama_user' => 'Admin Gudang',
                'username'  => 'gudang',
                'password'  => password_hash('gudang123', PASSWORD_DEFAULT),
                'email'     => 'gudang@jayalestari.com',
                'role'      => 'admin_gudang',
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // Insert kategori
        $kategori = [
            ['nama_kategori' => 'Bahan Pokok', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Minuman', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Snack', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Bumbu Dapur', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Lain-lain', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('kategori')->insertBatch($kategori);

        // Insert supplier
        $supplier = [
            [
                'kode_supplier' => 'SUP001',
                'nama_supplier' => 'PT Sumber Rezeki',
                'alamat'        => 'Jl. Raya Bogor No. 12, Jakarta',
                'no_telp'       => '021-8765432',
                'email'         => 'sumberrezeki@gmail.com',
                'keterangan'    => 'Supplier bahan pokok',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_supplier' => 'SUP002',
                'nama_supplier' => 'CV Maju Bersama',
                'alamat'        => 'Jl. Sudirman No. 45, Bandung',
                'no_telp'       => '022-7654321',
                'email'         => 'majubersama@gmail.com',
                'keterangan'    => 'Supplier minuman',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_supplier' => 'SUP003',
                'nama_supplier' => 'UD Sentosa',
                'alamat'        => 'Jl. Pahlawan No. 88, Surabaya',
                'no_telp'       => '031-8899776',
                'email'         => 'udsentosa@gmail.com',
                'keterangan'    => 'Supplier snack',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('supplier')->insertBatch($supplier);

        // Insert barang
        $barang = [
            [
                'kode_barang'  => 'BRG001',
                'nama_barang'  => 'Beras Premium 5kg',
                'id_kategori'  => 1,
                'jenis_barang' => 'Sembako',
                'harga'        => 75000,
                'satuan'       => 'Karung',
                'stok'         => 50,
                'stok_minimum' => 10,
                'deskripsi'    => 'Beras premium kualitas terbaik',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_barang'  => 'BRG002',
                'nama_barang'  => 'Minyak Goreng 1L',
                'id_kategori'  => 1,
                'jenis_barang' => 'Sembako',
                'harga'        => 18000,
                'satuan'       => 'Botol',
                'stok'         => 100,
                'stok_minimum' => 20,
                'deskripsi'    => 'Minyak goreng sawit',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_barang'  => 'BRG003',
                'nama_barang'  => 'Gula Pasir 1kg',
                'id_kategori'  => 1,
                'jenis_barang' => 'Sembako',
                'harga'        => 15000,
                'satuan'       => 'Kg',
                'stok'         => 80,
                'stok_minimum' => 15,
                'deskripsi'    => 'Gula pasir putih',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_barang'  => 'BRG004',
                'nama_barang'  => 'Air Mineral 600ml',
                'id_kategori'  => 2,
                'jenis_barang' => 'Minuman',
                'harga'        => 3500,
                'satuan'       => 'Botol',
                'stok'         => 200,
                'stok_minimum' => 50,
                'deskripsi'    => 'Air mineral kemasan',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_barang'  => 'BRG005',
                'nama_barang'  => 'Kerupuk Udang',
                'id_kategori'  => 3,
                'jenis_barang' => 'Snack',
                'harga'        => 12000,
                'satuan'       => 'Pack',
                'stok'         => 60,
                'stok_minimum' => 10,
                'deskripsi'    => 'Kerupuk udang renyah',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('barang')->insertBatch($barang);
    }
}
