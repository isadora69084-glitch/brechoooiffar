<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Brechó Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <p class="text-center"><a href="<?= base_url('/') ?>" class="text-decoration-none text-dark fw-bold fs-4">Brechó Online</a></p>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Criar Conta</h3>
                        <?= $this->include('partials/flash') ?>

                        <form action="<?= base_url('cadastro') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" name="nome" class="form-control" id="nome" value="<?= esc(old('nome')) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" id="email" value="<?= esc(old('email')) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefone" class="form-label">Telefone (WhatsApp, com DDD)</label>
                                <input type="text" name="telefone" class="form-control" id="telefone" placeholder="55 99999-9999" value="<?= esc(old('telefone')) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha (mínimo 6 caracteres)</label>
                                <input type="password" name="senha" class="form-control" id="senha" minlength="6" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Cadastrar</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="<?= base_url('login') ?>">Já tem conta? Entre aqui</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
