<?php
require_once __DIR__ . '/includes/config.php';
http_response_code(404);
$pageTitle = 'Page introuvable';
$depth = 0;
include __DIR__ . '/includes/header.php';
?>
<style>
.not-found{min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:48px 24px;}
.not-found-inner{max-width:480px;}
.not-found .code{font-family:'Lora',serif;font-size:96px;font-weight:600;color:var(--creme-bord);line-height:1;margin-bottom:12px;}
.not-found h1{font-size:26px;margin-bottom:10px;}
.not-found p{font-size:15px;color:var(--brun-moyen);margin-bottom:28px;line-height:1.6;}
.not-found-links{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;}
</style>
<div class="not-found">
  <div class="not-found-inner reveal">
    <div class="code">404</div>
    <h1>Page introuvable</h1>
    <p>La page que vous cherchez n'existe pas ou a été déplacée. Retournez à l'accueil ou explorez notre catalogue.</p>
    <div class="not-found-links">
      <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
      <a href="catalogue.php" class="btn btn-outline">Voir le catalogue</a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
