<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Demande de devis';
$activeNav = '';
$depth = 0;

$errors  = [];
$success = false;
$produitPrefill = htmlspecialchars($_GET['produit'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $societe  = trim($_POST['societe']  ?? '');
    $email    = trim($_POST['email']    ?? '');
    $produit  = trim($_POST['produit']  ?? '');
    $quantite = trim($_POST['quantite'] ?? '');
    $unite    = trim($_POST['unite']    ?? 'Tonnes');
    $port     = trim($_POST['port']     ?? '');
    $message  = trim($_POST['message']  ?? '');

    if (!$societe) $errors[] = 'La raison sociale est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail invalide.';
    if (!$produit) $errors[] = 'Sélectionnez un produit.';
    if (!is_numeric($quantite) || $quantite <= 0) $errors[] = 'Quantité invalide.';
    if (!$port)    $errors[] = 'Le port de destination est obligatoire.';

    if (empty($errors)) {
        try {
            getDB()->prepare(
                'INSERT INTO devis (societe,email,produit,quantite,port,message) VALUES (?,?,?,?,?,?)'
            )->execute([$societe, $email, $produit, "$quantite $unite", $port, $message]);
        } catch (PDOException $e) {}

        // Notif admin
        sendNotification('admin@ets-siega.cm',
            'Nouvelle demande de devis — '.$societe,
            "<strong>$societe</strong> ($email) demande un devis pour :<br>
             Produit : <strong>$produit</strong> — $quantite $unite<br>
             Port : $port<br>Message : ".htmlspecialchars($message)
        );
        $success = true;
    }
}

include __DIR__ . '/includes/header.php';
?>
<style>
.devis-hero{background:var(--creme);border-bottom:1px solid var(--creme-bord);padding:40px 24px;text-align:center;}
.devis-hero h1{font-size:28px;margin-bottom:8px;}
.devis-hero p{font-size:15px;color:var(--brun-moyen);}
</style>

<div class="devis-hero">
  <h1>Demander un devis</h1>
  <p>Remplissez ce formulaire et notre équipe commerciale vous répond sous 48 h.</p>
</div>

<main class="container-narrow" style="flex:1;">
  <?php if ($success): ?>
    <div class="notice notice-green" style="margin-top:24px;">
      Votre demande de devis a bien été enregistrée. Notre équipe vous contactera sous 48 h à l'adresse indiquée.
    </div>
    <p style="text-align:center;margin-top:16px;">
      <a href="index.php" class="btn btn-outline">Retour à l'accueil</a>
    </p>
  <?php else: ?>
    <?php if (!empty($errors)): ?>
      <div class="notice notice-red" style="margin-top:20px;">
        <div><?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div>
      </div>
    <?php endif; ?>

    <form method="POST" class="card card-pad" novalidate style="margin-top:24px;">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <p class="form-section-title" style="margin-top:0;">Votre entreprise</p>
      <div class="form-row">
        <div class="field"><label class="field-label">Raison sociale *</label><input type="text" name="societe" value="<?= htmlspecialchars($_POST['societe'] ?? '') ?>"></div>
        <div class="field"><label class="field-label">E-mail *</label><input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
      </div>
      <p class="form-section-title">Votre besoin</p>
      <div class="field">
        <label class="field-label">Produit *</label>
        <select name="produit">
          <option value="">-- Sélectionner --</option>
          <?php foreach (getDB()->query('SELECT code_grade, nom_variete FROM produits ORDER BY filiere,id_produit')->fetchAll() as $p): ?>
            <option value="<?= htmlspecialchars($p['code_grade']) ?>" <?= ($produitPrefill===$p['code_grade']||($_POST['produit']??'')===$p['code_grade'])?'selected':'' ?>>
              <?= htmlspecialchars($p['nom_variete']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <div class="field"><label class="field-label">Quantité *</label><input type="number" name="quantite" min="1" value="<?= htmlspecialchars($_POST['quantite'] ?? '') ?>"></div>
        <div class="field"><label class="field-label">Unité</label><select name="unite"><option>Tonnes</option><option>Conteneurs</option></select></div>
      </div>
      <div class="field"><label class="field-label">Port de destination *</label><input type="text" name="port" value="<?= htmlspecialchars($_POST['port'] ?? '') ?>"></div>
      <div class="field"><label class="field-label">Message complémentaire</label><textarea name="message"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
      <button type="submit" class="btn btn-primary btn-block">Envoyer la demande</button>
    </form>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
