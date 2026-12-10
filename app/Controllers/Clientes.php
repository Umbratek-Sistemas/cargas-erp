<?php

namespace App\Controllers;

use App\Models\ClienteModel;
use App\Models\SaldoModel;

class Clientes extends BaseController
{
    public function index()
    {
        $model = new ClienteModel();
        $saldoModel = new SaldoModel();

        $clientes = $model->orderBy('nome', 'ASC')->findAll();
        foreach ($clientes as &$cliente) {
            $cliente['saldo'] = $saldoModel->valorAtual('cliente', $cliente['id']);
        }

        return view('clientes/index', [
            'titulo'   => 'Clientes',
            'clientes' => $clientes,
        ]);
    }

    public function novo()
    {
        return view('clientes/form', [
            'titulo'  => 'Novo Cliente',
            'cliente' => null,
        ]);
    }

    public function salvar()
    {
        $model = new ClienteModel();

        $dados = $this->dadosFormulario();

        if (! $model->insert($dados)) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to('/clientes/novo')->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Cliente cadastrado com sucesso.');

        return redirect()->to('/clientes');
    }

    public function editar(int $id)
    {
        $model = new ClienteModel();
        $cliente = $model->find($id);

        if (! $cliente) {
            $this->session->setFlashdata('erro', 'Cliente não encontrado.');

            return redirect()->to('/clientes');
        }

        return view('clientes/form', [
            'titulo'  => 'Editar Cliente',
            'cliente' => $cliente,
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new ClienteModel();

        if (! $model->find($id)) {
            $this->session->setFlashdata('erro', 'Cliente não encontrado.');

            return redirect()->to('/clientes');
        }

        $dados = $this->dadosFormulario();

        if (! $model->update($id, $dados)) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to("/clientes/editar/{$id}")->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Cliente atualizado com sucesso.');

        return redirect()->to('/clientes');
    }

    public function inativar(int $id)
    {
        (new ClienteModel())->update($id, ['ativo' => 0]);
        $this->session->setFlashdata('sucesso', 'Cliente inativado.');

        return redirect()->to('/clientes');
    }

    public function ativar(int $id)
    {
        (new ClienteModel())->update($id, ['ativo' => 1]);
        $this->session->setFlashdata('sucesso', 'Cliente reativado.');

        return redirect()->to('/clientes');
    }

    private function dadosFormulario(): array
    {
        return [
            'nome'      => trim((string) $this->request->getPost('nome')),
            'documento' => trim((string) $this->request->getPost('documento')),
            'email'     => trim((string) $this->request->getPost('email')),
            'telefone'  => trim((string) $this->request->getPost('telefone')),
            'endereco'  => trim((string) $this->request->getPost('endereco')),
        ];
    }
}
