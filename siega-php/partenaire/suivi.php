<?php
require_once __DIR__ . '/../includes/config.php';
$user  = requireClient();
$depth = 1;

$id = (int)($_GET['id'] ?? 0);
$stmt = getDB()->prepare(
    'SELECT c.*, p.nom_variete, lc.quantite_tonnes
     FROM commandes c
     LEFT JOIN lignes_commande lc ON lc.id_commande = c.id_commande
     LEFT JOIN produits p ON p.id_produit = lc.id_produit
     WHERE c.id_commande=? AND c.id_utilisateur=? LIMIT 1'
);
$stmt->execute([$id, $user['id']]);
$cmd = $stmt->fetch();
if (!$cmd) { header('Location: tableau-bord.php'); exit; }

$pageTitle = 'Suivi — '.$cmd['reference'];
$step = (int)$cmd['statut_logistique'];
$pct  = round($step / 5 * 100);

$etapes = [
    0 => ['label'=>'Commande reçue',   'desc'=>'Votre commande est enregistrée et en attente de validation par nos équipes.','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
    1 => ['label'=>'Collecte & tri',    'desc'=>'Les fèves sont en cours de collecte auprès de nos producteurs et de tri qualitatif.','icon'=>'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
    2 => ['label'=>'Conditionnement',   'desc'=>'Mise en sacs jute, palettisation et préparation à l\'expédition en entrepôt.','icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
    3 => ['label'=>'Dédouanement',      'desc'=>'Documents douaniers et certificats phytosanitaires en cours de traitement.','icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
    4 => ['label'=>'En mer',            'desc'=>'Le conteneur est embarqué à bord du navire et en transit vers votre port de destination.','icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    5 => ['label'=>'Livré au port',     'desc'=>'La cargaison est arrivée à destination. Vous pouvez procéder au dédouanement à l\'import.','icon'=>'M5 13l4 4L19 7'],
];

$dateEtapes = [
    1 => $cmd['date_etape_1'] ?? null,
    2 => $cmd['date_etape_2'] ?? null,
    3 => $cmd['date_etape_3'] ?? null,
    4 => $cmd['date_etape_4'] ?? null,
    5 => $cmd['date_etape_5'] ?? null,
];

include __DIR__ . '/../includes/header.php';
?>
<style>
.suivi-header{margin-bottom:28px;}
.suivi-header h1{font-size:22px;margin-bottom:4px;}
.suivi-ref{font-size:13px;color:var(--brun-moyen);}

/* Barre de progression globale */
.global-progress{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:20px 24px;margin-bottom:20px;}
.progress-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.progress-pct{font-family:'Lora',serif;font-size:22px;font-weight:600;color:var(--or-cabosse);}
.progress-track{height:8px;background:var(--creme-bord);border-radius:4px;overflow:hidden;}
.progress-fill{height:100%;border-radius:4px;background:linear-gradient(90deg,var(--or-cabosse),var(--or-vif));transition:width 1s ease;}

/* Timeline horizontale */
.timeline-h{display:flex;justify-content:space-between;align-items:flex-start;position:relative;margin-bottom:32px;padding-top:4px;}
.timeline-h::before{content:'';position:absolute;top:20px;left:40px;right:40px;height:2px;background:var(--creme-bord);z-index:0;}
.tl-step{display:flex;flex-direction:column;align-items:center;gap:8px;flex:1;position:relative;z-index:1;}
.tl-circle{width:40px;height:40px;border-radius:50%;border:2px solid var(--creme-bord);background:var(--blanc);display:flex;align-items:center;justify-content:center;transition:all .4s ease;}
.tl-circle.done{background:var(--vert-txt);border-color:var(--vert-txt);}
.tl-circle.active{background:var(--or-cabosse);border-color:var(--or-cabosse);box-shadow:0 0 0 4px rgba(200,134,44,.2);}
.tl-circle.pending{background:var(--blanc);border-color:var(--creme-bord);}
.tl-circle svg{width:18px;height:18px;}
.tl-circle.done svg,.tl-circle.active svg{stroke:#fff;}
.tl-circle.pending svg{stroke:var(--creme-bord);}
.tl-label{font-size:11px;text-align:center;max-width:70px;line-height:1.3;}
.tl-label.done{color:var(--vert-txt);font-weight:500;}
.tl-label.active{color:var(--or-cabosse);font-weight:600;}
.tl-label.pending{color:var(--texte-doux);}
.tl-date{font-size:10px;color:var(--texte-doux);text-align:center;}

/* Étape active */
.active-step{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:20px 24px;margin-bottom:20px;border-left:4px solid var(--or-cabosse);}
.active-step h3{font-size:15px;margin-bottom:4px;}
.active-step p{font-size:13px;color:var(--brun-moyen);}

/* Documents */
.doc-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;}
.doc-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:16px;text-align:center;}
.doc-icon{font-size:28px;margin-bottom:8px;}
.doc-name{font-size:12px;font-weight:500;margin-bottom:8px;}
.doc-status{font-size:11px;color:var(--texte-doux);}

@media(max-width:640px){
  .timeline-h{overflow-x:auto;padding-bottom:8px;}
  .doc-grid{grid-template-columns:1fr;}
}
</style>

<main class="container" style="flex:1;">
  <p style="margin-bottom:12px;"><a href="tableau-bord.php" style="font-size:13px;color:var(--brun-moyen);">← Tableau de bord</a></p>

  <div class="suivi-header reveal">
    <h1>#<?= htmlspecialchars($cmd['reference']) ?></h1>
    <p class="suivi-ref">
      <?= htmlspecialchars($cmd['nom_variete'] ?? '—') ?> &middot;
      <?= htmlspecialchars($cmd['quantite_tonnes'] ?? '—') ?> t &middot;
      <?= htmlspecialchars($cmd['port_destination']) ?> &middot;
      Commandé le <?= date('d/m/Y', strtotime($cmd['date_creation'])) ?>
    </p>
  </div>

  <!-- Barre progression globale -->
  <div class="global-progress reveal">
    <div class="progress-head">
      <div>
        <div style="font-size:13px;font-weight:500;margin-bottom:2px;">Progression de la livraison</div>
        <div style="font-size:12px;color:var(--brun-moyen);">Étape <?= $step ?> / 5 — <?= statutLabel($step) ?></div>
      </div>
      <div class="progress-pct"><?= $pct ?>%</div>
    </div>
    <div class="progress-track">
      <div class="progress-fill" style="width:<?= $pct ?>%;"></div>
    </div>
  </div>

  <!-- Timeline horizontale -->
  <div class="card card-pad reveal" style="margin-bottom:20px;overflow:visible;">
    <div class="timeline-h">
      <?php foreach ($etapes as $i => $etape):
        $state = $i < $step ? 'done' : ($i === $step ? 'active' : 'pending');
      ?>
        <div class="tl-step">
          <div class="tl-circle <?= $state ?>">
            <?php if ($state === 'done'): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <?php else: ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="<?= $etape['icon'] ?>"/></svg>
            <?php endif; ?>
          </div>
          <div class="tl-label <?= $state ?>"><?= htmlspecialchars($etape['label']) ?></div>
          <?php if ($i > 0 && !empty($dateEtapes[$i])): ?>
            <div class="tl-date"><?= date('d/m', strtotime($dateEtapes[$i])) ?></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Description étape courante -->
  <?php if ($step < 5): ?>
  <div class="active-step reveal">
    <h3>En cours : <?= statutLabel($step) ?></h3>
    <p><?= $etapes[$step]['desc'] ?></p>
  </div>
  <?php else: ?>
  <div class="notice notice-green reveal">
    Votre cargaison est arrivee a destination. Tous vos documents sont disponibles ci-dessous.
  </div>
  <?php endif; ?>

  <!-- Documents -->
  <h2 style="font-size:16px;margin-bottom:14px;" class="reveal">Documents logistiques</h2>
  <div class="doc-grid reveal">
    <?php
    $docs = [
      ['field'=>'pdf_proforma','label'=>'Proforma','icon'=>'📄'],
      ['field'=>'pdf_phytosanitaire','label'=>'Phytosanitaire','icon'=>'🌿'],
      ['field'=>'pdf_connaissement','label'=>'Connaissement (BL)','icon'=>'🚢'],
    ];
    foreach ($docs as $doc):
    ?>
    <div class="doc-card">
      <div class="doc-icon"><?= $doc['icon'] ?></div>
      <div class="doc-name"><?= $doc['label'] ?></div>
      <?php if (!empty($cmd[$doc['field']])): ?>
        <a href="<?= htmlspecialchars($cmd[$doc['field']]) ?>" class="btn btn-outline btn-sm" target="_blank" style="display:inline-flex;margin-top:4px;">Télécharger</a>
      <?php else: ?>
        <div class="doc-status">En attente</div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if ($cmd['instructions']): ?>
    <div class="notice notice-amber" style="margin-top:20px;">
      <?= htmlspecialchars($cmd['instructions']) ?>
    </div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
