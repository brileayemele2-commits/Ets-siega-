<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Catalogue';
$activeNav = 'catalogue';
$depth = 0;

// Récupère tous les produits depuis la BDD, triés par filière
$produits = getDB()->query('SELECT * FROM produits ORDER BY filiere, id_produit')->fetchAll();

// Sépare par filière
$parFiliere = [];
foreach ($produits as $p) {
    $parFiliere[$p['filiere'] ?? 'Cacao'][] = $p;
}

include __DIR__ . '/includes/header.php';
?>

<style>
.cat-hero{background:var(--cacao-profond);padding:40px 24px;text-align:center;color:var(--blanc-casse);}
.cat-hero h1{font-size:32px;margin-bottom:8px;}
.cat-hero p{font-size:15px;color:#EAD8BD;max-width:480px;margin:0 auto;}

/* Onglets filière */
.filiere-tabs{display:flex;justify-content:center;gap:10px;margin:28px 0 0;flex-wrap:wrap;}
.filiere-tab{padding:9px 24px;border-radius:999px;font-size:14px;font-weight:500;cursor:pointer;border:2px solid var(--creme-bord);background:var(--blanc);color:var(--brun-moyen);transition:all .2s;}
.filiere-tab:hover{border-color:var(--brun-moyen);}
.filiere-tab.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}

/* Grille produits */
.product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:22px;margin-top:24px;}
.product-card{display:flex;flex-direction:column;border-radius:var(--radius-card);overflow:hidden;border:1px solid var(--creme-bord);background:var(--blanc);transition:box-shadow .2s,transform .2s;}
.product-card:hover{box-shadow:0 8px 24px rgba(59,35,22,.13);transform:translateY(-3px);}

/* Photo */
.product-photo{width:100%;height:200px;object-fit:cover;display:block;}
.product-photo-placeholder{width:100%;height:200px;display:flex;align-items:center;justify-content:center;font-size:56px;background:linear-gradient(135deg,var(--creme) 0%,var(--or-clair) 100%);}

/* Contenu carte */
.product-body{padding:18px 20px;flex:1;display:flex;flex-direction:column;}
.product-filiere{font-size:11px;font-weight:600;letter-spacing:.6px;text-transform:uppercase;color:var(--texte-doux);margin-bottom:4px;}
.product-filiere.cacao{color:var(--brun-moyen);}
.product-filiere.cafe{color:#4A2C17;}
.product-badge{display:inline-block;font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--or-cabosse);margin-bottom:6px;}
.product-title{font-size:19px;margin-bottom:8px;line-height:1.2;}
.product-desc{font-size:13px;color:var(--brun-moyen);margin-bottom:14px;flex:1;line-height:1.6;}
.product-specs{background:var(--creme);border-radius:var(--radius);padding:10px 14px;font-size:12px;color:var(--brun-moyen);margin-bottom:16px;}
.product-specs strong{display:block;font-size:10px;text-transform:uppercase;letter-spacing:.5px;color:var(--texte-doux);margin-bottom:4px;}

.section-filiere{margin-top:16px;}
.section-filiere.hidden{display:none;}
.filiere-title{font-size:22px;margin-bottom:4px;display:flex;align-items:center;gap:10px;}
.filiere-title span{font-size:20px;}
.filiere-sub{font-size:14px;color:var(--brun-moyen);margin-bottom:16px;}
</style>

<div class="cat-hero">
  <h1>Notre catalogue</h1>
  <p>Cacao et café d'exception, directement issus de nos producteurs camerounais partenaires.</p>
</div>

<main class="container" style="flex:1 0 auto;">

  <!-- Onglets filière -->
  <div class="filiere-tabs">
    <button class="filiere-tab active" onclick="filtrer(this,'tous')">Tous les produits</button>
    <?php foreach (array_keys($parFiliere) as $f): ?>
      <button class="filiere-tab" onclick="filtrer(this,'<?= htmlspecialchars($f) ?>')">
        <?= $f === 'Café' ? '' : '' ?> <?= htmlspecialchars($f) ?>
      </button>
    <?php endforeach; ?>
  </div>

  <!-- Sections par filière -->
  <?php foreach ($parFiliere as $filiere => $prods): ?>
  <div class="section-filiere" data-filiere="<?= htmlspecialchars($filiere) ?>">
    <h2 class="filiere-title">
      <span><?= $filiere === 'Café' ? '' : '' ?></span>
      <?= htmlspecialchars($filiere) ?>
    </h2>
    <p class="filiere-sub">
      <?= $filiere === 'Café'
        ? 'Grains sélectionnés en altitude, pour torréfacteurs et négociants exigeants.'
        : 'Fèves fermentées et séchées selon nos standards de qualité.' ?>
    </p>

    <div class="product-grid">
      <?php foreach ($prods as $p): ?>
      <div class="product-card">

        <!-- Photo -->
        <?php if (!empty($p['photo'])): ?>
          <img src="<?= htmlspecialchars($p['photo']) ?>"
               class="product-photo" alt="<?= htmlspecialchars($p['nom_variete']) ?>"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
          <div class="product-photo-placeholder" style="display:none;">
            <?= $filiere === 'Café' ? '' : '' ?>
          </div>
        <?php else: ?>
          <div class="product-photo-placeholder"><?= $filiere === 'Café' ? '' : '' ?></div>
        <?php endif; ?>

        <div class="product-body">
          <div class="product-filiere <?= strtolower($filiere === 'Café' ? 'cafe' : 'cacao') ?>">
            <?= htmlspecialchars($filiere) ?>
          </div>
          <span class="product-badge"><?= htmlspecialchars($p['code_grade']) ?></span>
          <h3 class="product-title"><?= htmlspecialchars($p['nom_variete']) ?></h3>
          <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>
          <?php if (!empty($p['specifications'])): ?>
          <div class="product-specs">
            <strong>Spécifications</strong>
            <?= htmlspecialchars($p['specifications']) ?>
          </div>
          <?php endif; ?>
          <a href="devis.php?produit=<?= urlencode($p['code_grade']) ?>" class="btn btn-accent">Demander un devis</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>

  <div style="margin-top:36px;text-align:center;">
    <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:16px;">
      Vous souhaitez passer commande directement ?
    </p>
    <a href="inscription.php" class="btn btn-primary">Ouvrir un compte partenaire</a>
  </div>
</main>

<script>
function filtrer(btn, filiere) {
  document.querySelectorAll('.filiere-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.section-filiere').forEach(s => {
    s.classList.toggle('hidden', filiere !== 'tous' && s.dataset.filiere !== filiere);
  });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
