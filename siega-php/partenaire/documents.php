<?php
require_once __DIR__ . '/../includes/config.php';
$user  = requireClient();
$depth = 1;
$pageTitle = 'Mes documents';

// Toutes les commandes avec des documents disponibles
$stmt = getDB()->prepare(
    'SELECT c.id_commande, c.reference, c.date_creation,
            c.pdf_proforma, c.pdf_phytosanitaire, c.pdf_connaissement,
            c.statut_logistique, c.port_destination
     FROM commandes c
     WHERE c.id_utilisateur = ?
     ORDER BY c.date_creation DESC'
);
$stmt->execute([$user['id']]);
$commandes = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="container" style="flex:1 0 auto;">
  <p style="margin-bottom:8px;">
    <a href="tableau-bord.php" style="font-size:13px;color:var(--brun-moyen);">← Tableau de bord</a>
  </p>
  <h1 style="font-size:24px;margin-bottom:4px;">Mes documents</h1>
  <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:24px;">
    Retrouvez ici tous vos documents logistiques par commande.
  </p>

  <?php if (empty($commandes)): ?>
    <div class="notice notice-amber">Aucune commande pour l'instant.</div>
  <?php endif; ?>

  <?php foreach ($commandes as $cmd): ?>
    <div class="card" style="margin-bottom:16px;">
      <div style="padding:14px 18px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--creme-bord);">
        <div>
          <span style="font-weight:600;font-size:14px;">#<?= htmlspecialchars($cmd['reference']) ?></span>
          <span style="font-size:12px;color:var(--brun-moyen);margin-left:10px;">
            <?= htmlspecialchars($cmd['port_destination']) ?> · <?= date('d/m/Y', strtotime($cmd['date_creation'])) ?>
          </span>
        </div>
        <?= statutBadge((int)$cmd['statut_logistique']) ?>
      </div>
      <div>
        <?php
        $docs = [
            'pdf_proforma'       => ' Proforma',
            'pdf_phytosanitaire' => ' Certificat phytosanitaire',
            'pdf_connaissement'  => ' Connaissement (BL)',
        ];
        foreach ($docs as $field => $label):
        ?>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 18px;border-bottom:1px solid var(--creme-bord);">
            <span style="font-size:13px;"><?= $label ?></span>
            <?php if ($cmd[$field]): ?>
              <a href="<?= htmlspecialchars($cmd[$field]) ?>" class="btn btn-outline btn-sm" target="_blank">⬇ Télécharger</a>
            <?php else: ?>
              <span style="font-size:12px;color:var(--texte-doux);">Non disponible</span>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
