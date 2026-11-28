<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<?php $editando = isset($usuario); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4"><?= $editando ? 'Editar Usuário' : 'Novo Usuário' ?></h3>

                <form action="<?= base_url($editando ? 'admin/usuarios/atualizar/' . $usuario['id'] : 'admin/usuarios/salvar') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="nome">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= esc(old('nome', $editando ? $usuario['nome'] : '')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email', $editando ? $usuario['email'] : '')) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="telefone">Telefone</label>
                            <input type="text" class="form-control" id="telefone" name="telefone" value="<?= esc(old('telefone', $editando ? $usuario['telefone'] : '')) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="tipo">Tipo</label>
                            <?php $tipoAtual = old('tipo', $editando ? $usuario['tipo'] : 'vendedor'); ?>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="vendedor" <?= $tipoAtual === 'vendedor' ? 'selected' : '' ?>>Vendedor</option>
                                <option value="admin" <?= $tipoAtual === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="senha">Senha <?= $editando ? '(deixe em branco para manter)' : '(mínimo 6 caracteres)' ?></label>
                        <input type="password" class="form-control" id="senha" name="senha" minlength="6" autocomplete="new-password" <?= $editando ? '' : 'required' ?>>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('admin/usuarios') ?>" class="btn btn-secondary">Voltar</a>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
