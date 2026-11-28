<?= $this->extend('layout/publico') ?>

<?= $this->section('conteudo') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Vitrine</a></li>
        <li class="breadcrumb-item active"><?= esc($produto['titulo']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-md-6">
        <?php if (empty($fotos)): ?>
            <img src="<?= esc(foto_url(null), 'attr') ?>" alt="Sem foto" class="img-fluid rounded shadow-sm w-100">
        <?php else: ?>
            <div id="galeria" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="false">
                <div class="carousel-inner">
                    <?php foreach ($fotos as $i => $f): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <img src="<?= esc(foto_url($f['caminho']), 'attr') ?>" class="d-block w-100 produto-img" alt="<?= esc($produto['titulo'], 'attr') ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($fotos) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#galeria" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galeria" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span><span class="visually-hidden">Próxima</span>
                    </button>
                <?php endif; ?>
            </div>

            <?php if (count($fotos) > 1): ?>
                <div class="row g-2 mt-1">
                    <?php foreach ($fotos as $i => $f): ?>
                        <div class="col-3">
                            <img src="<?= esc(foto_url($f['caminho']), 'attr') ?>" alt="" class="thumb-foto border" role="button"
                                 data-bs-target="#galeria" data-bs-slide-to="<?= $i ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <div class="mb-2"><?= badge_status($produto['status']) ?></div>
        <h2><?= esc($produto['titulo']) ?></h2>
        <div class="display-6 fw-bold text-success mb-3"><?= preco_br($produto['preco']) ?></div>

        <table class="table table-sm">
            <tr><th style="width:40%">Tamanho</th><td><?= esc($produto['tamanho']) ?></td></tr>
            <tr><th>Estado</th><td><?= esc(rotulo_estado($produto['estado_conservacao'])) ?></td></tr>
            <tr><th>Categoria</th><td><?= esc($produto['categoria_nome']) ?></td></tr>
            <tr><th>Marca</th><td><?= esc($produto['marca_nome']) ?></td></tr>
        </table>

        <?php if (! empty($produto['descricao'])): ?>
            <h6>Descrição</h6>
            <p class="text-muted"><?= nl2br(esc($produto['descricao'])) ?></p>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-2">Vendedor</h6>
                <div><?= esc($produto['vendedor_nome']) ?></div>
                <div class="text-muted mb-3"><?= esc($produto['vendedor_telefone']) ?></div>
                <?php if ($produto['status'] !== 'vendido'): ?>
                    <a class="btn btn-success w-100" target="_blank" rel="noopener"
                       href="<?= esc(whatsapp_link($produto['vendedor_telefone'], 'Olá! Tenho interesse no produto "' . $produto['titulo'] . '" (' . preco_br($produto['preco']) . ') do Brechó Online.'), 'attr') ?>">
                        Chamar no WhatsApp
                    </a>
                <?php else: ?>
                    <div class="alert alert-secondary mb-0 text-center">Este produto já foi vendido.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
