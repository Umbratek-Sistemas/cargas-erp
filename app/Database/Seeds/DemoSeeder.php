<?php

namespace App\Database\Seeds;

use App\Models\CargaModel;
use App\Models\CargaStatusHistoricoModel;
use App\Models\ClienteModel;
use App\Models\MovimentacaoModel;
use App\Models\NotaFiscalModel;
use App\Models\RetiradaModel;
use App\Models\TransportadoraModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

/**
 * Popula o sistema com dados de demonstração realistas: clientes,
 * transportadoras, cargas em diferentes status (com histórico e NFs),
 * saldos/movimentações e retiradas em diferentes etapas do fluxo.
 *
 * É seguro rodar mais de uma vez: se já existir cliente com o e-mail
 * de demonstração, o seeder não insere os dados novamente.
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        $clienteModel = new ClienteModel();

        if ($clienteModel->where('email', 'financeiro@portoazul.com.br')->first()) {
            echo "DemoSeeder: dados de demonstração já existem, nada a fazer." . PHP_EOL;

            return;
        }

        // Garante que exista ao menos um usuário para assinar as operações
        $userModel = new UserModel();
        $usuarioId = ($userModel->where('email', 'admin@cargas.com')->first()['id'] ?? null);

        // ---------------------------------------------------------------
        // Clientes
        // ---------------------------------------------------------------
        $clientesDados = [
            ['nome' => 'Porto Azul Comércio Exterior', 'documento' => '12.345.678/0001-90', 'email' => 'financeiro@portoazul.com.br', 'telefone' => '(13) 3221-4455', 'endereco' => 'Av. Conselheiro Nébias, 500 - Santos/SP'],
            ['nome' => 'Distribuidora Nova Era LTDA', 'documento' => '23.456.789/0001-01', 'email' => 'contato@novaera.com.br', 'telefone' => '(11) 4002-8922', 'endereco' => 'Rod. Anhanguera, km 12 - Osasco/SP'],
            ['nome' => 'Mercado Central Atacado', 'documento' => '34.567.890/0001-12', 'email' => 'compras@mercadocentral.com.br', 'telefone' => '(19) 3232-1010', 'endereco' => 'Av. das Indústrias, 1200 - Campinas/SP'],
            ['nome' => 'Agroindustrial Bom Campo', 'documento' => '45.678.901/0001-23', 'email' => 'logistica@bomcampo.agr.br', 'telefone' => '(16) 3311-7788', 'endereco' => 'Rod. SP-333, km 40 - Ribeirão Preto/SP'],
            ['nome' => 'Construtora Horizonte S.A.', 'documento' => '56.789.012/0001-34', 'email' => 'suprimentos@horizonteconstrutora.com.br', 'telefone' => '(31) 3555-9090', 'endereco' => 'Av. do Contorno, 900 - Belo Horizonte/MG'],
        ];

        $clientesIds = [];
        foreach ($clientesDados as $dados) {
            $dados['ativo'] = 1;
            $clientesIds[] = $clienteModel->insert($dados, true);
        }

        // ---------------------------------------------------------------
        // Transportadoras
        // ---------------------------------------------------------------
        $transportadoraModel = new TransportadoraModel();

        $transportadorasDados = [
            ['nome' => 'Rápido Litoral Transportes', 'documento' => '11.222.333/0001-44', 'email' => 'operacoes@rapidolitoral.com.br', 'telefone' => '(13) 3299-1122', 'placa_padrao' => 'FLA1D23', 'endereco' => 'Santos/SP'],
            ['nome' => 'TransBrasil Logística', 'documento' => '22.333.444/0001-55', 'email' => 'contato@transbrasil.log.br', 'telefone' => '(11) 3344-5566', 'placa_padrao' => 'BRA2E34', 'endereco' => 'Guarulhos/SP'],
            ['nome' => 'Interestadual Cargas Pesadas', 'documento' => '33.444.555/0001-66', 'email' => 'frota@interestadualcp.com.br', 'telefone' => '(19) 3455-6677', 'placa_padrao' => 'ICP3F45', 'endereco' => 'Campinas/SP'],
            ['nome' => 'ExpressoVale Transportadora', 'documento' => '44.555.666/0001-77', 'email' => 'sac@expressovale.com.br', 'telefone' => '(16) 3566-7788', 'placa_padrao' => 'EXV4G56', 'endereco' => 'Ribeirão Preto/SP'],
        ];

        $transportadorasIds = [];
        foreach ($transportadorasDados as $dados) {
            $dados['ativo'] = 1;
            $transportadorasIds[] = $transportadoraModel->insert($dados, true);
        }

        // ---------------------------------------------------------------
        // Cargas (+ histórico de status + NFs para as já entregues)
        // ---------------------------------------------------------------
        $cargaModel = new CargaModel();
        $historicoModel = new CargaStatusHistoricoModel();
        $notaFiscalModel = new NotaFiscalModel();
        $movimentacaoModel = new MovimentacaoModel();

        // [cliente, transportadora, origem, destino, descricao, peso, frete, status_final, dias_atras]
        $cargasDados = [
            [0, 0, 'Santos/SP', 'São Paulo/SP', 'Contêiner 20 pés - eletrônicos', 8500.00, 4200.00, 'entregue', 12],
            [0, 1, 'Santos/SP', 'Belo Horizonte/MG', 'Contêiner 40 pés - autopeças', 15200.00, 7800.00, 'entregue', 9],
            [1, 1, 'Osasco/SP', 'Curitiba/PR', 'Carga fracionada - eletrodomésticos', 3200.00, 2600.00, 'em_transito', 3],
            [1, 2, 'Osasco/SP', 'Rio de Janeiro/RJ', 'Pallets - material de construção', 6100.00, 3100.00, 'coletado', 2],
            [2, 2, 'Campinas/SP', 'Salvador/BA', 'Granel - grãos', 22000.00, 11500.00, 'entregue', 20],
            [2, 3, 'Campinas/SP', 'Fortaleza/CE', 'Carga geral - bebidas', 9800.00, 6200.00, 'pendente', 1],
            [3, 3, 'Ribeirão Preto/SP', 'Goiânia/GO', 'Insumos agrícolas', 18500.00, 8900.00, 'entregue', 15],
            [3, 0, 'Ribeirão Preto/SP', 'Uberlândia/MG', 'Maquinário agrícola', 12300.00, 5400.00, 'cancelado', 6],
            [4, 1, 'Belo Horizonte/MG', 'Vitória/ES', 'Material de acabamento', 7400.00, 3900.00, 'entregue', 25],
            [4, 3, 'Belo Horizonte/MG', 'Brasília/DF', 'Estrutura metálica pré-fabricada', 26000.00, 13400.00, 'pendente', 0],
        ];

        $fluxoStatus = ['pendente', 'coletado', 'em_transito', 'entregue'];

        foreach ($cargasDados as $i => [$clienteIdx, $transportadoraIdx, $origem, $destino, $descricao, $peso, $frete, $statusFinal, $diasAtras]) {
            $codigo = 'CRG-' . str_pad((string) ($i + 1), 6, '0', STR_PAD_LEFT);
            $dataBase = strtotime("-{$diasAtras} days");

            $dadosCarga = [
                'codigo'                => $codigo,
                'cliente_id'            => $clientesIds[$clienteIdx],
                'transportadora_id'     => $transportadorasIds[$transportadoraIdx],
                'origem'                => $origem,
                'destino'               => $destino,
                'descricao'             => $descricao,
                'peso_kg'               => $peso,
                'valor_frete'           => $frete,
                'status'                => $statusFinal,
                'created_at'            => date('Y-m-d H:i:s', $dataBase),
                'updated_at'            => date('Y-m-d H:i:s', $dataBase),
            ];

            if (in_array($statusFinal, ['coletado', 'em_transito', 'entregue'], true)) {
                $dadosCarga['data_coleta'] = date('Y-m-d', $dataBase);
            }
            if ($statusFinal === 'entregue') {
                $dadosCarga['data_entrega_real'] = date('Y-m-d', strtotime('+2 days', $dataBase));
            }
            if ($statusFinal !== 'cancelado') {
                $dadosCarga['data_entrega_prevista'] = date('Y-m-d', strtotime('+3 days', $dataBase));
            }

            $cargaId = $cargaModel->insert($dadosCarga, true);

            // Histórico de status: percorre o fluxo até o status final (ou pendente + cancelado)
            $etapas = $statusFinal === 'cancelado' ? ['pendente', 'cancelado'] : array_slice($fluxoStatus, 0, array_search($statusFinal, $fluxoStatus, true) + 1);

            foreach ($etapas as $passo => $status) {
                $historicoModel->insert([
                    'carga_id'   => $cargaId,
                    'status'     => $status,
                    'observacao' => $status === 'pendente' ? 'Carga criada.' : null,
                    'usuario_id' => $usuarioId,
                    'created_at' => date('Y-m-d H:i:s', strtotime("+{$passo} hours", $dataBase)),
                ]);
            }

            // NF apenas para cargas já entregues
            if ($statusFinal === 'entregue') {
                $nfInserida = $notaFiscalModel->insert([
                    'carga_id'     => $cargaId,
                    'numero'       => (string) (100000 + $i),
                    'serie'        => '1',
                    'chave_acesso' => str_pad('35260800' . str_pad((string) $i, 6, '0', STR_PAD_LEFT), 44, '0', STR_PAD_RIGHT),
                    'valor'        => $frete,
                    'data_emissao' => date('Y-m-d', strtotime('+2 days', $dataBase)),
                    'created_at'   => date('Y-m-d H:i:s', strtotime('+2 days', $dataBase)),
                ]);

                if (! $nfInserida) {
                    echo 'DemoSeeder: falha ao inserir NF da carga ' . $codigo . ': ' . implode(' | ', $notaFiscalModel->errors()) . PHP_EOL;
                }

                // Movimentação financeira: crédito do frete para a transportadora
                // ao concluir a entrega (usa a mesma regra transacional do sistema).
                $movimentacaoModel->registrar(
                    'transportadora',
                    $transportadorasIds[$transportadoraIdx],
                    'credito',
                    $frete,
                    'Frete referente à carga ' . $codigo,
                    $cargaId,
                    $usuarioId
                );
            }
        }

        // Alguns créditos adicionais para os clientes (ex: bonificação/reembolso)
        $movimentacaoModel->registrar('cliente', $clientesIds[0], 'credito', 1500.00, 'Reembolso de avaria - acordo comercial', null, $usuarioId);
        $movimentacaoModel->registrar('cliente', $clientesIds[2], 'credito', 800.00, 'Crédito promocional', null, $usuarioId);

        // ---------------------------------------------------------------
        // Retiradas em diferentes etapas do fluxo
        // ---------------------------------------------------------------
        $retiradaModel = new RetiradaModel();

        // 1) Pendente, aguardando aprovação
        $retiradaModel->insert([
            'tipo_entidade'          => 'transportadora',
            'entidade_id'            => $transportadorasIds[1],
            'valor'                  => 2500.00,
            'status'                 => 'pendente',
            'observacao'             => 'Solicitação de repasse quinzenal.',
            'solicitante_usuario_id' => $usuarioId,
        ]);

        // 2) Aprovada, aguardando pagamento
        $retiradaModel->insert([
            'tipo_entidade'          => 'transportadora',
            'entidade_id'            => $transportadorasIds[2],
            'valor'                  => 4000.00,
            'status'                 => 'aprovada',
            'observacao'             => 'Repasse referente às cargas do mês.',
            'solicitante_usuario_id' => $usuarioId,
            'aprovador_usuario_id'   => $usuarioId,
        ]);

        // 3) Rejeitada
        $retiradaModel->insert([
            'tipo_entidade'          => 'cliente',
            'entidade_id'            => $clientesIds[0],
            'valor'                  => 5000.00,
            'status'                 => 'rejeitada',
            'observacao'             => 'Solicitação de estorno.',
            'motivo_rejeicao'        => 'Valor acima do saldo disponível na data da solicitação.',
            'solicitante_usuario_id' => $usuarioId,
            'aprovador_usuario_id'   => $usuarioId,
        ]);

        // 4) Já paga (gera a movimentação de débito correspondente)
        $movimentacaoPaga = $movimentacaoModel->registrar(
            'transportadora',
            $transportadorasIds[0],
            'debito',
            1800.00,
            'Pagamento de retirada aprovada',
            null,
            $usuarioId
        );
        $retiradaModel->insert([
            'tipo_entidade'          => 'transportadora',
            'entidade_id'            => $transportadorasIds[0],
            'valor'                  => 1800.00,
            'status'                 => 'paga',
            'observacao'             => 'Repasse já concluído.',
            'solicitante_usuario_id' => $usuarioId,
            'aprovador_usuario_id'   => $usuarioId,
            'movimentacao_id'        => $movimentacaoPaga['id'],
        ]);

        echo 'DemoSeeder: ' . count($clientesIds) . ' clientes, ' . count($transportadorasIds) . ' transportadoras e ' . count($cargasDados) . ' cargas criadas.' . PHP_EOL;
    }
}
