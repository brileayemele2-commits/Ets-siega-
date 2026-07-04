<?php
require_once __DIR__ . '/../includes/config.php';
$admin = requireAdmin();
$depth = 1;
$pageTitle = 'Tableau de bord admin';

$db = getDB();

// KPIs depuis la BDD
$totalActives   = $db->query("SELECT COUNT(*) FROM commandes WHERE statut_logistique < 5")->fetchColumn();
$enAttente      = $db->query("SELECT COUNT(*) FROM commandes WHERE statut_logistique = 0")->fetchColumn();
$partenairesAct = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='client' AND statut_compte='actif'")->fetchColumn();
$demandesAtt    = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='client' AND statut_compte='en_attente'")->fetchColumn();

// Commandes à traiter (5 dernières non livrées)
$cmdRecentes = $db->query(
    "SELECT c.reference, c.statut_logistique, u.raison_sociale
     FROM commandes c
     JOIN utilisateurs u ON u.id_utilisateur = c.id_utilisateur
     WHERE c.statut_logistique < 5
     ORDER BY c.date_creation DESC LIMIT 5"
)->fetchAll();

// Derniers comptes en attente
$compteAttente = $db->query(
    "SELECT raison_sociale, statut_compte, date_inscription
     FROM utilisateurs WHERE role='client'
     ORDER BY date_inscription DESC LIMIT 5"
)->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
.kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px;margin-bottom:26px;}
.kpi{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:18px;}
.kpi .lbl{font-size:12px;color:var(--brun-moyen);}
.kpi .val{font-family:'Lora',serif;font-size:30px;font-weight:600;margin-top:4px;}
.kpi .sub{font-size:11px;color:var(--texte-doux);margin-top:2px;}
.quick-actions{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:26px;}
.panels{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.panel{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:18px;}
.panel h2{font-size:16px;margin-bottom:12px;}
.panel-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid var(--creme-bord);font-size:13px;}
.panel-row:first-of-type{border-top:none;}
@media(max-width:720px){.panels{grid-template-columns:1fr;}}
</style>

<main class="container" style="flex:1;">
  <div class="admin-nav">
    <a href="tableau-bord.php">Tableau de bord</a>
    <a href="commandes.php">Commandes</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="partenaires.php">Partenaires</a>
    <a href="messagerie.php">Messagerie</a>
    <a href="devis-messages.php">Devis &amp; messages</a>
    <a href="logs.php">Logs</a>
  </div>

  <h1 style="font-size:24px;margin-bottom:4px;">Tableau de bord</h1>
  <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:22px;">Vue d'ensemble de l'activité commerciale et logistique.</p>

  <div class="kpi-grid">
    <div class="kpi">
      <div class="lbl">Commandes actives</div>
      <div class="val"><?= $totalActives ?></div>
      <div class="sub">en cours de traitement</div>
    </div>
    <div class="kpi">
      <div class="lbl">En attente de validation</div>
      <div class="val" style="color:var(--ambre-txt);"><?= $enAttente ?></div>
      <div class="sub">commandes à valider</div>
    </div>
    <div class="kpi">
      <div class="lbl">Partenaires actifs</div>
      <div class="val" style="color:var(--vert-txt);"><?= $partenairesAct ?></div>
      <div class="sub">comptes validés</div>
    </div>
    <div class="kpi">
      <div class="lbl">Demandes en attente</div>
      <div class="val" style="color:var(--bleu-txt);"><?= $demandesAtt ?></div>
      <div class="sub">comptes à activer</div>
    </div>
  </div>

  <div class="quick-actions">
    <a href="commandes.php"     class="btn btn-primary">Gérer les commandes</a>
    <a href="catalogue.php"     class="btn btn-outline">Gérer le catalogue</a>
    <a href="partenaires.php"   class="btn btn-outline">Gérer les partenaires</a>
    <a href="devis-messages.php" class="btn btn-outline">Voir les demandes</a>
  </div>

  <div class="panels">
    <!-- Panel commandes -->
    <div class="panel">
      <h2>Commandes à traiter</h2>
      <?php if (empty($cmdRecentes)): ?>
        <p style="font-size:13px;color:var(--texte-doux);">Aucune commande en cours.</p>
      <?php endif; ?>
      <?php foreach ($cmdRecentes as $c): ?>
        <div class="panel-row">
          <span>#<?= htmlspecialchars($c['reference']) ?> · <?= htmlspecialchars($c['raison_sociale']) ?></span>
          <?= statutBadge((int)$c['statut_logistique']) ?>
        </div>
      <?php endforeach; ?>
      <div style="margin-top:12px;">
        <a href="commandes.php" style="font-size:13px;color:var(--brun-moyen);">Voir toutes les commandes →</a>
      </div>
    </div>

    <!-- Panel dernières inscriptions -->
    <div class="panel">
      <h2>Derniers partenaires</h2>
      <?php if (empty($compteAttente)): ?>
        <p style="font-size:13px;color:var(--texte-doux);">Aucune inscription récente.</p>
      <?php endif; ?>
      <?php foreach ($compteAttente as $cl):
        $badgeMap = ['actif'=>'badge-green','en_attente'=>'badge-amber','suspendu'=>'badge-red'];
        $labelMap = ['actif'=>'Actif','en_attente'=>'En attente','suspendu'=>'Suspendu'];
        $s = $cl['statut_compte'];
      ?>
        <div class="panel-row">
          <span><?= htmlspecialchars($cl['raison_sociale']) ?></span>
          <span class="badge <?= $badgeMap[$s] ?? 'badge-gray' ?>"><?= $labelMap[$s] ?? $s ?></span>
        </div>
      <?php endforeach; ?>
      <div style="margin-top:12px;">
        <a href="partenaires.php" style="font-size:13px;color:var(--brun-moyen);">Voir tous les partenaires →</a>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
