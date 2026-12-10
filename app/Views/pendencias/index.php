<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card text-center border-warning"><div class="card-body">
            <div class="text-muted small">Cargas sem NF</div>
            <div class="h4 mb-0"><?= count($cargasSemNf) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-primary"><div class="card-body">
            <div class="text-muted small">Cargas em aberto</div>
            <div class="h4 mb-0"><?= count($cargasEmAberto) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-danger"><div class="card-body">
            <div class="text-muted small">Retiradas p/ aprovar</div>
            <div class="h4 mb-0"><?= count($retiradasPendentes) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-info"><div class="card-body">
            <div class="text-muted small">Retiradas p/ pagar</div>
            <div class="h4 mb-0"><?= count($retiradasAprovadas) ?></div>
        </div></div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-file-earmark-x text-warning"></i> Cargas entregues sem Nota Fiscal vinculada</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>Código</th><th>Cliente</th><th>Entregue em</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cargasSemNf as $c): ?>
                <tr>
                    <td><?= esc($c['codigo']) ?></td>
                    <td><?= esc($c['cliente_nome']) ?></td>
                    <td><?= $c['data_entrega_real'] ? date('d/m/Y', strtotime($c['data_entrega_real'])) : '-' ?></td>
                    <td class="text-end"><a href="<?= base_url('cargas/ver/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary">Vincular NF</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($cargasSemNf)): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Nenhuma pendência.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-box-seam text-primary"></i> Cargas em aberto (não finalizadas)</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>Código</th><th>Cliente</th><th>Status</th><th>Previsão</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cargasEmAberto as $c): ?>
                <tr>
                    <td><?= esc($c['codigo']) ?></td>
                    <td><?= esc($c['cliente_nome']) ?></td>
                    <td><span class="badge badge-status-<?= $c['status'] ?>"><?= esc($statusLabels[$c['status']]) ?></span></td>
                    <td><?= $c['data_entrega_prevista'] ? date('d/m/Y', strtotime($c['data_entrega_prevista'])) : '-' ?></td>
                    <td class="text-end"><a href="<?= base_url('cargas/ver/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary">Ver</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($cargasEmAberto)): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">Nenhuma pendência.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-hourglass-split text-danger"></i> Retiradas aguardando aprovação</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>#</th><th>Entidade</th><th>Valor</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($retiradasPendentes as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><?= esc($r['entidade_nome']) ?></td>
                    <td>R$ <?= number_format((float) $r['valor'], 2, ',', '.') ?></td>
                    <td class="text-end"><a href="<?= base_url('retiradas') ?>" class="btn btn-sm btn-outline-primary">Analisar</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($retiradasPendentes)): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Nenhuma pendência.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-cash-coin text-info"></i> Retiradas aprovadas aguardando pagamento</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>#</th><th>Entidade</th><th>Valor</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($retiradasAprovadas as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><?= esc($r['entidade_nome']) ?></td>
                    <td>R$ <?= number_format((float) $r['valor'], 2, ',', '.') ?></td>
                    <td class="text-end"><a href="<?= base_url('retiradas') ?>" class="btn btn-sm btn-outline-primary">Pagar</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($retiradasAprovadas)): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Nenhuma pendência.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
