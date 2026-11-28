<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestão de Categorias</h2>
    <a href="<?= base_url('admin/categorias/novo') ?>" class="btn btn-primary">Nova Categoria</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Produtos</th><th>Ações</th></tr>
            </thead>
            <tbody>
                <?php if (empty($categorias)): ?>
                    <tr><td colspan="5" class="text-center">Nenhuma categoria encontrada.</td></tr>
                <?php else: foreach ($categorias as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= esc($cat['nome']) ?></td>
                        <td><?= esc($cat['descricao']) ?></td>
                        <td><span class="badge bg-secondary"><?= (int) $cat['total_produtos'] ?></span></td>
                        <td class="text-nowrap">
                            <a href="<?= base_url('admin/categorias/editar/' . $cat['id']) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form action="<?= base_url('admin/categorias/excluir/' . $cat['id']) ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Excluir esta categoria?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
