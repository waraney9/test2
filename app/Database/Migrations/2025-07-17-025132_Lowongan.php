<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Lowongan extends Migration
{
     public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 15,
                'unsigned'       => true,
                'auto_increment' => true,
                'null'           =>true,
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'           =>true,
            ],
            'link_pendaftaran' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'           =>true,
            ],
            'nama_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'           =>true,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'thumbnail' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'           =>true,
            ],
            
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('lowongan');
    }

    public function down()
    {
        $this->forge->dropTable('lowongan');
    }
}
