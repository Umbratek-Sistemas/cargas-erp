<?php

namespace App\Models;

use CodeIgniter\Model;

class CargaModel extends Model
{
    protected $table         = 'cargas';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'codigo', 'cliente_id', 'transportadora_id', 'origem', 'destino',
        'descricao', 'peso_kg', 'valor_frete', 'status',
        'data_coleta', 'data_entrega_prevista', 'data_entrega_real',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    public const STATUSES = [
        'pendente'    => 'Pendente',
        'coletado'    => 'Coletado',
        'em_transito' => 'Em Trânsito',
        'entregue'    => 'Entregue',
        'cancelado'   => 'Cancelado',
    ];

    protected $validationRules = [
        'cliente_id' => 'required|is_natural_no_zero',
        'origem'     => 'required|max_length[180]',
        'destino'    => 'required|max_length[180]',
    ];

    protected $validationMessages = [
        'cliente_id' => ['required' => 'Selecione o cliente.'],
        'origem'     => ['required' => 'Informe a origem da carga.'],
        'destino'    => ['required' => 'Informe o destino da carga.'],
    ];

    /**
     * Gera o próximo código sequencial (ex: CRG-000123).
     */
    public function gerarCodigo(): string
    {
        $ultimo = $this->orderBy('id', 'DESC')->first();
        $proximo = $ultimo ? ((int) $ultimo['id'] + 1) : 1;

        return 'CRG-' . str_pad((string) $proximo, 6, '0', STR_PAD_LEFT);
    }

    public function listarComRelacionamentos(array $filtros = [])
    {
        $builder = $this->select('cargas.*, clientes.nome as cliente_nome, transportadoras.nome as transportadora_nome')
            ->join('clientes', 'clientes.id = cargas.cliente_id')
            ->join('transportadoras', 'transportadoras.id = cargas.transportadora_id', 'left');

        if (! empty($filtros['status'])) {
            $builder->where('cargas.status', $filtros['status']);
        }
        if (! empty($filtros['cliente_id'])) {
            $builder->where('cargas.cliente_id', $filtros['cliente_id']);
        }
        if (! empty($filtros['transportadora_id'])) {
            $builder->where('cargas.transportadora_id', $filtros['transportadora_id']);
        }
        if (! empty($filtros['codigo'])) {
            $builder->like('cargas.codigo', $filtros['codigo']);
        }

        return $builder->orderBy('cargas.id', 'DESC')->findAll();
    }

    public function buscarComRelacionamentos(int $id)
    {
        return $this->select('cargas.*, clientes.nome as cliente_nome, transportadoras.nome as transportadora_nome')
            ->join('clientes', 'clientes.id = cargas.cliente_id')
            ->join('transportadoras', 'transportadoras.id = cargas.transportadora_id', 'left')
            ->where('cargas.id', $id)
            ->first();
    }
}
