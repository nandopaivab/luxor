<?php
/** @var string $message */
?>
<section class="luxor-section text-center">
  <div class="container py-5">
    <div class="luxor-kicker justify-content-center">Erro 404</div>
    <h1 class="display-2 text-gold mb-3">404</h1>
    <h2 class="h3 mb-3">Página não encontrada</h2>
    <p class="text-sand mx-auto mb-4" style="max-width:560px;">
      <?= e($message ?? 'O endereço procurado não existe ou o imóvel já pode ter sido negociado.') ?>
    </p>
    <div class="d-flex justify-content-center flex-wrap gap-3">
      <a href="<?= url('/') ?>" class="btn btn-luxor-gold">Voltar à Página Inicial</a>
      <a href="<?= url('/comprar') ?>" class="btn btn-luxor-outline">Explorar Imóveis</a>
      <a href="<?= url('/contato') ?>" class="btn btn-luxor-outline">Falar com a Equipe</a>
    </div>
  </div>
</section>
