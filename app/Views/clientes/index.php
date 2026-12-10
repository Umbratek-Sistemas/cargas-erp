<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('clientes/novo') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo Cliente</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Nome</th><th>Documento</th><th>Contato</th><th>Saldo</th><th>Situação</th><th class="text-end">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?= esc($cliente['nome']) ?></td>
                    <td><?= esc($cliente['documento'] ?: '-') ?></td>
                    <td class="small text-muted"><?= esc($cliente['email'] ?: '-') ?><br><?= esc($cliente['telefone'] ?: '') ?></td>
                    <td>
                        <a href="<?= base_url('saldo/extrato/cliente/' . $cliente['id']) ?>" class="text-decoration-none <?= $cliente['saldo'] < 0 ? 'text-danger' : 'text-success' ?> fw-semibold">
                            R$ <?= number_format((float) $cliente['saldo'], 2, ',', '.') ?>
                        </a>
                    </td>
                    <td><?= $cliente['ativo'] ? '<span class="badge bg-success">Ativo</span>' : '<span class="badge bg-secondary">Inativo</span>' ?></td>
                    <td class="text-end">
                        <a href="<?= base_url('clientes/editar/' . $cliente['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <?php if ($cliente['ativo']): ?>
                            <form action="<?= base_url('clientes/inativar/' . $cliente['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Inativar este cliente?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-slash-circle"></i></button>
                            </form>
                        <?php else: ?>
                            <form action="<?= base_url('clientes/ativar/' . $cliente['id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-circle"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($clientes)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhum cliente cadastrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
