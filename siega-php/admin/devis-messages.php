<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();
$depth = 1;
$pageTitle = 'Devis & messages';
$db = getDB();

// Marquer comme lu
if (isset($_GET['lu_devis'])) {
    $db->prepare('UPDATE devis SET statut="traite" WHERE id_devis=?')->execute([(int)$_GET['lu_devis']]);
    header('Location: devis-messages.php'); exit;
}
if (isset($_GET['lu_contact'])) {
    $db->prepare('UPDATE contacts SET lu=1 WHERE id_contact=?')->execute([(int)$_GET['lu_contact']]);
    header('Location: devis-messages.php'); exit;
}
if (isset($_GET['archiver_devis'])) {
    $db->prepare('UPDATE devis SET statut="archive" WHERE id_devis=?')->execute([(int)$_GET['archiver_devis']]);
    header('Location: devis-messages.php'); exit;
}

// Récupérer les données
try {
    $devis    = $db->query('SELECT * FROM devis ORDER BY date_creation DESC')->fetchAll();
} catch (PDOException $e) { $devis = []; }

try {
    $contacts = $db->query('SELECT * FROM contacts ORDER BY date_envoi DESC')->fetchAll();
} catch (PDOException $e) { $contacts = []; }

$nb_devis    = count(array_filter($devis, fn($d) => $d['statut'] === 'nouveau'));
$nb_contacts = count(array_filter($contacts, fn($c) => !$c['lu']));

include __DIR__ . '/../includes/header.php';
?>
<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
.tabs{display:flex;gap:0;border-bottom:2px solid var(--creme-bord);margin-bottom:22px;}
.tab-btn{padding:10px 20px;font-size:14px;cursor:pointer;border:none;background:none;border-bottom:2px solid transparent;margin-bottom:-2px;color:var(--brun-moyen);font-family:'Inter',sans-serif;font-weight:500;transition:color .2s;display:flex;align-items:center;gap:7px;}
.tab-btn:hover{color:var(--cacao-profond);}
.tab-btn.active{color:var(--cacao-profond);border-bottom-color:var(--or-cabosse);}
.tab-content{display:none;}
.tab-content.active{display:block;}
.notif-count{background:#C0392B;color:#fff;border-radius:999px;font-size:10px;font-weight:700;padding:2px 7px;min-width:18px;text-align:center;}
.msg-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:18px 20px;margin-bottom:12px;transition:box-shadow .2s;}
.msg-card:hover{box-shadow:var(--shadow-md);}
.msg-card.nouveau{border-left:4px solid var(--or-cabosse);}
.msg-card.lu{border-left:4px solid var(--creme-bord);opacity:.8;}
.msg-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:8px;}
.msg-who{font-size:14px;font-weight:600;}
.msg-meta{font-size:12px;color:var(--texte-doux);margin-top:2px;}
.msg-sujet{font-size:13px;font-weight:500;color:var(--brun-moyen);margin-bottom:6px;}
.msg-body{font-size:13px;color:var(--cacao-profond);background:var(--blanc-casse);border-radius:var(--radius);padding:10px 14px;line-height:1.6;margin-bottom:12px;}
.msg-actions{display:flex;gap:8px;flex-wrap:wrap;}
.empty-state{text-align:center;padding:48px;color:var(--texte-doux);}
.empty-state p{margin-top:8px;font-size:13px;}
</style>

<main class="container" style="flex:1 0 auto;">
  <div class="admin-nav">
    <a href="tableau-bord.php">Tableau de bord</a>
    <a href="commandes.php">Commandes</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="partenaires.php">Partenaires</a>
    <a href="messagerie.php">Messagerie</a>
    <a href="devis-messages.php" class="active">Devis &amp; messages</a>
    <a href="logs.php">Logs</a>
  </div>

  <h1 style="font-size:24px;margin-bottom:4px;">Devis &amp; messages</h1>
  <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:22px;">
    Demandes de devis et messages reçus depuis le site public.
  </p>

  <!-- Onglets -->
  <div class="tabs">
    <button class="tab-btn active" onclick="switchTab(this,'tab-devis')">
      Demandes de devis
      <?php if ($nb_devis > 0): ?>
        <span class="notif-count"><?= $nb_devis ?></span>
      <?php endif; ?>
    </button>
    <button class="tab-btn" onclick="switchTab(this,'tab-contacts')">
      Messages de contact
      <?php if ($nb_contacts > 0): ?>
        <span class="notif-count"><?= $nb_contacts ?></span>
      <?php endif; ?>
    </button>
  </div>

  <!-- Tab Devis -->
  <div class="tab-content active" id="tab-devis">
    <?php if (empty($devis)): ?>
      <div class="empty-state">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p>Aucune demande de devis reçue pour l'instant.</p>
      </div>
    <?php endif; ?>

    <?php foreach ($devis as $d):
      $isNew = $d['statut'] === 'nouveau';
    ?>
      <div class="msg-card <?= $isNew ? 'nouveau' : 'lu' ?>">
        <div class="msg-head">
          <div>
            <div class="msg-who">
              <?= htmlspecialchars($d['societe']) ?>
              <?php if ($isNew): ?><span class="badge badge-amber" style="margin-left:8px;">Nouveau</span><?php endif; ?>
            </div>
            <div class="msg-meta">
              <?= htmlspecialchars($d['email']) ?> &middot;
              <?= date('d/m/Y à H:i', strtotime($d['date_creation'])) ?>
            </div>
          </div>
          <span class="badge <?= $d['statut']==='archive' ? 'badge-gray' : ($isNew ? 'badge-amber' : 'badge-green') ?>">
            <?= ucfirst($d['statut']) ?>
          </span>
        </div>

        <div class="msg-sujet">
          Produit : <strong><?= htmlspecialchars($d['produit']) ?></strong> &middot;
          Quantité : <strong><?= htmlspecialchars($d['quantite']) ?></strong> &middot;
          Port : <strong><?= htmlspecialchars($d['port']) ?></strong>
        </div>

        <?php if ($d['message']): ?>
          <div class="msg-body"><?= nl2br(htmlspecialchars($d['message'])) ?></div>
        <?php endif; ?>

        <div class="msg-actions">
          <a href="mailto:<?= htmlspecialchars($d['email']) ?>?subject=Réponse à votre demande de devis&body=Bonjour, suite à votre demande concernant <?= urlencode($d['produit']) ?>..."
             class="btn btn-primary btn-sm">Répondre par e-mail</a>
          <?php if ($isNew): ?>
            <a href="?lu_devis=<?= $d['id_devis'] ?>" class="btn btn-outline btn-sm">Marquer comme traité</a>
          <?php endif; ?>
          <?php if ($d['statut'] !== 'archive'): ?>
            <a href="?archiver_devis=<?= $d['id_devis'] ?>" class="btn btn-outline btn-sm"
               onclick="return confirm('Archiver cette demande ?')">Archiver</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Tab Contacts -->
  <div class="tab-content" id="tab-contacts">
    <?php if (empty($contacts)): ?>
      <div class="empty-state">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        <p>Aucun message de contact reçu pour l'instant.</p>
      </div>
    <?php endif; ?>

    <?php foreach ($contacts as $ct): ?>
      <div class="msg-card <?= !$ct['lu'] ? 'nouveau' : 'lu' ?>">
        <div class="msg-head">
          <div>
            <div class="msg-who">
              <?= htmlspecialchars($ct['nom']) ?>
              <?php if (!$ct['lu']): ?>
                <span class="badge badge-amber" style="margin-left:8px;">Non lu</span>
              <?php endif; ?>
            </div>
            <div class="msg-meta">
              <?= htmlspecialchars($ct['email']) ?> &middot;
              <?= date('d/m/Y à H:i', strtotime($ct['date_envoi'])) ?>
            </div>
          </div>
        </div>

        <div class="msg-sujet">Sujet : <strong><?= htmlspecialchars($ct['sujet']) ?></strong></div>
        <div class="msg-body"><?= nl2br(htmlspecialchars($ct['message'])) ?></div>

        <div class="msg-actions">
          <a href="mailto:<?= htmlspecialchars($ct['email']) ?>?subject=Re: <?= urlencode($ct['sujet']) ?>"
             class="btn btn-primary btn-sm">Répondre par e-mail</a>
          <?php if (!$ct['lu']): ?>
            <a href="?lu_contact=<?= $ct['id_contact'] ?>" class="btn btn-outline btn-sm">Marquer comme lu</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<script>
function switchTab(btn, tabId) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById(tabId).classList.add('active');
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
