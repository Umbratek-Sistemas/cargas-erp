<?php

namespace App\Controllers;

use App\Models\SaldoModel;
use App\Models\TransportadoraModel;

class Transportadoras extends BaseController
{
    public function index()
    {
        $model = new TransportadoraModel();
        $saldoModel = new SaldoModel();

        $transportadoras = $model->orderBy('nome', 'ASC')->findAll();
        foreach ($transportadoras as &$transportadora) {
            $transportadora['saldo'] = $saldoModel->valorAtual('transportadora', $transportadora['id']);
        }

        return view('transportadoras/index', [
            'titulo'          => 'Transportadoras',
            'transportadoras' => $transportadoras,
        ]);
    }

    public function novo()
    {
        return view('transportadoras/form', [
            'titulo'        => 'Nova Transportadora',
            'transportadora' => null,
        ]);
    }

    public function salvar()
    {
        $model = new TransportadoraModel();
        $dados = $this->dadosFormulario();

        if (! $model->insert($dados)) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to('/transportadoras/novo')->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Transportadora cadastrada com sucesso.');

        return redirect()->to('/transportadoras');
    }

    public function editar(int $id)
    {
        $model = new TransportadoraModel();
        $transportadora = $model->find($id);

        if (! $transportadora) {
            $this->session->setFlashdata('erro', 'Transportadora não encontrada.');

            return redirect()->to('/transportadoras');
        }

        return view('transportadoras/form', [
            'titulo'        => 'Editar Transportadora',
            'transportadora' => $transportadora,
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new TransportadoraModel();

        if (! $model->find($id)) {
            $this->session->setFlashdata('erro', 'Transportadora não encontrada.');

            return redirect()->to('/transportadoras');
        }

        $dados = $this->dadosFormulario();

        if (! $model->update($id, $dados)) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to("/transportadoras/editar/{$id}")->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Transportadora atualizada com sucesso.');

        return redirect()->to('/transportadoras');
    }

    public function inativar(int $id)
    {
        (new TransportadoraModel())->update($id, ['ativo' => 0]);
        $this->session->setFlashdata('sucesso', 'Transportadora inativada.');

        return redirect()->to('/transportadoras');
    }

    public function ativar(int $id)
    {
        (new TransportadoraModel())->update($id, ['ativo' => 1]);
        $this->session->setFlashdata('sucesso', 'Transportadora reativada.');

        return redirect()->to('/transportadoras');
    }

    private function dadosFormulario(): array
    {
        return [
            'nome'         => trim((string) $this->request->getPost('nome')),
            'documento'    => trim((string) $this->request->getPost('documento')),
            'email'        => trim((string) $this->request->getPost('email')),
            'telefone'     => trim((string) $this->request->getPost('telefone')),
            'endereco'     => trim((string) $this->request->getPost('endereco')),
            'placa_padrao' => trim((string) $this->request->getPost('placa_padrao')),
        ];
    }
}
