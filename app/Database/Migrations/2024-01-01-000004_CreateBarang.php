<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_barang'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_barang'    => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama_barang'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'id_kategori'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'jenis_barang'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'harga'          => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'satuan'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'stok'           => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok_minimum'   => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'deskripsi'      => ['type' => 'TEXT', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_barang', true);
        $this->forge->addForeignKey('id_kategori', 'kategori', 'id_kategori', '', 'SET NULL');
        $this->forge->createTable('barang');
    }

    public function down()
    {
        $this->forge->dropTable('barang');
    }
}
