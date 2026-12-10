<?php

namespace App\Models;

use CodeIgniter\Model;

class RetiradaModel extends Model
{
    protected $table         = 'retiradas';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'tipo_entidade', 'entidade_id', 'valor', 'status', 'observacao',
        'motivo_rejeicao', 'solicitante_usuario_id', 'aprovador_usuario_id', 'movimentacao_id',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    public const STATUSES = [
        'pendente'  => 'Pendente',
        'aprovada'  => 'Aprovada',
        'rejeitada' => 'Rejeitada',
        'paga'      => 'Paga',
    ];

    protected $validationRules = [
        'tipo_entidade' => 'required|in_list[cliente,transportadora]',
        'entidade_id'   => 'required|is_natural_no_zero',
        'valor'         => 'required|decimal|greater_than[0]',
    ];

    protected $validationMessages = [
        'entidade_id' => ['required' => 'Selecione o cliente ou transportadora.'],
        'valor'       => [
            'required'     => 'Informe o valor da retirada.',
            'greater_than' => 'O valor deve ser maior que zero.',
        ],
    ];

    public function pendentes()
    {
        return $this->where('status', 'pendente')->orderBy('id', 'ASC')->findAll();
    }

    public function listarComRelacionamentos(array $filtros = [])
    {
        $builder = $this->select("retiradas.*,
                CASE retiradas.tipo_entidade
                    WHEN 'cliente' THEN clientes.nome
                    WHEN 'transportadora' THEN transportadoras.nome
                END as entidade_nome,
                solicitante.name as solicitante_nome,
                aprovador.name as aprovador_nome")
            ->join('clientes', "clientes.id = retiradas.entidade_id AND retiradas.tipo_entidade = 'cliente'", 'left')
            ->join('transportadoras', "transportadoras.id = retiradas.entidade_id AND retiradas.tipo_entidade = 'transportadora'", 'left')
            ->join('users as solicitante', 'solicitante.id = retiradas.solicitante_usuario_id', 'left')
            ->join('users as aprovador', 'aprovador.id = retiradas.aprovador_usuario_id', 'left');

        if (! empty($filtros['status'])) {
            $builder->where('retiradas.status', $filtros['status']);
        }
        if (! empty($filtros['tipo_entidade'])) {
            $builder->where('retiradas.tipo_entidade', $filtros['tipo_entidade']);
        }

        return $builder->orderBy('retiradas.id', 'DESC')->findAll();
    }

    public function buscarComRelacionamentos(int $id)
    {
        $resultados = $this->listarComRelacionamentosPorId($id);

        return $resultados;
    }

    private function listarComRelacionamentosPorId(int $id)
    {
        return $this->select("retiradas.*,
                CASE retiradas.tipo_entidade
                    WHEN 'cliente' THEN clientes.nome
                    WHEN 'transportadora' THEN transportadoras.nome
                END as entidade_nome,
                solicitante.name as solicitante_nome,
                aprovador.name as aprovador_nome")
            ->join('clientes', "clientes.id = retiradas.entidade_id AND retiradas.tipo_entidade = 'cliente'", 'left')
            ->join('transportadoras', "transportadoras.id = retiradas.entidade_id AND retiradas.tipo_entidade = 'transportadora'", 'left')
            ->join('users as solicitante', 'solicitante.id = retiradas.solicitante_usuario_id', 'left')
            ->join('users as aprovador', 'aprovador.id = retiradas.aprovador_usuario_id', 'left')
            ->where('retiradas.id', $id)
            ->first();
    }
}
