<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarangMasuk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_masuk'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_transaksi'     => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'tanggal_masuk'    => ['type' => 'DATE'],
            'id_supplier'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'id_barang'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah'           => ['type' => 'INT', 'constraint' => 11],
            'harga'            => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'total_harga'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'keterangan'       => ['type' => 'TEXT', 'null' => true],
            'id_user'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_masuk', true);
        $this->forge->addForeignKey('id_supplier', 'supplier', 'id_supplier', '', 'SET NULL');
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', '', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', '', 'SET NULL');
        $this->forge->createTable('barang_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('barang_masuk');
    }
}
