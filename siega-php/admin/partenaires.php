<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();
$depth = 1;
$pageTitle = 'Partenaires';

$db    = getDB();
$flash = '';
$errors = [];

// ── Actions : valider / suspendre / réactiver ────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $idUser = (int)($_POST['id_utilisateur'] ?? 0);
    $action = $_POST['action'] ?? '';
    $allowed = ['actif', 'suspendu', 'en_attente'];

    if ($idUser > 0 && in_array($action, $allowed)) {
        $db->prepare("UPDATE utilisateurs SET statut_compte = ? WHERE id_utilisateur = ? AND role = 'client'")
           ->execute([$action, $idUser]);
        $labels = ['actif' => 'activé', 'suspendu' => 'suspendu', 'en_attente' => 'remis en attente'];
        $flash  = "Partenaire " . ($labels[$action] ?? $action) . ".";
    }
}

// ── Filtre ───────────────────────────────────────────────────
$filtre = $_GET['statut'] ?? 'all';
$sql    = "SELECT * FROM utilisateurs WHERE role = 'client'";
$params = [];
if (in_array($filtre, ['actif', 'en_attente', 'suspendu'])) {
    $sql   .= ' AND statut_compte = ?';
    $params[] = $filtre;
}
$sql .= ' ORDER BY date_inscription DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$clients = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
.head-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;}
.filtres{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;}
.filtre-btn{padding:6px 14px;border-radius:999px;font-size:12px;border:1px solid var(--creme-bord);background:var(--blanc);color:var(--brun-moyen);text-decoration:none;transition:background .2s;}
.filtre-btn:hover,.filtre-btn.active{background:var(--cacao-profond);color:var(--blanc-casse);border-color:var(--cacao-profond);}
table{width:100%;border-collapse:collapse;font-size:13px;}
th{text-align:left;padding:8px 12px;font-weight:500;color:var(--texte-doux);border-bottom:1px solid var(--creme-bord);}
td{padding:10px 12px;border-bottom:1px solid var(--creme-bord);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
.row-actions{display:flex;gap:6px;flex-wrap:wrap;}
.icon-btn{font-size:12px;padding:5px 10px;border-radius:var(--radius);border:1px solid var(--creme-bord);background:var(--blanc);cursor:pointer;color:var(--brun-moyen);}
.icon-btn:hover{background:var(--creme);}
.icon-btn.danger{border-color:#C0392B;color:#C0392B;}
.icon-btn.danger:hover{background:#FDECEA;}
.icon-btn.success{border-color:var(--vert-txt);color:var(--vert-txt);}
.icon-btn.success:hover{background:var(--vert-bg);}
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

  <?php if ($flash): ?>
    <div class="notice notice-green"> <?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>

  <div class="head-bar">
    <div>
      <h1 style="font-size:24px;margin-bottom:2px;">Gestion des partenaires</h1>
      <p style="font-size:14px;color:var(--brun-moyen);">Valider, suspendre ou modifier les comptes partenaires.</p>
    </div>
  </div>

  <div class="filtres">
    <a href="?statut=all"        class="filtre-btn <?= $filtre==='all'        ? 'active':'' ?>">Tous (<?= $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='client'")->fetchColumn() ?>)</a>
    <a href="?statut=en_attente" class="filtre-btn <?= $filtre==='en_attente' ? 'active':'' ?>">En attente</a>
    <a href="?statut=actif"      class="filtre-btn <?= $filtre==='actif'      ? 'active':'' ?>">Actifs</a>
    <a href="?statut=suspendu"   class="filtre-btn <?= $filtre==='suspendu'   ? 'active':'' ?>">Suspendus</a>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr><th>Société</th><th>Pays</th><th>Contact</th><th>Statut</th><th>Inscrit le</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($clients)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--texte-doux);padding:24px;">Aucun partenaire pour ce filtre.</td></tr>
        <?php endif; ?>
        <?php foreach ($clients as $cl):
          $s = $cl['statut_compte'];
          $badgeMap = ['actif'=>'badge-green','en_attente'=>'badge-amber','suspendu'=>'badge-red'];
          $labelMap = ['actif'=>'Actif','en_attente'=>'En attente','suspendu'=>'Suspendu'];
        ?>
        <tr>
          <td>
            <strong><?= htmlspecialchars($cl['raison_sociale']) ?></strong><br>
            <span style="font-size:11px;color:var(--texte-doux);"><?= htmlspecialchars($cl['email']) ?></span>
          </td>
          <td><?= htmlspecialchars($cl['pays']) ?></td>
          <td><?= htmlspecialchars($cl['prenom'] . ' ' . $cl['nom']) ?><br>
            <span style="font-size:11px;color:var(--texte-doux);"><?= htmlspecialchars($cl['fonction']) ?></span>
          </td>
          <td><span class="badge <?= $badgeMap[$s] ?? 'badge-gray' ?>"><?= $labelMap[$s] ?? $s ?></span></td>
          <td><?= date('d/m/Y', strtotime($cl['date_inscription'])) ?></td>
          <td>
            <div class="row-actions">
              <?php if ($s !== 'actif'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_utilisateur" value="<?= $cl['id_utilisateur'] ?>">
                  <input type="hidden" name="action" value="actif">
                  <button class="icon-btn success"> Valider</button>
                </form>
              <?php endif; ?>
              <?php if ($s !== 'suspendu'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_utilisateur" value="<?= $cl['id_utilisateur'] ?>">
                  <input type="hidden" name="action" value="suspendu">
                  <button class="icon-btn danger"> Suspendre</button>
                </form>
              <?php endif; ?>
              <?php if ($s === 'suspendu'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_utilisateur" value="<?= $cl['id_utilisateur'] ?>">
                  <input type="hidden" name="action" value="actif">
                  <button class="icon-btn success"> Réactiver</button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
