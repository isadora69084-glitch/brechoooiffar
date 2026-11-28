<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Brechó Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <p class="text-center"><a href="<?= base_url('/') ?>" class="text-decoration-none text-dark fw-bold fs-4">Brechó Online</a></p>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Iniciar Sessão</h3>
                        <?= $this->include('partials/flash') ?>

                        <form action="<?= base_url('login') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" id="email" value="<?= esc(old('email')) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" id="senha" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="<?= base_url('recuperar-senha') ?>">Esqueci minha senha</a><br>
                            <a href="<?= base_url('cadastro') ?>">Ainda não tem conta? Cadastre-se aqui</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
