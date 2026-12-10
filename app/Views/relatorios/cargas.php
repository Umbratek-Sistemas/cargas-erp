<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="get">
            <div class="col-md-3">
                <label class="form-label small mb-1">De</label>
                <input type="date" name="data_inicio" class="form-control form-control-sm" value="<?= esc($filtros['data_inicio'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Até</label>
                <input type="date" name="data_fim" class="form-control form-control-sm" value="<?= esc($filtros['data_fim'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <?php foreach ($statusLabels as $chave => $label): ?>
                        <option value="<?= $chave ?>" <?= ($filtros['status'] ?? '') === $chave ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">Total de cargas</div>
            <div class="h4 mb-0"><?= count($cargas) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">Total em fretes</div>
            <div class="h4 mb-0">R$ <?= number_format($totalFrete, 2, ',', '.') ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">Peso total (kg)</div>
            <div class="h4 mb-0"><?= number_format($totalPeso, 2, ',', '.') ?></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>Código</th><th>Cliente</th><th>Transportadora</th><th>Status</th><th>Peso</th><th>Frete</th><th>Data</th></tr></thead>
            <tbody>
            <?php foreach ($cargas as $c): ?>
                <tr>
                    <td><?= esc($c['codigo']) ?></td>
                    <td><?= esc($c['cliente_nome']) ?></td>
                    <td><?= esc($c['transportadora_nome'] ?: '-') ?></td>
                    <td><span class="badge badge-status-<?= $c['status'] ?>"><?= esc($statusLabels[$c['status']]) ?></span></td>
                    <td><?= $c['peso_kg'] ? number_format((float) $c['peso_kg'], 2, ',', '.') : '-' ?></td>
                    <td>R$ <?= number_format((float) $c['valor_frete'], 2, ',', '.') ?></td>
                    <td class="small text-muted"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($cargas)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Nenhum resultado para o filtro.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
