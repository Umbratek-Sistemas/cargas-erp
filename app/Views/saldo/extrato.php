<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <div class="text-muted small"><?= $tipoEntidade === 'cliente' ? 'Cliente' : 'Transportadora' ?></div>
            <div class="h5 mb-0"><?= esc($entidade['nome']) ?></div>
        </div>
        <div class="text-end">
            <div class="text-muted small">Saldo atual</div>
            <div class="h4 mb-0 <?= $saldoAtual < 0 ? 'text-danger' : 'text-success' ?>">R$ <?= number_format($saldoAtual, 2, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold">Extrato de movimentações</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Data</th><th>Tipo</th><th>Valor</th><th>Saldo anterior</th><th>Saldo novo</th><th>Descrição</th></tr>
            </thead>
            <tbody>
            <?php foreach ($movimentacoes as $m): ?>
                <tr>
                    <td class="small"><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                    <td><span class="badge <?= $m['tipo'] === 'credito' ? 'bg-success' : 'bg-danger' ?>"><?= ucfirst($m['tipo']) ?></span></td>
                    <td>R$ <?= number_format((float) $m['valor'], 2, ',', '.') ?></td>
                    <td class="text-muted small">R$ <?= number_format((float) $m['saldo_anterior'], 2, ',', '.') ?></td>
                    <td class="fw-semibold small">R$ <?= number_format((float) $m['saldo_novo'], 2, ',', '.') ?></td>
                    <td class="small"><?= esc($m['descricao'] ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($movimentacoes)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma movimentação registrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<a href="<?= base_url('saldo') ?>" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i> Voltar</a>

<?= $this->endSection() ?>
