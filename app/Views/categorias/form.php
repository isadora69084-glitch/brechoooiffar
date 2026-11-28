<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<?php $editando = isset($categoria); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4"><?= $editando ? 'Editar Categoria' : 'Nova Categoria' ?></h3>

                <form action="<?= base_url($editando ? 'admin/categorias/atualizar/' . $categoria['id'] : 'admin/categorias/salvar') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome da Categoria</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= esc(old('nome', $editando ? $categoria['nome'] : '')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição (opcional)</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3"><?= esc(old('descricao', $editando ? $categoria['descricao'] : '')) ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('admin/categorias') ?>" class="btn btn-secondary">Voltar</a>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
