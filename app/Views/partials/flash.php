<?php /* RNF08 - mensagens de feedback (flashdata) */ ?>
<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('sucesso')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('erro')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('erro')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            <?php foreach ((array) session()->getFlashdata('erros') as $erro): ?>
                <li><?= esc($erro) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('link_dev')): ?>
    <div class="alert alert-info">
        <strong>Modo desenvolvimento:</strong> e-mail não configurado. Use este link para redefinir a senha:<br>
        <a href="<?= esc(session()->getFlashdata('link_dev'), 'attr') ?>"><?= esc(session()->getFlashdata('link_dev')) ?></a>
    </div>
<?php endif; ?>
