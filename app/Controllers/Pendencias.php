<?php

namespace App\Controllers;

use App\Models\CargaModel;
use App\Models\RetiradaModel;

class Pendencias extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $cargaModel = new CargaModel();

        // Cargas entregues sem nenhuma NF vinculada
        $cargasSemNf = $db->table('cargas')
            ->select('cargas.*, clientes.nome as cliente_nome')
            ->join('clientes', 'clientes.id = cargas.cliente_id')
            ->join('notas_fiscais', 'notas_fiscais.carga_id = cargas.id', 'left')
            ->where('cargas.status', 'entregue')
            ->where('notas_fiscais.id', null)
            ->orderBy('cargas.id', 'DESC')
            ->get()
            ->getResultArray();

        // Cargas paradas (não finalizadas: pendente, coletado ou em trânsito)
        $cargasEmAberto = $cargaModel->listarComRelacionamentos(['status' => null]);
        $cargasEmAberto = array_values(array_filter($cargasEmAberto, static fn ($c) => in_array($c['status'], ['pendente', 'coletado', 'em_transito'], true)));

        // Retiradas aguardando aprovação
        $retiradasPendentes = (new RetiradaModel())->listarComRelacionamentos(['status' => 'pendente']);

        // Retiradas aprovadas mas ainda não pagas
        $retiradasAprovadas = (new RetiradaModel())->listarComRelacionamentos(['status' => 'aprovada']);

        return view('pendencias/index', [
            'titulo'             => 'Pendências',
            'cargasSemNf'        => $cargasSemNf,
            'cargasEmAberto'     => $cargasEmAberto,
            'retiradasPendentes' => $retiradasPendentes,
            'retiradasAprovadas' => $retiradasAprovadas,
            'statusLabels'       => CargaModel::STATUSES,
        ]);
    }
}
