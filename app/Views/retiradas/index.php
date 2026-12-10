<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="get">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Todos os status</option>
            <?php foreach ($statusList as $chave => $label): ?>
                <option value="<?= $chave ?>" <?= ($filtros['status'] ?? '') === $chave ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <a href="<?= base_url('retiradas/nova') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Solicitar Retirada</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Entidade</th><th>Valor</th><th>Status</th><th>Solicitante</th><th>Data</th><th class="text-end">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($retiradas as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><?= esc($r['entidade_nome']) ?> <span class="badge bg-light text-dark border"><?= ucfirst($r['tipo_entidade']) ?></span></td>
                    <td>R$ <?= number_format((float) $r['valor'], 2, ',', '.') ?></td>
                    <td>
                        <?php
                        $cores = ['pendente' => 'bg-warning text-dark', 'aprovada' => 'bg-info text-dark', 'rejeitada' => 'bg-danger', 'paga' => 'bg-success'];
                        ?>
                        <span class="badge <?= $cores[$r['status']] ?>"><?= esc($statusList[$r['status']]) ?></span>
                    </td>
                    <td class="small"><?= esc($r['solicitante_nome'] ?: '-') ?></td>
                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                    <td class="text-end">
                        <?php if ($r['status'] === 'pendente'): ?>
                            <form action="<?= base_url('retiradas/aprovar/' . $r['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Aprovar esta retirada?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-lg"></i> Aprovar</button>
                            </form>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRejeitar<?= $r['id'] ?>"><i class="bi bi-x-lg"></i> Rejeitar</button>

                            <div class="modal fade" id="modalRejeitar<?= $r['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?= base_url('retiradas/rejeitar/' . $r['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <div class="modal-header"><h6 class="modal-title">Rejeitar retirada #<?= $r['id'] ?></h6><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <label class="form-label">Motivo</label>
                                                <input type="text" name="motivo_rejeicao" class="form-control" required>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button class="btn btn-danger">Rejeitar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($r['status'] === 'aprovada'): ?>
                            <form action="<?= base_url('retiradas/pagar/' . $r['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Confirmar pagamento e debitar o saldo?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-primary"><i class="bi bi-cash"></i> Confirmar pagamento</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted small"><?= $r['status'] === 'rejeitada' ? esc($r['motivo_rejeicao']) : 'Concluída' ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($retiradas)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma retirada encontrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
