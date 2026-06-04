<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRetur extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_retur'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_retur'        => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'tanggal_retur'   => ['type' => 'DATE'],
            'id_barang'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah_retur'    => ['type' => 'INT', 'constraint' => 11],
            'jenis_retur'     => ['type' => 'ENUM', 'constraint' => ['masuk', 'keluar']],
            'keterangan'      => ['type' => 'TEXT', 'null' => true],
            'id_user'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_retur', true);
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', '', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', '', 'SET NULL');
        $this->forge->createTable('retur');
    }

    public function down()
    {
        $this->forge->dropTable('retur');
    }
}
