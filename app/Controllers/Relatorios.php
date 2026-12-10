<?php

namespace App\Controllers;

use App\Models\CargaModel;
use App\Models\MovimentacaoModel;

class Relatorios extends BaseController
{
    public function index()
    {
        return view('relatorios/index', ['titulo' => 'Relatórios']);
    }

    /**
     * Relatório de cargas por período/status, com totais de frete.
     */
    public function cargas()
    {
        $db = \Config\Database::connect();

        $dataInicio = $this->request->getGet('data_inicio');
        $dataFim = $this->request->getGet('data_fim');
        $status = $this->request->getGet('status');

        $builder = $db->table('cargas')
            ->select('cargas.*, clientes.nome as cliente_nome, transportadoras.nome as transportadora_nome')
            ->join('clientes', 'clientes.id = cargas.cliente_id')
            ->join('transportadoras', 'transportadoras.id = cargas.transportadora_id', 'left');

        if ($dataInicio) {
            $builder->where('cargas.created_at >=', $dataInicio . ' 00:00:00');
        }
        if ($dataFim) {
            $builder->where('cargas.created_at <=', $dataFim . ' 23:59:59');
        }
        if ($status) {
            $builder->where('cargas.status', $status);
        }

        $cargas = $builder->orderBy('cargas.id', 'DESC')->get()->getResultArray();

        $totalFrete = 0;
        $totalPeso = 0;
        foreach ($cargas as $c) {
            $totalFrete += (float) $c['valor_frete'];
            $totalPeso += (float) $c['peso_kg'];
        }

        return view('relatorios/cargas', [
            'titulo'       => 'Relatório de Cargas',
            'cargas'       => $cargas,
            'totalFrete'   => $totalFrete,
            'totalPeso'    => $totalPeso,
            'statusLabels' => CargaModel::STATUSES,
            'filtros'      => ['data_inicio' => $dataInicio, 'data_fim' => $dataFim, 'status' => $status],
        ]);
    }

    /**
     * Relatório financeiro: movimentações agrupadas por tipo/entidade.
     */
    public function financeiro()
    {
        $movimentacaoModel = new MovimentacaoModel();

        $filtros = [
            'tipo_entidade' => $this->request->getGet('tipo_entidade'),
            'tipo'          => $this->request->getGet('tipo'),
            'data_inicio'   => $this->request->getGet('data_inicio'),
            'data_fim'      => $this->request->getGet('data_fim'),
        ];

        $movimentacoes = $movimentacaoModel->listarComRelacionamentos(array_filter($filtros));

        $totalCreditos = 0;
        $totalDebitos = 0;
        foreach ($movimentacoes as $m) {
            if ($m['tipo'] === 'credito') {
                $totalCreditos += (float) $m['valor'];
            } else {
                $totalDebitos += (float) $m['valor'];
            }
        }

        return view('relatorios/financeiro', [
            'titulo'         => 'Relatório Financeiro',
            'movimentacoes'  => $movimentacoes,
            'totalCreditos'  => $totalCreditos,
            'totalDebitos'   => $totalDebitos,
            'filtros'        => $filtros,
        ]);
    }
}
