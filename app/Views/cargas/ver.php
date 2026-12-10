<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="badge badge-status-<?= $carga['status'] ?> fs-6"><?= esc($statusLabels[$carga['status']]) ?></span>
    </div>
    <div>
        <a href="<?= base_url('cargas/editar/' . $carga['id']) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Editar dados</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Dados da carga</div>
            <div class="card-body">
                <div class="row small">
                    <div class="col-6 mb-2"><span class="text-muted">Cliente:</span><br><?= esc($carga['cliente_nome']) ?></div>
                    <div class="col-6 mb-2"><span class="text-muted">Transportadora:</span><br><?= esc($carga['transportadora_nome'] ?: 'A definir') ?></div>
                    <div class="col-6 mb-2"><span class="text-muted">Origem:</span><br><?= esc($carga['origem']) ?></div>
                    <div class="col-6 mb-2"><span class="text-muted">Destino:</span><br><?= esc($carga['destino']) ?></div>
                    <div class="col-6 mb-2"><span class="text-muted">Peso:</span><br><?= esc($carga['peso_kg'] ?: '-') ?> kg</div>
                    <div class="col-6 mb-2"><span class="text-muted">Valor do frete:</span><br>R$ <?= number_format((float) $carga['valor_frete'], 2, ',', '.') ?></div>
                    <div class="col-6 mb-2"><span class="text-muted">Previsão de entrega:</span><br><?= $carga['data_entrega_prevista'] ? date('d/m/Y', strtotime($carga['data_entrega_prevista'])) : '-' ?></div>
                    <div class="col-6 mb-2"><span class="text-muted">Entrega realizada:</span><br><?= $carga['data_entrega_real'] ? date('d/m/Y', strtotime($carga['data_entrega_real'])) : '-' ?></div>
                    <?php if ($carga['descricao']): ?>
                        <div class="col-12 mb-2"><span class="text-muted">Descrição:</span><br><?= esc($carga['descricao']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Atualizar status</div>
            <div class="card-body">
                <form action="<?= base_url('cargas/status/' . $carga['id']) ?>" method="post" class="row g-2">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <select name="status" class="form-select" required>
                            <?php foreach ($statusLabels as $chave => $label): ?>
                                <option value="<?= $chave ?>" <?= $carga['status'] === $chave ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="observacao" class="form-control" placeholder="Observação (opcional)">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Atualizar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">Histórico de status</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($historico as $h): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge badge-status-<?= $h['status'] ?>"><?= esc($statusLabels[$h['status']]) ?></span>
                            <?php if ($h['observacao']): ?><span class="small text-muted ms-2"><?= esc($h['observacao']) ?></span><?php endif; ?>
                        </div>
                        <div class="text-end small text-muted">
                            <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?><br>
                            <?= esc($h['usuario_nome'] ?: '-') ?>
                        </div>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($historico)): ?>
                    <li class="list-group-item text-center text-muted">Sem histórico.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Vincular Nota Fiscal</div>
            <div class="card-body">
                <form action="<?= base_url('cargas/' . $carga['id'] . '/notas-fiscais') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="text" name="numero" class="form-control form-control-sm" placeholder="Número *" required>
                        </div>
                        <div class="col-6">
                            <input type="text" name="serie" class="form-control form-control-sm" placeholder="Série">
                        </div>
                        <div class="col-12">
                            <input type="text" name="chave_acesso" class="form-control form-control-sm" placeholder="Chave de acesso (44 dígitos)" maxlength="44">
                        </div>
                        <div class="col-6">
                            <input type="text" name="valor" class="form-control form-control-sm" placeholder="Valor (R$)">
                        </div>
                        <div class="col-6">
                            <input type="date" name="data_emissao" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-sm btn-primary w-100 mt-1"><i class="bi bi-link-45deg"></i> Vincular NF</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">Notas fiscais vinculadas</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($notas as $nf): ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>NF <?= esc($nf['numero']) ?></strong><?= $nf['serie'] ? ' / série ' . esc($nf['serie']) : '' ?>
                                <div class="small text-muted"><?= esc($nf['chave_acesso'] ?: 'Sem chave de acesso') ?></div>
                                <div class="small">R$ <?= number_format((float) $nf['valor'], 2, ',', '.') ?><?= $nf['data_emissao'] ? ' · ' . date('d/m/Y', strtotime($nf['data_emissao'])) : '' ?></div>
                            </div>
                            <form action="<?= base_url('cargas/notas-fiscais/' . $nf['id'] . '/remover') ?>" method="post" onsubmit="return confirm('Remover esta NF?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($notas)): ?>
                    <li class="list-group-item text-center text-muted">Nenhuma NF vinculada.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
