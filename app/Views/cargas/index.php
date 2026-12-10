<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= base_url('cargas') ?>" method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Código</label>
                <input type="text" name="codigo" class="form-control form-control-sm" value="<?= esc($filtros['codigo'] ?? '') ?>">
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
                <label class="form-label small mb-1">Cliente</label>
                <select name="cliente_id" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (string) ($filtros['cliente_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
            <div class="col-md-1 text-end">
                <a href="<?= base_url('cargas/novo') ?>" class="btn btn-sm btn-primary w-100"><i class="bi bi-plus-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Código</th><th>Cliente</th><th>Transportadora</th><th>Rota</th><th>Status</th><th>Frete</th><th class="text-end">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cargas as $c): ?>
                <tr>
                    <td><a href="<?= base_url('cargas/ver/' . $c['id']) ?>" class="fw-semibold"><?= esc($c['codigo']) ?></a></td>
                    <td><?= esc($c['cliente_nome']) ?></td>
                    <td><?= esc($c['transportadora_nome'] ?: '-') ?></td>
                    <td class="small"><?= esc($c['origem']) ?> &rarr; <?= esc($c['destino']) ?></td>
                    <td><span class="badge badge-status-<?= $c['status'] ?>"><?= esc($statusLabels[$c['status']]) ?></span></td>
                    <td>R$ <?= number_format((float) $c['valor_frete'], 2, ',', '.') ?></td>
                    <td class="text-end">
                        <a href="<?= base_url('cargas/ver/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="<?= base_url('cargas/editar/' . $c['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($cargas)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma carga encontrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
