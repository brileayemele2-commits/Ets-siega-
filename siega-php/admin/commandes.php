<?php
require_once __DIR__ . '/../includes/config.php';
$admin = requireAdmin();
$depth = 1;
$pageTitle = 'Gestion des commandes';
$db = getDB();

$flash = '';
$error = '';

// ── Export CSV ───────────────────────────────────────────────
if (isset($_GET['export_csv'])) {
    $rows = $db->query(
        "SELECT c.reference, u.raison_sociale, u.pays, c.port_destination,
                GROUP_CONCAT(p.nom_variete,' (',lc.quantite_tonnes,'t)' SEPARATOR ' | ') AS produits,
                c.statut_logistique, c.date_creation
         FROM commandes c
         JOIN utilisateurs u ON u.id_utilisateur=c.id_utilisateur
         LEFT JOIN lignes_commande lc ON lc.id_commande=c.id_commande
         LEFT JOIN produits p ON p.id_produit=lc.id_produit
         GROUP BY c.id_commande
         ORDER BY c.date_creation DESC"
    )->fetchAll();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="commandes_siega_'.date('Y-m-d').'.csv"');
    header('Cache-Control: no-cache');
    $out = fopen('php://output','w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
    fputcsv($out,['Référence','Client','Pays','Port destination','Produits','Statut','Date'], ';');
    foreach ($rows as $r) {
        fputcsv($out,[
            $r['reference'], $r['raison_sociale'], $r['pays'],
            $r['port_destination'], $r['produits'],
            statutLabel((int)$r['statut_logistique']),
            date('d/m/Y', strtotime($r['date_creation']))
        ], ';');
    }
    fclose($out); exit;
}

// ── Upload document ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_doc'])) {
    verifyCsrf();
    $idCmd  = (int)$_POST['id_commande'];
    $type   = $_POST['doc_type'] ?? '';
    $allowed = ['pdf_proforma','pdf_phytosanitaire','pdf_connaissement'];

    if (in_array($type, $allowed) && !empty($_FILES['doc_file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['doc_file']['name'], PATHINFO_EXTENSION));
        if ($ext === 'pdf' && $_FILES['doc_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/documents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $fname = $type.'_cmd'.$idCmd.'_'.time().'.pdf';
            if (move_uploaded_file($_FILES['doc_file']['tmp_name'], $uploadDir.$fname)) {
                $db->prepare("UPDATE commandes SET $type=? WHERE id_commande=?")
                   ->execute(['uploads/documents/'.$fname, $idCmd]);
                // Notif client
                $cl = $db->prepare('SELECT u.email,u.prenom,c.reference FROM commandes c JOIN utilisateurs u ON u.id_utilisateur=c.id_utilisateur WHERE c.id_commande=?');
                $cl->execute([$idCmd]); $cl = $cl->fetch();
                if ($cl) sendNotification($cl['email'], 'Nouveau document disponible — '.$cl['reference'],
                    'Bonjour '.$cl['prenom'].',<br><br>Un nouveau document est disponible pour votre commande <strong>'.$cl['reference'].'</strong>.<br>Connectez-vous à votre espace partenaire pour le télécharger.');
                logAdmin($admin['id'], 'UPLOAD_DOC', "$type pour commande #$idCmd");
                flash('success', 'Document uploadé avec succès.');
            }
        } else { flash('error', 'Seuls les fichiers PDF sont acceptés.'); }
    }
    header('Location: commandes.php'); exit;
}

// ── Avancer le statut ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avancer'])) {
    verifyCsrf();
    $idCmd = (int)($_POST['id_commande'] ?? 0);
    $stmt  = $db->prepare('SELECT c.statut_logistique, u.email, u.prenom, c.reference FROM commandes c JOIN utilisateurs u ON u.id_utilisateur=c.id_utilisateur WHERE c.id_commande=?');
    $stmt->execute([$idCmd]);
    $row = $stmt->fetch();

    if ($row && (int)$row['statut_logistique'] < 5) {
        $newStep = (int)$row['statut_logistique'] + 1;
        $dateCol = 'date_etape_'.$newStep;
        try {
            $db->prepare("UPDATE commandes SET statut_logistique=?, $dateCol=NOW() WHERE id_commande=?")
               ->execute([$newStep, $idCmd]);
        } catch (PDOException $e) {
            $db->prepare("UPDATE commandes SET statut_logistique=? WHERE id_commande=?")->execute([$newStep,$idCmd]);
        }
        // Email client
        sendNotification($row['email'], 'Mise à jour de votre commande '.$row['reference'],
            'Bonjour '.$row['prenom'].',<br><br>Votre commande <strong>'.$row['reference'].'</strong> est passée à l\'étape :<br><br><strong>'.statutLabel($newStep).'</strong><br><br>Connectez-vous à votre espace pour suivre l\'avancement.');
        logAdmin($admin['id'], 'AVANCE_STATUT', "Commande #$idCmd → étape $newStep");
        flash('success', "Commande #{$row['reference']} : ".statutLabel($newStep).".");
    }
    header('Location: commandes.php'); exit;
}

// Filtre
$filtre = $_GET['statut'] ?? 'all';
$sql = "SELECT c.id_commande, c.reference, c.date_creation, c.statut_logistique,
               c.port_destination, c.pdf_proforma, c.pdf_phytosanitaire, c.pdf_connaissement,
               u.raison_sociale, u.pays,
               GROUP_CONCAT(p.nom_variete,' — ',lc.quantite_tonnes,'t' SEPARATOR ' | ') AS lignes
        FROM commandes c
        JOIN utilisateurs u ON u.id_utilisateur=c.id_utilisateur
        LEFT JOIN lignes_commande lc ON lc.id_commande=c.id_commande
        LEFT JOIN produits p ON p.id_produit=lc.id_produit";
$params = [];
if ($filtre !== 'all' && is_numeric($filtre)) { $sql .= ' WHERE c.statut_logistique=?'; $params[] = (int)$filtre; }
$sql .= ' GROUP BY c.id_commande ORDER BY c.date_creation DESC';
$stmt = $db->prepare($sql); $stmt->execute($params);
$commandes = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
.head-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:12px;}
.filtres{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;}
.filtre-btn{padding:6px 14px;border-radius:999px;font-size:12px;border:1px solid var(--creme-bord);background:var(--blanc);color:var(--brun-moyen);text-decoration:none;transition:background .2s;}
.filtre-btn:hover,.filtre-btn.active{background:var(--cacao-profond);color:var(--blanc-casse);border-color:var(--cacao-profond);}
table{width:100%;border-collapse:collapse;font-size:13px;}
th{text-align:left;padding:8px 12px;font-weight:500;color:var(--texte-doux);border-bottom:1px solid var(--creme-bord);}
td{padding:10px 12px;border-bottom:1px solid var(--creme-bord);vertical-align:middle;}
.btn-group{display:flex;gap:6px;flex-wrap:wrap;align-items:center;}
/* Modale upload */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal{background:var(--blanc);border-radius:var(--radius-card);width:440px;max-width:95vw;box-shadow:0 20px 60px rgba(0,0,0,.25);}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--creme-bord);}
.modal-head h2{font-size:16px;}
.modal-close{background:none;border:none;font-size:22px;cursor:pointer;color:var(--texte-doux);}
.modal-body{padding:20px;}
.doc-row{display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--creme-bord);font-size:13px;}
.doc-row:last-child{border:none;}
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

  <?php showFlash(); ?>

  <div class="head-bar">
    <div>
      <h1 style="font-size:24px;margin-bottom:2px;">Gestion des commandes</h1>
      <p style="font-size:14px;color:var(--brun-moyen);">Avancez les statuts et uploadez les documents logistiques.</p>
    </div>
    <a href="?export_csv=1" class="btn btn-outline btn-sm">Exporter CSV</a>
  </div>

  <div class="filtres">
    <a href="?statut=all" class="filtre-btn <?= $filtre==='all'?'active':'' ?>">Toutes</a>
    <?php for ($i=0;$i<=5;$i++): ?>
      <a href="?statut=<?=$i?>" class="filtre-btn <?= $filtre==$i?'active':'' ?>"><?= statutLabel($i) ?></a>
    <?php endfor; ?>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr><th>Référence</th><th>Client</th><th>Produits</th><th>Port</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($commandes)): ?>
          <tr><td colspan="7" style="text-align:center;padding:24px;color:var(--texte-doux);">Aucune commande.</td></tr>
        <?php endif; ?>
        <?php foreach ($commandes as $c): ?>
        <tr>
          <td><strong>#<?= htmlspecialchars($c['reference']) ?></strong></td>
          <td><?= htmlspecialchars($c['raison_sociale']) ?><br><span style="font-size:11px;color:var(--texte-doux);"><?= htmlspecialchars($c['pays']) ?></span></td>
          <td style="font-size:12px;max-width:160px;color:var(--texte-doux);"><?= htmlspecialchars($c['lignes']??'—') ?></td>
          <td style="font-size:12px;"><?= htmlspecialchars($c['port_destination']) ?></td>
          <td><?= statutBadge((int)$c['statut_logistique']) ?></td>
          <td style="font-size:12px;"><?= date('d/m/Y',strtotime($c['date_creation'])) ?></td>
          <td>
            <div class="btn-group">
              <?php if ((int)$c['statut_logistique'] < 5): ?>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id_commande" value="<?= $c['id_commande'] ?>">
                  <button type="submit" name="avancer" class="btn btn-primary btn-sm">Étape suivante</button>
                </form>
              <?php else: ?>
                <span class="badge badge-green">Livré</span>
              <?php endif; ?>
              <button class="btn btn-outline btn-sm" onclick='ouvrirDocs(<?= json_encode($c) ?>)'>Documents</button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

<!-- Modale documents -->
<div class="modal-bg" id="modalDocs">
  <div class="modal">
    <div class="modal-head">
      <h2>Documents — <span id="modalRef"></span></h2>
      <button class="modal-close" onclick="document.getElementById('modalDocs').classList.remove('open')">×</button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--brun-moyen);margin-bottom:16px;">Uploadez les PDF pour cette commande. Le client en sera notifié.</p>
      <?php
      $docTypes = [
        'pdf_proforma'       => 'Proforma',
        'pdf_phytosanitaire' => 'Certificat phytosanitaire',
        'pdf_connaissement'  => 'Connaissement (BL)',
      ];
      foreach ($docTypes as $field => $label):
      ?>
      <div class="doc-row">
        <span style="font-size:13px;"><?= $label ?></span>
        <form method="POST" enctype="multipart/form-data" style="display:flex;gap:6px;align-items:center;">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <input type="hidden" name="id_commande" id="docCmd_<?= $field ?>">
          <input type="hidden" name="doc_type" value="<?= $field ?>">
          <input type="file" name="doc_file" accept=".pdf" style="font-size:11px;padding:4px;width:160px;">
          <button type="submit" name="upload_doc" class="btn btn-primary btn-sm">Upload</button>
        </form>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
function ouvrirDocs(cmd) {
  document.getElementById('modalRef').textContent = '#'+cmd.reference;
  document.querySelectorAll('[id^="docCmd_"]').forEach(el => el.value = cmd.id_commande);
  document.getElementById('modalDocs').classList.add('open');
}
document.getElementById('modalDocs').addEventListener('click', e => {
  if (e.target === document.getElementById('modalDocs')) e.target.classList.remove('open');
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
