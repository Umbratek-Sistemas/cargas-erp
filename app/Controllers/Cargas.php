<?php

namespace App\Controllers;

use App\Models\CargaModel;
use App\Models\CargaStatusHistoricoModel;
use App\Models\ClienteModel;
use App\Models\NotaFiscalModel;
use App\Models\TransportadoraModel;

class Cargas extends BaseController
{
    public function index()
    {
        $model = new CargaModel();

        $filtros = [
            'status'            => $this->request->getGet('status'),
            'cliente_id'        => $this->request->getGet('cliente_id'),
            'transportadora_id' => $this->request->getGet('transportadora_id'),
            'codigo'            => $this->request->getGet('codigo'),
        ];

        return view('cargas/index', [
            'titulo'          => 'Cargas',
            'cargas'          => $model->listarComRelacionamentos(array_filter($filtros)),
            'clientes'        => (new ClienteModel())->ativos(),
            'transportadoras' => (new TransportadoraModel())->ativas(),
            'statusLabels'    => CargaModel::STATUSES,
            'filtros'         => $filtros,
        ]);
    }

    public function novo()
    {
        return view('cargas/form', [
            'titulo'          => 'Nova Carga',
            'carga'           => null,
            'clientes'        => (new ClienteModel())->ativos(),
            'transportadoras' => (new TransportadoraModel())->ativas(),
        ]);
    }

    public function salvar()
    {
        $model = new CargaModel();
        $dados = $this->dadosFormulario();
        $dados['codigo'] = $model->gerarCodigo();
        $dados['status'] = 'pendente';

        $id = $model->insert($dados);

        if (! $id) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to('/cargas/novo')->withInput();
        }

        (new CargaStatusHistoricoModel())->insert([
            'carga_id'   => $id,
            'status'     => 'pendente',
            'observacao' => 'Carga criada.',
            'usuario_id' => $this->usuarioId(),
        ]);

        $this->session->setFlashdata('sucesso', 'Carga cadastrada com sucesso.');

        return redirect()->to("/cargas/ver/{$id}");
    }

    public function ver(int $id)
    {
        $model = new CargaModel();
        $carga = $model->buscarComRelacionamentos($id);

        if (! $carga) {
            $this->session->setFlashdata('erro', 'Carga não encontrada.');

            return redirect()->to('/cargas');
        }

        return view('cargas/ver', [
            'titulo'    => 'Carga ' . $carga['codigo'],
            'carga'     => $carga,
            'historico' => (new CargaStatusHistoricoModel())->porCarga($id),
            'notas'     => (new NotaFiscalModel())->porCarga($id),
            'statusLabels' => CargaModel::STATUSES,
        ]);
    }

    public function editar(int $id)
    {
        $model = new CargaModel();
        $carga = $model->find($id);

        if (! $carga) {
            $this->session->setFlashdata('erro', 'Carga não encontrada.');

            return redirect()->to('/cargas');
        }

        return view('cargas/form', [
            'titulo'          => 'Editar Carga ' . $carga['codigo'],
            'carga'           => $carga,
            'clientes'        => (new ClienteModel())->ativos(),
            'transportadoras' => (new TransportadoraModel())->ativas(),
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new CargaModel();

        if (! $model->find($id)) {
            $this->session->setFlashdata('erro', 'Carga não encontrada.');

            return redirect()->to('/cargas');
        }

        $dados = $this->dadosFormulario();

        if (! $model->update($id, $dados)) {
            $this->session->setFlashdata('erros', $model->errors());

            return redirect()->to("/cargas/editar/{$id}")->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Carga atualizada com sucesso.');

        return redirect()->to("/cargas/ver/{$id}");
    }

    public function atualizarStatus(int $id)
    {
        $model = new CargaModel();
        $carga = $model->find($id);

        if (! $carga) {
            $this->session->setFlashdata('erro', 'Carga não encontrada.');

            return redirect()->to('/cargas');
        }

        $novoStatus = (string) $this->request->getPost('status');
        $observacao = trim((string) $this->request->getPost('observacao'));

        if (! array_key_exists($novoStatus, CargaModel::STATUSES)) {
            $this->session->setFlashdata('erro', 'Status inválido.');

            return redirect()->to("/cargas/ver/{$id}");
        }

        $camposExtras = ['status' => $novoStatus];

        if ($novoStatus === 'coletado' && ! $carga['data_coleta']) {
            $camposExtras['data_coleta'] = date('Y-m-d');
        }
        if ($novoStatus === 'entregue' && ! $carga['data_entrega_real']) {
            $camposExtras['data_entrega_real'] = date('Y-m-d');
        }

        $model->update($id, $camposExtras);

        (new CargaStatusHistoricoModel())->insert([
            'carga_id'   => $id,
            'status'     => $novoStatus,
            'observacao' => $observacao ?: null,
            'usuario_id' => $this->usuarioId(),
        ]);

        $this->session->setFlashdata('sucesso', 'Status atualizado para "' . CargaModel::STATUSES[$novoStatus] . '".');

        return redirect()->to("/cargas/ver/{$id}");
    }

    public function vincularNotaFiscal(int $id)
    {
        $cargaModel = new CargaModel();

        if (! $cargaModel->find($id)) {
            $this->session->setFlashdata('erro', 'Carga não encontrada.');

            return redirect()->to('/cargas');
        }

        $notaFiscalModel = new NotaFiscalModel();

        $dados = [
            'carga_id'     => $id,
            'numero'       => trim((string) $this->request->getPost('numero')),
            'serie'        => trim((string) $this->request->getPost('serie')),
            'chave_acesso' => trim((string) $this->request->getPost('chave_acesso')),
            'valor'        => (float) str_replace(',', '.', (string) $this->request->getPost('valor')),
            'data_emissao' => $this->request->getPost('data_emissao') ?: null,
        ];

        if (! $notaFiscalModel->insert($dados)) {
            $this->session->setFlashdata('erros', $notaFiscalModel->errors());

            return redirect()->to("/cargas/ver/{$id}")->withInput();
        }

        $this->session->setFlashdata('sucesso', 'Nota fiscal vinculada com sucesso.');

        return redirect()->to("/cargas/ver/{$id}");
    }

    public function removerNotaFiscal(int $notaId)
    {
        $notaFiscalModel = new NotaFiscalModel();
        $nota = $notaFiscalModel->find($notaId);

        if ($nota) {
            $notaFiscalModel->delete($notaId);
            $this->session->setFlashdata('sucesso', 'Nota fiscal removida.');

            return redirect()->to("/cargas/ver/{$nota['carga_id']}");
        }

        return redirect()->to('/cargas');
    }

    private function dadosFormulario(): array
    {
        return [
            'cliente_id'            => (int) $this->request->getPost('cliente_id'),
            'transportadora_id'     => $this->request->getPost('transportadora_id') ?: null,
            'origem'                => trim((string) $this->request->getPost('origem')),
            'destino'               => trim((string) $this->request->getPost('destino')),
            'descricao'             => trim((string) $this->request->getPost('descricao')),
            'peso_kg'               => $this->request->getPost('peso_kg') !== '' ? str_replace(',', '.', (string) $this->request->getPost('peso_kg')) : null,
            'valor_frete'           => str_replace(',', '.', (string) ($this->request->getPost('valor_frete') ?: 0)),
            'data_entrega_prevista' => $this->request->getPost('data_entrega_prevista') ?: null,
        ];
    }
}
