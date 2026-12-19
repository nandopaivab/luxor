<?php
/** @var string $message */
?>
<div class="container py-5 text-center">
  <div class="p-5 rounded border border-secondary bg-dark mx-auto" style="max-width:560px;">
    <i class="bi bi-shield-lock text-warning fs-1 d-block mb-3"></i>
    <h1 class="h3 text-white mb-2">Acesso Restrito (403)</h1>
    <p class="text-secondary mb-4"><?= e($message ?? 'Seu perfil de usuário não possui permissão para acessar este recurso.') ?></p>
    <a href="<?= url('/admin') ?>" class="btn btn-warning">Voltar ao Painel</a>
  </div>
</div>
