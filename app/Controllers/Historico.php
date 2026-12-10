<?php

namespace App\Controllers;

class Historico extends BaseController
{
    /**
     * Histórico unificado de operações: mudanças de status de carga,
     * movimentações financeiras e ciclo de vida das retiradas — tudo
     * em uma única linha do tempo, ordenado do mais recente ao mais antigo.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $sql = "
            SELECT
                'status_carga' as origem,
                h.created_at as data_hora,
                CONCAT('Carga ', c.codigo, ' -> ', h.status) as descricao,
                COALESCE(h.observacao, '') as detalhe,
                u.name as usuario_nome
            FROM carga_status_historico h
            INNER JOIN cargas c ON c.id = h.carga_id
            LEFT JOIN users u ON u.id = h.usuario_id

            UNION ALL

            SELECT
                'movimentacao' as origem,
                m.created_at as data_hora,
                CONCAT(UPPER(m.tipo), ' de R$ ', FORMAT(m.valor, 2), ' (', m.tipo_entidade, ' #', m.entidade_id, ')') as descricao,
                COALESCE(m.descricao, '') as detalhe,
                u.name as usuario_nome
            FROM movimentacoes m
            LEFT JOIN users u ON u.id = m.usuario_id

            UNION ALL

            SELECT
                'retirada' as origem,
                r.updated_at as data_hora,
                CONCAT('Retirada #', r.id, ' -> ', r.status) as descricao,
                COALESCE(r.observacao, '') as detalhe,
                u.name as usuario_nome
            FROM retiradas r
            LEFT JOIN users u ON u.id = COALESCE(r.aprovador_usuario_id, r.solicitante_usuario_id)

            ORDER BY data_hora DESC
            LIMIT 300
        ";

        $eventos = $db->query($sql)->getResultArray();

        return view('historico/index', [
            'titulo'  => 'Histórico de Operações',
            'eventos' => $eventos,
        ]);
    }
}
