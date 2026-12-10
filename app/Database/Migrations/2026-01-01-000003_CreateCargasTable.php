<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCargasTable extends Migration
{
    public function up()
    {
        // ---- Cargas ----
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'codigo'                 => ['type' => 'VARCHAR', 'constraint' => 20], // ex: CRG-000001
            'cliente_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'transportadora_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'origem'                 => ['type' => 'VARCHAR', 'constraint' => 180],
            'destino'                => ['type' => 'VARCHAR', 'constraint' => 180],
            'descricao'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'peso_kg'                => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'valor_frete'            => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'status'                 => [
                'type'       => 'ENUM',
                'constraint' => ['pendente', 'coletado', 'em_transito', 'entregue', 'cancelado'],
                'default'    => 'pendente',
            ],
            'data_coleta'            => ['type' => 'DATE', 'null' => true],
            'data_entrega_prevista'  => ['type' => 'DATE', 'null' => true],
            'data_entrega_real'      => ['type' => 'DATE', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('codigo');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('transportadora_id', 'transportadoras', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('cargas');

        // ---- Histórico de status das cargas ----
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'carga_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['pendente', 'coletado', 'em_transito', 'entregue', 'cancelado'],
            ],
            'observacao'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'usuario_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('carga_id', 'cargas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('carga_status_historico');

        // ---- Notas fiscais vinculadas à carga ----
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'carga_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'numero'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'serie'          => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'chave_acesso'   => ['type' => 'VARCHAR', 'constraint' => 44, 'null' => true],
            'valor'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'data_emissao'   => ['type' => 'DATE', 'null' => true],
            'arquivo'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('carga_id', 'cargas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notas_fiscais');
    }

    public function down()
    {
        $this->forge->dropTable('notas_fiscais');
        $this->forge->dropTable('carga_status_historico');
        $this->forge->dropTable('cargas');
    }
}
