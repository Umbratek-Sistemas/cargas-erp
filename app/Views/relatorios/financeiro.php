<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="get">
            <div class="col-md-2">
                <label class="form-label small mb-1">De</label>
                <input type="date" name="data_inicio" class="form-control form-control-sm" value="<?= esc($filtros['data_inicio'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Até</label>
                <input type="date" name="data_fim" class="form-control form-control-sm" value="<?= esc($filtros['data_fim'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Entidade</label>
                <select name="tipo_entidade" class="form-select form-select-sm">
                    <option value="">Todas</option>
                    <option value="cliente" <?= ($filtros['tipo_entidade'] ?? '') === 'cliente' ? 'selected' : '' ?>>Clientes</option>
                    <option value="transportadora" <?= ($filtros['tipo_entidade'] ?? '') === 'transportadora' ? 'selected' : '' ?>>Transportadoras</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Tipo</label>
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="credito" <?= ($filtros['tipo'] ?? '') === 'credito' ? 'selected' : '' ?>>Crédito</option>
                    <option value="debito" <?= ($filtros['tipo'] ?? '') === 'debito' ? 'selected' : '' ?>>Débito</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card text-center border-success"><div class="card-body">
            <div class="text-muted small">Total de créditos</div>
            <div class="h4 mb-0 text-success">R$ <?= number_format($totalCreditos, 2, ',', '.') ?></div>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card text-center border-danger"><div class="card-body">
            <div class="text-muted small">Total de débitos</div>
            <div class="h4 mb-0 text-danger">R$ <?= number_format($totalDebitos, 2, ',', '.') ?></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>Data</th><th>Entidade</th><th>Tipo</th><th>Valor</th><th>Descrição</th><th>Usuário</th></tr></thead>
            <tbody>
            <?php foreach ($movimentacoes as $m): ?>
                <tr>
                    <td class="small"><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                    <td><?= ucfirst($m['tipo_entidade']) ?> #<?= $m['entidade_id'] ?></td>
                    <td><span class="badge <?= $m['tipo'] === 'credito' ? 'bg-success' : 'bg-danger' ?>"><?= ucfirst($m['tipo']) ?></span></td>
                    <td>R$ <?= number_format((float) $m['valor'], 2, ',', '.') ?></td>
                    <td class="small"><?= esc($m['descricao'] ?: '-') ?></td>
                    <td class="small text-muted"><?= esc($m['usuario_nome'] ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($movimentacoes)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhum resultado para o filtro.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
