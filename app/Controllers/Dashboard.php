<?php

namespace App\Controllers;

use App\Models\CargaModel;
use App\Models\ClienteModel;
use App\Models\MovimentacaoModel;
use App\Models\NotaFiscalModel;
use App\Models\RetiradaModel;
use App\Models\TransportadoraModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $cargaModel = new CargaModel();
        $clienteModel = new ClienteModel();
        $transportadoraModel = new TransportadoraModel();
        $retiradaModel = new RetiradaModel();
        $movimentacaoModel = new MovimentacaoModel();
        $notaFiscalModel = new NotaFiscalModel();
        $db = \Config\Database::connect();

        // Contagem de cargas por status
        $porStatus = $cargaModel->select('status, COUNT(*) as total')
            ->groupBy('status')
            ->findAll();

        $totaisStatus = array_fill_keys(array_keys(CargaModel::STATUSES), 0);
        foreach ($porStatus as $linha) {
            $totaisStatus[$linha['status']] = (int) $linha['total'];
        }

        // Cargas sem NF vinculada e já entregues (pendência)
        $cargasSemNf = $db->table('cargas')
            ->select('cargas.id')
            ->join('notas_fiscais', 'notas_fiscais.carga_id = cargas.id', 'left')
            ->where('cargas.status', 'entregue')
            ->where('notas_fiscais.id', null)
            ->countAllResults();

        $data = [
            'titulo'             => 'Dashboard',
            'totalClientes'      => $clienteModel->where('ativo', 1)->countAllResults(),
            'totalTransportadoras' => $transportadoraModel->where('ativo', 1)->countAllResults(),
            'totalCargas'        => $cargaModel->countAllResults(),
            'totaisStatus'       => $totaisStatus,
            'statusLabels'       => CargaModel::STATUSES,
            'retiradasPendentes' => $retiradaModel->where('status', 'pendente')->countAllResults(),
            'valorRetiradasPendentes' => $retiradaModel->where('status', 'pendente')->selectSum('valor')->first()['valor'] ?? 0,
            'cargasSemNf'        => $cargasSemNf,
            'ultimasCargas'      => $cargaModel->listarComRelacionamentos([]),
            'ultimasMovimentacoes' => array_slice($movimentacaoModel->listarComRelacionamentos([]), 0, 8),
        ];

        $data['ultimasCargas'] = array_slice($data['ultimasCargas'], 0, 8);

        return view('dashboard/index', $data);
    }
}
