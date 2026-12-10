<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card" style="max-width: 850px;">
    <div class="card-body">
        <form action="<?= $carga ? base_url('cargas/atualizar/' . $carga['id']) : base_url('cargas/salvar') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cliente *</label>
                    <select name="cliente_id" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (string) old('cliente_id', $carga['cliente_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Transportadora</label>
                    <select name="transportadora_id" class="form-select">
                        <option value="">A definir</option>
                        <?php foreach ($transportadoras as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= (string) old('transportadora_id', $carga['transportadora_id'] ?? '') === (string) $t['id'] ? 'selected' : '' ?>><?= esc($t['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Origem *</label>
                    <input type="text" name="origem" class="form-control" required value="<?= esc(old('origem', $carga['origem'] ?? '')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Destino *</label>
                    <input type="text" name="destino" class="form-control" required value="<?= esc(old('destino', $carga['destino'] ?? '')) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Descrição da carga</label>
                <input type="text" name="descricao" class="form-control" value="<?= esc(old('descricao', $carga['descricao'] ?? '')) ?>">
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Peso (kg)</label>
                    <input type="text" name="peso_kg" class="form-control" value="<?= esc(old('peso_kg', $carga['peso_kg'] ?? '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Valor do frete (R$)</label>
                    <input type="text" name="valor_frete" class="form-control" value="<?= esc(old('valor_frete', $carga['valor_frete'] ?? '0')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Previsão de entrega</label>
                    <input type="date" name="data_entrega_prevista" class="form-control" value="<?= esc(old('data_entrega_prevista', $carga['data_entrega_prevista'] ?? '')) ?>">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= base_url('cargas') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
