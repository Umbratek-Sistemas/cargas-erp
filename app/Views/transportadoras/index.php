<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('transportadoras/novo') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nova Transportadora</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Nome</th><th>Documento</th><th>Contato</th><th>Saldo</th><th>Situação</th><th class="text-end">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($transportadoras as $t): ?>
                <tr>
                    <td><?= esc($t['nome']) ?></td>
                    <td><?= esc($t['documento'] ?: '-') ?></td>
                    <td class="small text-muted"><?= esc($t['email'] ?: '-') ?><br><?= esc($t['telefone'] ?: '') ?></td>
                    <td>
                        <a href="<?= base_url('saldo/extrato/transportadora/' . $t['id']) ?>" class="text-decoration-none <?= $t['saldo'] < 0 ? 'text-danger' : 'text-success' ?> fw-semibold">
                            R$ <?= number_format((float) $t['saldo'], 2, ',', '.') ?>
                        </a>
                    </td>
                    <td><?= $t['ativo'] ? '<span class="badge bg-success">Ativo</span>' : '<span class="badge bg-secondary">Inativo</span>' ?></td>
                    <td class="text-end">
                        <a href="<?= base_url('transportadoras/editar/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <?php if ($t['ativo']): ?>
                            <form action="<?= base_url('transportadoras/inativar/' . $t['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Inativar esta transportadora?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-slash-circle"></i></button>
                            </form>
                        <?php else: ?>
                            <form action="<?= base_url('transportadoras/ativar/' . $t['id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-circle"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($transportadoras)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma transportadora cadastrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
