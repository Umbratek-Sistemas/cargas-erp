<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSaldosMovimentacoesTable extends Migration
{
    public function up()
    {
        // ---- Saldos (um por cliente ou transportadora) ----
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tipo_entidade' => ['type' => 'ENUM', 'constraint' => ['cliente', 'transportadora']],
            'entidade_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'valor_atual'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['tipo_entidade', 'entidade_id']);
        $this->forge->createTable('saldos');

        // ---- Movimentações (histórico/extrato) ----
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tipo_entidade'  => ['type' => 'ENUM', 'constraint' => ['cliente', 'transportadora']],
            'entidade_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'carga_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tipo'           => ['type' => 'ENUM', 'constraint' => ['credito', 'debito']],
            'valor'          => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'saldo_anterior' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'saldo_novo'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'descricao'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'usuario_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('carga_id', 'cargas', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('movimentacoes');
    }

    public function down()
    {
        $this->forge->dropTable('movimentacoes');
        $this->forge->dropTable('saldos');
    }
}
