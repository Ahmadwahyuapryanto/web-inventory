<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarangKeluar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_keluar'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_transaksi'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'tanggal_keluar'    => ['type' => 'DATE'],
            'id_barang'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah'            => ['type' => 'INT', 'constraint' => 11],
            'tujuan'            => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'penerima'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'keterangan'        => ['type' => 'TEXT', 'null' => true],
            'id_user'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_keluar', true);
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', '', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', '', 'SET NULL');
        $this->forge->createTable('barang_keluar');
    }

    public function down()
    {
        $this->forge->dropTable('barang_keluar');
    }
}
