<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClientesTransportadorasTable extends Migration
{
    public function up()
    {
        // ---- Clientes ----
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nome'       => ['type' => 'VARCHAR', 'constraint' => 180],
            'documento'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true], // CPF/CNPJ
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'telefone'   => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'endereco'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ativo'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('clientes');

        // ---- Transportadoras ----
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nome'           => ['type' => 'VARCHAR', 'constraint' => 180],
            'documento'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'telefone'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'endereco'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'placa_padrao'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'ativo'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transportadoras');
    }

    public function down()
    {
        $this->forge->dropTable('clientes');
        $this->forge->dropTable('transportadoras');
    }
}
