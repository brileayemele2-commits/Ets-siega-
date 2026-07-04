<?php
require_once __DIR__ . '/../includes/config.php';
$user  = requireClient();
$depth = 1;
$pageTitle = 'Mon espace';

$db = getDB();

// Commandes avec statut
$stmt = $db->prepare(
    'SELECT c.*, GROUP_CONCAT(p.nom_variete, " — ", lc.quantite_tonnes, " t" SEPARATOR " | ") AS lignes
     FROM commandes c
     LEFT JOIN lignes_commande lc ON lc.id_commande = c.id_commande
     LEFT JOIN produits p ON p.id_produit = lc.id_produit
     WHERE c.id_utilisateur = ?
     GROUP BY c.id_commande ORDER BY c.date_creation DESC'
);
$stmt->execute([$user['id']]);
$commandes = $stmt->fetchAll();

// Stats rapides
$total    = count($commandes);
$encours  = count(array_filter($commandes, fn($c) => $c['statut_logistique'] < 5 && $c['statut_logistique'] > 0));
$livrees  = count(array_filter($commandes, fn($c) => (int)$c['statut_logistique'] === 5));
$attente  = count(array_filter($commandes, fn($c) => (int)$c['statut_logistique'] === 0));

// Messages non lus de l'admin
$msgsNonLus = (int)$db->prepare(
    "SELECT COUNT(*) FROM messages WHERE id_utilisateur=? AND expediteur='admin' AND lu=0"
)->execute([$user['id']]) ? $db->prepare(
    "SELECT COUNT(*) FROM messages WHERE id_utilisateur=? AND expediteur='admin' AND lu=0"
) : null;
$stmt2 = $db->prepare("SELECT COUNT(*) FROM messages WHERE id_utilisateur=? AND expediteur='admin' AND lu=0");
$stmt2->execute([$user['id']]);
$msgsNonLus = (int)$stmt2->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>
<style>
.welcome{margin-bottom:28px;}
.welcome h1{font-size:26px;margin-bottom:4px;}
.welcome p{font-size:14px;color:var(--brun-moyen);}

/* KPIs */
.kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:28px;}
.kpi-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:16px 20px;transition:box-shadow .2s;}
.kpi-card:hover{box-shadow:var(--shadow-md);}
.kpi-card .num{font-family:'Lora',serif;font-size:28px;font-weight:600;line-height:1;}
.kpi-card .lbl{font-size:12px;color:var(--texte-doux);margin-top:4px;}

/* Actions */
.quick-btns{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:28px;}

/* Badge notification */
.notif-badge{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;background:#C0392B;color:#fff;border-radius:50%;font-size:10px;font-weight:700;margin-left:4px;}

/* Commandes */
.section-title{font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--texte-doux);margin-bottom:12px;}
.cmd-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:16px 20px;display:flex;align-items:center;gap:16px;margin-bottom:10px;transition:box-shadow .2s,transform .2s;text-decoration:none;color:inherit;}
.cmd-card:hover{box-shadow:var(--shadow-md);transform:translateX(3px);}
.cmd-progress{flex:1;}
.cmd-ref{font-size:14px;font-weight:600;margin-bottom:2px;}
.cmd-meta{font-size:12px;color:var(--brun-moyen);}
/* Barre de progression */
.progress-bar{height:4px;background:var(--creme-bord);border-radius:2px;margin-top:8px;overflow:hidden;}
.progress-fill{height:100%;border-radius:2px;background:linear-gradient(90deg,var(--or-cabosse),var(--or-vif));transition:width .6s ease;}

.empty-state{text-align:center;padding:48px 24px;color:var(--texte-doux);}
.empty-state svg{margin-bottom:14px;opacity:.4;}
.empty-state h3{font-size:16px;margin-bottom:6px;color:var(--brun-moyen);}
.empty-state p{font-size:13px;}

@media(max-width:640px){.kpi-row{grid-template-columns:1fr 1fr;}}
</style>

<main class="container" style="flex:1;">
  <?php showFlash(); ?>

  <div class="welcome reveal">
    <h1>Bonjour, <?= htmlspecialchars($user['prenom']) ?></h1>
    <p>Bienvenue dans votre espace partenaire — <?= htmlspecialchars($user['raison_sociale']) ?></p>
  </div>

  <!-- KPIs -->
  <div class="kpi-row">
    <div class="kpi-card reveal delay-1">
      <div class="num"><?= $total ?></div>
      <div class="lbl">Commandes totales</div>
    </div>
    <div class="kpi-card reveal delay-2">
      <div class="num" style="color:var(--ambre-txt);"><?= $encours ?></div>
      <div class="lbl">En cours</div>
    </div>
    <div class="kpi-card reveal delay-3">
      <div class="num" style="color:var(--vert-txt);"><?= $livrees ?></div>
      <div class="lbl">Livrées</div>
    </div>
    <div class="kpi-card reveal delay-4">
      <div class="num" style="color:var(--bleu-txt);"><?= $attente ?></div>
      <div class="lbl">En attente validation</div>
    </div>
  </div>

  <!-- Actions rapides -->
  <div class="quick-btns reveal">
    <a href="commande.php"   class="btn btn-primary">+ Passer une commande</a>
    <a href="documents.php"  class="btn btn-outline">Mes documents</a>
    <a href="messagerie.php" class="btn btn-outline">
      Messages
      <?php if ($msgsNonLus > 0): ?>
        <span class="notif-badge"><?= $msgsNonLus ?></span>
      <?php endif; ?>
    </a>
    <a href="profil.php"     class="btn btn-outline">Mon profil</a>
  </div>

  <!-- Liste commandes -->
  <p class="section-title">Mes commandes</p>

  <?php if (empty($commandes)): ?>
    <div class="card empty-state">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path d="M16 3H8L6 7h12l-2-4z"/></svg>
      <h3>Aucune commande pour l'instant</h3>
      <p>Passez votre première commande pour commencer.</p>
      <a href="commande.php" class="btn btn-accent" style="margin-top:16px;display:inline-flex;">Passer une commande</a>
    </div>
  <?php else: ?>
    <?php foreach ($commandes as $cmd):
      $step = (int)$cmd['statut_logistique'];
      $pct  = round($step / 5 * 100);
    ?>
      <a href="suivi.php?id=<?= $cmd['id_commande'] ?>" class="cmd-card reveal">
        <div class="cmd-progress">
          <div class="cmd-ref">#<?= htmlspecialchars($cmd['reference']) ?></div>
          <div class="cmd-meta">
            <?= htmlspecialchars($cmd['lignes'] ?? '—') ?> &middot; <?= htmlspecialchars($cmd['port_destination']) ?>
            &middot; <?= date('d/m/Y', strtotime($cmd['date_creation'])) ?>
          </div>
          <div class="progress-bar">
            <div class="progress-fill" style="width:<?= $pct ?>%;"></div>
          </div>
        </div>
        <?= statutBadge($step) ?>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--texte-doux);flex-shrink:0;"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    <?php endforeach; ?>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
