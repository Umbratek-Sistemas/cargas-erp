<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Clientes ativos</div>
            <div class="h3 mb-0"><?= $totalClientes ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Transportadoras ativas</div>
            <div class="h3 mb-0"><?= $totalTransportadoras ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total de cargas</div>
            <div class="h3 mb-0"><?= $totalCargas ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning"><div class="card-body">
            <div class="text-muted small">Retiradas pendentes</div>
            <div class="h3 mb-0"><?= $retiradasPendentes ?> <small class="text-muted fs-6">(R$ <?= number_format((float) $valorRetiradasPendentes, 2, ',', '.') ?>)</small></div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($statusLabels as $chave => $label): ?>
        <div class="col-md-2">
            <div class="card text-center"><div class="card-body py-3">
                <span class="badge badge-status-<?= $chave ?> mb-2"><?= esc($label) ?></span>
                <div class="h5 mb-0"><?= $totaisStatus[$chave] ?></div>
            </div></div>
        </div>
    <?php endforeach; ?>
    <div class="col-md-2">
        <div class="card text-center border-danger"><div class="card-body py-3">
            <span class="badge bg-danger mb-2">Sem NF</span>
            <div class="h5 mb-0"><?= $cargasSemNf ?></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Últimas cargas</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light"><tr><th>Código</th><th>Cliente</th><th>Status</th><th>Frete</th></tr></thead>
                    <tbody>
                    <?php foreach ($ultimasCargas as $c): ?>
                        <tr>
                            <td><a href="<?= base_url('cargas/ver/' . $c['id']) ?>"><?= esc($c['codigo']) ?></a></td>
                            <td><?= esc($c['cliente_nome']) ?></td>
                            <td><span class="badge badge-status-<?= $c['status'] ?>"><?= esc($statusLabels[$c['status']]) ?></span></td>
                            <td>R$ <?= number_format((float) $c['valor_frete'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ultimasCargas)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Nenhuma carga cadastrada.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Últimas movimentações</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light"><tr><th>Tipo</th><th>Valor</th><th>Data</th></tr></thead>
                    <tbody>
                    <?php foreach ($ultimasMovimentacoes as $m): ?>
                        <tr>
                            <td><span class="badge <?= $m['tipo'] === 'credito' ? 'bg-success' : 'bg-danger' ?>"><?= ucfirst($m['tipo']) ?></span></td>
                            <td>R$ <?= number_format((float) $m['valor'], 2, ',', '.') ?></td>
                            <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ultimasMovimentacoes)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Nenhuma movimentação registrada.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
