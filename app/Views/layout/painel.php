<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Brechó Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('painel/produtos') ?>">Brechó Online</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Vitrine</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('painel/produtos') ?>">Produtos</a></li>

                    <?php if (eh_admin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/categorias') ?>">Categorias</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/marcas') ?>">Marcas</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/usuarios') ?>">Usuários</a></li>
                    <?php endif; ?>
                </ul>

                <a href="<?= base_url('painel/perfil') ?>" class="navbar-text me-3 text-decoration-none">
                    Olá, <?= esc(session()->get('nome')) ?> (<?= esc(session()->get('tipo')) ?>)
                </a>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('conteudo') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
