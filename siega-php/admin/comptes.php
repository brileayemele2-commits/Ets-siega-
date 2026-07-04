<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();
$depth = 1;
$pageTitle = 'Comptes clients';

$db    = getDB();
$flash = '';

// ── Actions ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $idUser  = (int)($_POST['id_utilisateur'] ?? 0);
    $action  = $_POST['action'] ?? '';

    $allowed = ['actif', 'en_attente', 'suspendu'];
    if ($idUser > 0 && in_array($action, $allowed)) {
        $db->prepare('UPDATE utilisateurs SET statut_compte = ? WHERE id_utilisateur = ? AND role = \'client\'')
           ->execute([$action, $idUser]);

        $labels = ['actif' => 'activé', 'suspendu' => 'suspendu', 'en_attente' => 'remis en attente'];
        $flash  = "Compte #$idUser " . ($labels[$action] ?? $action) . ".";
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
.admin-nav{display:flex;gap:0;border-bottom:2px solid var(--creme-bord);margin-bottom:28px;}
.admin-nav a{padding:10px 20px;font-size:13px;color:var(--brun-moyen);border-bottom:2px solid transparent;margin-bottom:-2px;transition:color .2s;}
.admin-nav a:hover{color:var(--cacao-profond);}
.admin-nav a.active{color:var(--cacao-profond);border-bottom-color:var(--or-cabosse);font-weight:500;}
table{width:100%;border-collapse:collapse;font-size:13px;}
th{text-align:left;padding:8px 12px;font-weight:500;color:var(--texte-doux);border-bottom:1px solid var(--creme-bord);}
td{padding:10px 12px;border-bottom:1px solid var(--creme-bord);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
.filtres{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;}
.filtre-btn{padding:6px 14px;border-radius:999px;font-size:12px;border:1px solid var(--creme-bord);background:var(--blanc);color:var(--brun-moyen);cursor:pointer;text-decoration:none;transition:background .2s;}
.filtre-btn:hover,.filtre-btn.active{background:var(--cacao-profond);color:var(--blanc-casse);border-color:var(--cacao-profond);}
.actions-cell{display:flex;gap:6px;flex-wrap:wrap;}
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

  <h1 style="font-size:24px;margin-bottom:4px;">Comptes clients</h1>
  <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:16px;">
    Validez, suspendez ou remettez en attente les comptes partenaires.
  </p>

  <?php if ($flash): ?>
    <div class="notice notice-green"> <?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>

  <div class="filtres">
    <a href="?statut=all"        class="filtre-btn <?= $filtre === 'all'        ? 'active' : '' ?>">Tous</a>
    <a href="?statut=en_attente" class="filtre-btn <?= $filtre === 'en_attente' ? 'active' : '' ?>">En attente</a>
    <a href="?statut=actif"      class="filtre-btn <?= $filtre === 'actif'      ? 'active' : '' ?>">Actifs</a>
    <a href="?statut=suspendu"   class="filtre-btn <?= $filtre === 'suspendu'   ? 'active' : '' ?>">Suspendus</a>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>Entreprise</th>
          <th>Contact</th>
          <th>Pays</th>
          <th>Secteur</th>
          <th>Statut</th>
          <th>Inscrit le</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($clients)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--texte-doux);padding:24px;">Aucun compte pour ce filtre.</td></tr>
        <?php endif; ?>

        <?php foreach ($clients as $cl):
          $statut = $cl['statut_compte'];
          $badgeMap = ['actif' => 'badge-green', 'en_attente' => 'badge-amber', 'suspendu' => 'badge-red'];
          $labelMap = ['actif' => 'Actif', 'en_attente' => 'En attente', 'suspendu' => 'Suspendu'];
        ?>
        <tr>
          <td>
            <strong><?= htmlspecialchars($cl['raison_sociale']) ?></strong><br>
            <span style="font-size:11px;color:var(--texte-doux);">SIRET: <?= htmlspecialchars($cl['siret']) ?></span>
          </td>
          <td>
            <?= htmlspecialchars($cl['prenom'] . ' ' . $cl['nom']) ?><br>
            <span style="font-size:11px;color:var(--texte-doux);"><?= htmlspecialchars($cl['email']) ?></span>
          </td>
          <td><?= htmlspecialchars($cl['pays']) ?></td>
          <td><?= htmlspecialchars($cl['secteur']) ?></td>
          <td>
            <span class="badge <?= $badgeMap[$statut] ?? 'badge-gray' ?>">
              <?= $labelMap[$statut] ?? $statut ?>
            </span>
          </td>
          <td><?= date('d/m/Y', strtotime($cl['date_inscription'])) ?></td>
          <td>
            <div class="actions-cell">
              <?php if ($statut !== 'actif'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_utilisateur" value="<?= $cl['id_utilisateur'] ?>">
                  <input type="hidden" name="action" value="actif">
                  <button class="btn btn-primary btn-sm"> Valider</button>
                </form>
              <?php endif; ?>
              <?php if ($statut !== 'suspendu'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_utilisateur" value="<?= $cl['id_utilisateur'] ?>">
                  <input type="hidden" name="action" value="suspendu">
                  <button class="btn btn-danger btn-sm"> Suspendre</button>
                </form>
              <?php endif; ?>
              <?php if ($statut !== 'en_attente'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_utilisateur" value="<?= $cl['id_utilisateur'] ?>">
                  <input type="hidden" name="action" value="en_attente">
                  <button class="btn btn-outline btn-sm">⏸ Mettre en attente</button>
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
