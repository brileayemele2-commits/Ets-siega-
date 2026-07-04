<?php
require_once __DIR__ . '/../includes/config.php';
$admin = requireAdmin();
$depth = 1;
$pageTitle = 'Logs d\'activité';
$db = getDB();

// Export CSV logs
if (isset($_GET['export_csv'])) {
    $rows = $db->query("SELECT l.date_action, u.prenom, u.nom, l.action, l.details, l.ip FROM logs_admin l JOIN utilisateurs u ON u.id_utilisateur=l.id_admin ORDER BY l.date_action DESC")->fetchAll();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="logs_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output','w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($out,['Date','Admin','Action','Détails','IP'],';');
    foreach ($rows as $r) fputcsv($out,[date('d/m/Y H:i',strtotime($r['date_action'])),$r['prenom'].' '.$r['nom'],$r['action'],$r['details'],$r['ip']],';');
    fclose($out); exit;
}

$logs = $db->query("SELECT l.*,u.prenom,u.nom FROM logs_admin l JOIN utilisateurs u ON u.id_utilisateur=l.id_admin ORDER BY l.date_action DESC LIMIT 200")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
table{width:100%;border-collapse:collapse;font-size:13px;}
th{text-align:left;padding:8px 12px;font-weight:500;color:var(--texte-doux);border-bottom:1px solid var(--creme-bord);}
td{padding:9px 12px;border-bottom:1px solid var(--creme-bord);}
.action-badge{font-size:11px;padding:3px 8px;border-radius:999px;background:var(--bleu-bg);color:var(--bleu-txt);font-family:monospace;}
</style>

<main class="container" style="flex:1;">
  <div class="admin-nav">
    <a href="tableau-bord.php">Tableau de bord</a>
    <a href="commandes.php">Commandes</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="partenaires.php">Partenaires</a>
    <a href="messagerie.php">Messagerie</a>
    <a href="logs.php" class="active">Logs</a>
  </div>

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
    <div>
      <h1 style="font-size:24px;margin-bottom:2px;">Logs d'activité</h1>
      <p style="font-size:14px;color:var(--brun-moyen);">Historique des actions administrateur (200 dernières).</p>
    </div>
    <a href="?export_csv=1" class="btn btn-outline btn-sm">Exporter CSV</a>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr><th>Date</th><th>Admin</th><th>Action</th><th>Détails</th><th>IP</th></tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
          <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--texte-doux);">Aucun log enregistré pour l'instant.</td></tr>
        <?php endif; ?>
        <?php foreach ($logs as $l): ?>
        <tr>
          <td style="white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($l['date_action'])) ?></td>
          <td><?= htmlspecialchars($l['prenom'].' '.$l['nom']) ?></td>
          <td><span class="action-badge"><?= htmlspecialchars($l['action']) ?></span></td>
          <td style="font-size:12px;color:var(--texte-doux);"><?= htmlspecialchars($l['details']) ?></td>
          <td style="font-size:11px;color:var(--texte-doux);font-family:monospace;"><?= htmlspecialchars($l['ip']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
