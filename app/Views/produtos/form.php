<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<?php
$editando = isset($produto);
$v = static fn (string $campo, $padrao = '') => old($campo, $editando ? $produto[$campo] : $padrao);
?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-4"><?= $editando ? 'Editar Produto' : 'Novo Produto' ?></h3>

                <form action="<?= base_url($editando ? 'painel/produtos/atualizar/' . $produto['id'] : 'painel/produtos/salvar') ?>"
                      method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="titulo">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" value="<?= esc($v('titulo')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="descricao">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="4"><?= esc($v('descricao')) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="preco">Preço (R$)</label>
                            <input type="text" inputmode="decimal" class="form-control" id="preco" name="preco" placeholder="49,90"
                                   value="<?= esc($editando && ! old('preco') ? number_format((float) $produto['preco'], 2, ',', '') : old('preco')) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="tamanho">Tamanho</label>
                            <input type="text" class="form-control" id="tamanho" name="tamanho" maxlength="20" placeholder="P, M, G, 38, 42..." value="<?= esc($v('tamanho')) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="estado_conservacao">Estado de conservação</label>
                            <?php $estadoAtual = $v('estado_conservacao', 'seminovo'); ?>
                            <select class="form-select" id="estado_conservacao" name="estado_conservacao" required>
                                <?php foreach (['novo' => 'Novo', 'seminovo' => 'Seminovo', 'usado' => 'Usado'] as $val => $rot): ?>
                                    <option value="<?= $val ?>" <?= $estadoAtual === $val ? 'selected' : '' ?>><?= $rot ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="categoria_id">Categoria</label>
                            <?php $catAtual = (string) $v('categoria_id'); ?>
                            <select class="form-select" id="categoria_id" name="categoria_id" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($categorias as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= $catAtual === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="marca_id">Marca</label>
                            <?php $marcaAtual = (string) $v('marca_id'); ?>
                            <select class="form-select" id="marca_id" name="marca_id" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($marcas as $m): ?>
                                    <option value="<?= $m['id'] ?>" <?= $marcaAtual === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="fotos">Fotos <?= $editando ? '(adicionar mais)' : '' ?></label>
                        <input type="file" class="form-control" id="fotos" name="fotos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                        <div class="form-text">Uma ou mais imagens (jpg, jpeg, png ou webp), até 2 MB cada. A primeira enviada vira a capa.</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('painel/produtos') ?>" class="btn btn-secondary">Voltar</a>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($editando): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                        <h5 class="mb-0">Status do produto <?= badge_status($produto['status']) ?></h5>
                        <form action="<?= base_url('painel/produtos/status/' . $produto['id']) ?>" method="post" class="d-flex gap-2">
                            <?= csrf_field() ?>
                            <select name="status" class="form-select">
                                <?php foreach (['disponivel' => 'Disponível', 'reservado' => 'Reservado', 'vendido' => 'Vendido'] as $val => $rot): ?>
                                    <option value="<?= $val ?>" <?= $produto['status'] === $val ? 'selected' : '' ?>><?= $rot ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-dark" type="submit">Alterar</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Fotos do produto</h5>
                    <?php if (empty($fotos)): ?>
                        <p class="text-muted mb-0">Nenhuma foto enviada. Na vitrine será exibida a imagem padrão.</p>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($fotos as $f): ?>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="position-relative">
                                        <img src="<?= esc(foto_url($f['caminho']), 'attr') ?>" alt="Foto do produto" class="thumb-foto border">
                                        <?php if ($f['capa']): ?>
                                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Capa</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex gap-1 mt-2">
                                        <?php if (! $f['capa']): ?>
                                            <form action="<?= base_url('painel/fotos/capa/' . $f['id']) ?>" method="post" class="flex-fill">
                                                <?= csrf_field() ?>
                                                <button class="btn btn-sm btn-outline-success w-100" type="submit">Definir capa</button>
                                            </form>
                                        <?php endif; ?>
                                        <form action="<?= base_url('painel/fotos/excluir/' . $f['id']) ?>" method="post" class="flex-fill"
                                              onsubmit="return confirm('Excluir esta foto?')">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-outline-danger w-100" type="submit">Excluir</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
