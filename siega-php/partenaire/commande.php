<?php
require_once __DIR__ . '/../includes/config.php';
$user  = requireClient();
$depth = 1;
$pageTitle = 'Passer une commande';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $id_produit = (int)($_POST['id_produit'] ?? 0);
    $quantite   = trim($_POST['quantite'] ?? '');
    $port       = trim($_POST['port']     ?? '');
    $note       = trim($_POST['note']     ?? '');

    if (!$id_produit)                            $errors[] = 'Sélectionnez un produit.';
    if (!is_numeric($quantite) || $quantite <= 0) $errors[] = 'Quantité invalide.';
    if (!$port)                                   $errors[] = 'Le port de destination est obligatoire.';

    if (empty($errors)) {
        $db  = getDB();
        $ref = 'CMD-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        // Évite les doublons de référence
        while (true) {
            $c = $db->prepare('SELECT COUNT(*) FROM commandes WHERE reference = ?');
            $c->execute([$ref]);
            if ($c->fetchColumn() == 0) break;
            $ref = 'CMD-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        }

        $db->prepare(
            'INSERT INTO commandes (reference, id_utilisateur, statut_logistique, port_destination, instructions)
             VALUES (?,?,0,?,?)'
        )->execute([$ref, $user['id'], $port, $note]);

        $idCmd = $db->lastInsertId();

        $db->prepare(
            'INSERT INTO lignes_commande (id_commande, id_produit, quantite_tonnes) VALUES (?,?,?)'
        )->execute([$idCmd, $id_produit, $quantite]);

        $success = true;
        $_SESSION['flash_success'] = "Commande $ref enregistrée ! En attente de validation.";
        header('Location: tableau-bord.php'); exit;
    }
}

$produits = getDB()->query('SELECT id_produit, nom_variete FROM produits ORDER BY id_produit')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="container-narrow" style="flex:1 0 auto;">
  <p style="margin-bottom:8px;">
    <a href="tableau-bord.php" style="font-size:13px;color:var(--brun-moyen);">← Retour au tableau de bord</a>
  </p>
  <h1 style="font-size:24px;margin-bottom:4px;">Passer une commande</h1>
  <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:22px;">
    Sélectionnez la variété et indiquez le volume souhaité. Notre équipe confirme la commande sous 24 h.
  </p>

  <?php if (!empty($errors)): ?>
    <div class="notice notice-red">
      <div><?php foreach ($errors as $e): ?><div> <?= htmlspecialchars($e) ?></div><?php endforeach; ?></div>
    </div>
  <?php endif; ?>

  <div class="card card-pad">
    <form method="POST" novalidate>
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

      <div class="field">
        <label class="field-label" for="id_produit">Variété de cacao *</label>
        <select id="id_produit" name="id_produit">
          <option value="">-- Sélectionner --</option>
          <?php foreach ($produits as $p): ?>
            <option value="<?= $p['id_produit'] ?>"
              <?= ((int)($_POST['id_produit'] ?? 0)) === (int)$p['id_produit'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['nom_variete']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <div class="field">
          <label class="field-label" for="quantite">Quantité (tonnes) *</label>
          <input type="number" id="quantite" name="quantite" placeholder="ex : 24" min="1"
                 value="<?= htmlspecialchars($_POST['quantite'] ?? '') ?>">
        </div>
      </div>

      <div class="field">
        <label class="field-label" for="port">Port de destination *</label>
        <input type="text" id="port" name="port" placeholder="ex : Hambourg, Allemagne"
               value="<?= htmlspecialchars($_POST['port'] ?? '') ?>">
      </div>

      <div class="field">
        <label class="field-label" for="note">Note (facultatif)</label>
        <textarea id="note" name="note" placeholder="Précisions sur la livraison, délais souhaités…"><?= htmlspecialchars($_POST['note'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Valider la commande</button>
    </form>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
