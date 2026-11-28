<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestão de Marcas</h2>
    <a href="<?= base_url('admin/marcas/novo') ?>" class="btn btn-primary">Nova Marca</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr><th>ID</th><th>Nome</th><th>Produtos</th><th>Ações</th></tr>
            </thead>
            <tbody>
                <?php if (empty($marcas)): ?>
                    <tr><td colspan="4" class="text-center">Nenhuma marca encontrada.</td></tr>
                <?php else: foreach ($marcas as $m): ?>
                    <tr>
                        <td><?= $m['id'] ?></td>
                        <td><?= esc($m['nome']) ?></td>
                        <td><span class="badge bg-secondary"><?= (int) $m['total_produtos'] ?></span></td>
                        <td class="text-nowrap">
                            <a href="<?= base_url('admin/marcas/editar/' . $m['id']) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form action="<?= base_url('admin/marcas/excluir/' . $m['id']) ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Excluir esta marca?')">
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
