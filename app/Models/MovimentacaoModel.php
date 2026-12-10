<?php

namespace App\Models;

use CodeIgniter\Model;

class MovimentacaoModel extends Model
{
    protected $table         = 'movimentacoes';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'tipo_entidade', 'entidade_id', 'carga_id', 'tipo', 'valor',
        'saldo_anterior', 'saldo_novo', 'descricao', 'usuario_id',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $returnType    = 'array';

    /**
     * Registra uma movimentação (crédito ou débito) e atualiza o saldo da entidade
     * de forma atômica. Retorna o registro da movimentação criada.
     *
     * @throws \RuntimeException se o débito deixar o saldo negativo.
     */
    public function registrar(
        string $tipoEntidade,
        int $entidadeId,
        string $tipo, // 'credito' | 'debito'
        float $valor,
        ?string $descricao = null,
        ?int $cargaId = null,
        ?int $usuarioId = null,
        bool $permitirNegativo = false
    ): array {
        $db = \Config\Database::connect();
        $db->transStart();

        $saldoModel = new SaldoModel();
        $saldoAtual = $saldoModel->obterOuCriar($tipoEntidade, $entidadeId);
        $saldoAnterior = (float) $saldoAtual['valor_atual'];

        $saldoNovo = $tipo === 'credito'
            ? $saldoAnterior + $valor
            : $saldoAnterior - $valor;

        if (! $permitirNegativo && $tipo === 'debito' && $saldoNovo < 0) {
            $db->transComplete();
            throw new \RuntimeException('Saldo insuficiente para esta operação.');
        }

        $saldoModel->update($saldoAtual['id'], [
            'valor_atual' => $saldoNovo,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        $id = $this->insert([
            'tipo_entidade'  => $tipoEntidade,
            'entidade_id'    => $entidadeId,
            'carga_id'       => $cargaId,
            'tipo'           => $tipo,
            'valor'          => $valor,
            'saldo_anterior' => $saldoAnterior,
            'saldo_novo'     => $saldoNovo,
            'descricao'      => $descricao,
            'usuario_id'     => $usuarioId,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Falha ao registrar a movimentação.');
        }

        return $this->find($id);
    }

    public function extrato(string $tipoEntidade, int $entidadeId)
    {
        return $this->where('tipo_entidade', $tipoEntidade)
            ->where('entidade_id', $entidadeId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function listarComRelacionamentos(array $filtros = [])
    {
        $builder = $this->select('movimentacoes.*, users.name as usuario_nome, cargas.codigo as carga_codigo')
            ->join('users', 'users.id = movimentacoes.usuario_id', 'left')
            ->join('cargas', 'cargas.id = movimentacoes.carga_id', 'left');

        if (! empty($filtros['tipo_entidade'])) {
            $builder->where('movimentacoes.tipo_entidade', $filtros['tipo_entidade']);
        }
        if (! empty($filtros['entidade_id'])) {
            $builder->where('movimentacoes.entidade_id', $filtros['entidade_id']);
        }
        if (! empty($filtros['tipo'])) {
            $builder->where('movimentacoes.tipo', $filtros['tipo']);
        }
        if (! empty($filtros['data_inicio'])) {
            $builder->where('movimentacoes.created_at >=', $filtros['data_inicio'] . ' 00:00:00');
        }
        if (! empty($filtros['data_fim'])) {
            $builder->where('movimentacoes.created_at <=', $filtros['data_fim'] . ' 23:59:59');
        }

        return $builder->orderBy('movimentacoes.id', 'DESC')->findAll();
    }
}
