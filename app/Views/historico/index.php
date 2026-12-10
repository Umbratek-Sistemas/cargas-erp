<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card">
    <div class="card-header bg-white fw-semibold">Linha do tempo (últimos 300 eventos)</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="table-light"><tr><th>Data/Hora</th><th>Origem</th><th>Evento</th><th>Detalhe</th><th>Usuário</th></tr></thead>
            <tbody>
            <?php foreach ($eventos as $e): ?>
                <tr>
                    <td class="small text-muted text-nowrap"><?= $e['data_hora'] ? date('d/m/Y H:i', strtotime($e['data_hora'])) : '-' ?></td>
                    <td>
                        <?php
                        $origens = ['status_carga' => 'bg-primary', 'movimentacao' => 'bg-success', 'retirada' => 'bg-warning text-dark'];
                        $rotulos = ['status_carga' => 'Carga', 'movimentacao' => 'Financeiro', 'retirada' => 'Retirada'];
                        ?>
                        <span class="badge <?= $origens[$e['origem']] ?? 'bg-secondary' ?>"><?= $rotulos[$e['origem']] ?? esc($e['origem']) ?></span>
                    </td>
                    <td><?= esc($e['descricao']) ?></td>
                    <td class="small text-muted"><?= esc($e['detalhe'] ?: '-') ?></td>
                    <td class="small"><?= esc($e['usuario_nome'] ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($eventos)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Nenhum evento registrado ainda.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
