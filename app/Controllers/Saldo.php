<?php

namespace App\Controllers;

use App\Models\ClienteModel;
use App\Models\MovimentacaoModel;
use App\Models\SaldoModel;
use App\Models\TransportadoraModel;

class Saldo extends BaseController
{
    public function index()
    {
        $saldoModel = new SaldoModel();
        $clienteModel = new ClienteModel();
        $transportadoraModel = new TransportadoraModel();

        $clientes = $clienteModel->where('ativo', 1)->orderBy('nome', 'ASC')->findAll();
        foreach ($clientes as &$c) {
            $c['saldo'] = $saldoModel->valorAtual('cliente', $c['id']);
        }

        $transportadoras = $transportadoraModel->where('ativo', 1)->orderBy('nome', 'ASC')->findAll();
        foreach ($transportadoras as &$t) {
            $t['saldo'] = $saldoModel->valorAtual('transportadora', $t['id']);
        }

        return view('saldo/index', [
            'titulo'          => 'Saldo',
            'clientes'        => $clientes,
            'transportadoras' => $transportadoras,
        ]);
    }

    public function extrato(string $tipoEntidade, int $entidadeId)
    {
        if (! in_array($tipoEntidade, ['cliente', 'transportadora'], true)) {
            return redirect()->to('/saldo');
        }

        $nomeModel = $tipoEntidade === 'cliente' ? new ClienteModel() : new TransportadoraModel();
        $entidade = $nomeModel->find($entidadeId);

        if (! $entidade) {
            $this->session->setFlashdata('erro', 'Registro não encontrado.');

            return redirect()->to('/saldo');
        }

        $movimentacaoModel = new MovimentacaoModel();

        return view('saldo/extrato', [
            'titulo'         => 'Extrato - ' . $entidade['nome'],
            'entidade'       => $entidade,
            'tipoEntidade'   => $tipoEntidade,
            'saldoAtual'     => (new SaldoModel())->valorAtual($tipoEntidade, $entidadeId),
            'movimentacoes'  => $movimentacaoModel->extrato($tipoEntidade, $entidadeId),
        ]);
    }

    /**
     * Ajuste manual de saldo (crédito ou débito), usado por administradores
     * para lançamentos que não vêm de uma carga ou retirada (ex: correção).
     */
    public function ajuste()
    {
        $tipoEntidade = (string) $this->request->getPost('tipo_entidade');
        $entidadeId = (int) $this->request->getPost('entidade_id');
        $tipo = (string) $this->request->getPost('tipo'); // credito | debito
        $valor = (float) str_replace(',', '.', (string) $this->request->getPost('valor'));
        $descricao = trim((string) $this->request->getPost('descricao')) ?: 'Ajuste manual de saldo';

        if (! in_array($tipoEntidade, ['cliente', 'transportadora'], true) || $entidadeId <= 0 || $valor <= 0 || ! in_array($tipo, ['credito', 'debito'], true)) {
            $this->session->setFlashdata('erro', 'Dados inválidos para o ajuste de saldo.');

            return redirect()->to('/saldo');
        }

        try {
            (new MovimentacaoModel())->registrar(
                $tipoEntidade,
                $entidadeId,
                $tipo,
                $valor,
                $descricao,
                null,
                $this->usuarioId()
            );
            $this->session->setFlashdata('sucesso', 'Ajuste de saldo registrado com sucesso.');
        } catch (\RuntimeException $e) {
            $this->session->setFlashdata('erro', $e->getMessage());
        }

        return redirect()->to('/saldo');
    }
}
