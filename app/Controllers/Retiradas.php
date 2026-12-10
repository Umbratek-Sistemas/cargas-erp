<?php

namespace App\Controllers;

use App\Models\ClienteModel;
use App\Models\MovimentacaoModel;
use App\Models\RetiradaModel;
use App\Models\SaldoModel;
use App\Models\TransportadoraModel;

class Retiradas extends BaseController
{
    public function index()
    {
        $model = new RetiradaModel();

        $filtros = [
            'status'        => $this->request->getGet('status'),
            'tipo_entidade' => $this->request->getGet('tipo_entidade'),
        ];

        return view('retiradas/index', [
            'titulo'     => 'Retiradas',
            'retiradas'  => $model->listarComRelacionamentos(array_filter($filtros)),
            'statusList' => RetiradaModel::STATUSES,
            'filtros'    => $filtros,
        ]);
    }

    public function nova()
    {
        return view('retiradas/form', [
            'titulo'          => 'Solicitar Retirada',
            'clientes'        => (new ClienteModel())->ativos(),
            'transportadoras' => (new TransportadoraModel())->ativas(),
        ]);
    }

    public function salvar()
    {
        $model = new RetiradaModel();

        $dados = [
            'tipo_entidade'          => (string) $this->request->getPost('tipo_entidade'),
            'entidade_id'            => (int) $this->request->getPost('entidade_id'),
            'valor'                  => str_replace(',', '.', (string) $this->request->getPost('valor')),
            'observacao'             => trim((string) $this->request->getPost('observacao')),
            'status'                 => 'pendente',
            'solicitante_usuario_id' => $this->usuarioId(),
        ];

        if (! $model->insert($dados)) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to('/retiradas/nova')->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Solicitação de retirada registrada. Aguardando aprovação.');

        return redirect()->to('/retiradas');
    }

    public function aprovar(int $id)
    {
        $model = new RetiradaModel();
        $retirada = $model->find($id);

        if (! $retirada || $retirada['status'] !== 'pendente') {
            $this->session->setFlashdata('erro', 'Retirada não encontrada ou já processada.');

            return redirect()->to('/retiradas');
        }

        $saldoAtual = (new SaldoModel())->valorAtual($retirada['tipo_entidade'], $retirada['entidade_id']);

        if ($saldoAtual < (float) $retirada['valor']) {
            $this->session->setFlashdata('erro', 'Saldo insuficiente para aprovar esta retirada.');

            return redirect()->to('/retiradas');
        }

        $model->update($id, [
            'status'               => 'aprovada',
            'aprovador_usuario_id' => $this->usuarioId(),
        ]);

        $this->session->setFlashdata('sucesso', 'Retirada aprovada. Confirme o pagamento para debitar o saldo.');

        return redirect()->to('/retiradas');
    }

    public function rejeitar(int $id)
    {
        $model = new RetiradaModel();
        $retirada = $model->find($id);

        if (! $retirada || $retirada['status'] !== 'pendente') {
            $this->session->setFlashdata('erro', 'Retirada não encontrada ou já processada.');

            return redirect()->to('/retiradas');
        }

        $motivo = trim((string) $this->request->getPost('motivo_rejeicao'));

        $model->update($id, [
            'status'               => 'rejeitada',
            'motivo_rejeicao'      => $motivo ?: 'Sem motivo informado.',
            'aprovador_usuario_id' => $this->usuarioId(),
        ]);

        $this->session->setFlashdata('sucesso', 'Retirada rejeitada.');

        return redirect()->to('/retiradas');
    }

    /**
     * Confirma o pagamento de uma retirada aprovada: gera o débito no saldo
     * e vincula a movimentação criada ao registro de retirada.
     */
    public function pagar(int $id)
    {
        $model = new RetiradaModel();
        $retirada = $model->find($id);

        if (! $retirada || $retirada['status'] !== 'aprovada') {
            $this->session->setFlashdata('erro', 'Retirada precisa estar aprovada para ser paga.');

            return redirect()->to('/retiradas');
        }

        try {
            $movimentacao = (new MovimentacaoModel())->registrar(
                $retirada['tipo_entidade'],
                $retirada['entidade_id'],
                'debito',
                (float) $retirada['valor'],
                'Pagamento de retirada #' . $retirada['id'],
                null,
                $this->usuarioId()
            );

            $model->update($id, [
                'status'          => 'paga',
                'movimentacao_id' => $movimentacao['id'],
            ]);

            $this->session->setFlashdata('sucesso', 'Retirada paga e saldo debitado com sucesso.');
        } catch (\RuntimeException $e) {
            $this->session->setFlashdata('erro', $e->getMessage());
        }

        return redirect()->to('/retiradas');
    }
}
