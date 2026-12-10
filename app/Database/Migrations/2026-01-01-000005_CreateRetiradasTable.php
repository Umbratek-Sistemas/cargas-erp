<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRetiradasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tipo_entidade'       => ['type' => 'ENUM', 'constraint' => ['cliente', 'transportadora']],
            'entidade_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'valor'               => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'status'              => [
                'type'       => 'ENUM',
                'constraint' => ['pendente', 'aprovada', 'rejeitada', 'paga'],
                'default'    => 'pendente',
            ],
            'observacao'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'motivo_rejeicao'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'solicitante_usuario_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'aprovador_usuario_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'movimentacao_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('retiradas');
    }

    public function down()
    {
        $this->forge->dropTable('retiradas');
    }
}
