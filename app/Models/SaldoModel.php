<?php

namespace App\Models;

use CodeIgniter\Model;

class SaldoModel extends Model
{
    protected $table         = 'saldos';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['tipo_entidade', 'entidade_id', 'valor_atual'];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    /**
     * Retorna o saldo da entidade, criando o registro (zerado) se não existir.
     */
    public function obterOuCriar(string $tipoEntidade, int $entidadeId): array
    {
        $saldo = $this->where('tipo_entidade', $tipoEntidade)
            ->where('entidade_id', $entidadeId)
            ->first();

        if (! $saldo) {
            $this->insert([
                'tipo_entidade' => $tipoEntidade,
                'entidade_id'   => $entidadeId,
                'valor_atual'   => 0,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

            $saldo = $this->where('tipo_entidade', $tipoEntidade)
                ->where('entidade_id', $entidadeId)
                ->first();
        }

        return $saldo;
    }

    public function valorAtual(string $tipoEntidade, int $entidadeId): float
    {
        $saldo = $this->obterOuCriar($tipoEntidade, $entidadeId);

        return (float) $saldo['valor_atual'];
    }
}
