<?php
require_once __DIR__ . '/../includes/config.php';
$user  = requireClient();
$depth = 1;
$pageTitle = 'Mon profil';
$db = getDB();

$errors = [];

// Charger les données actuelles
$stmt = $db->prepare('SELECT * FROM utilisateurs WHERE id_utilisateur=?');
$stmt->execute([$user['id']]);
$data = $stmt->fetch();

// Modifier les infos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_infos'])) {
    verifyCsrf();
    $prenom   = trim($_POST['prenom']   ?? '');
    $nom      = trim($_POST['nom']      ?? '');
    $fonction = trim($_POST['fonction'] ?? '');
    $adresse  = trim($_POST['adresse']  ?? '');
    $pays     = trim($_POST['pays']     ?? '');

    if (!$prenom || !$nom) $errors[] = 'Prénom et nom obligatoires.';

    if (empty($errors)) {
        $db->prepare('UPDATE utilisateurs SET prenom=?,nom=?,fonction=?,adresse=?,pays=? WHERE id_utilisateur=?')
           ->execute([$prenom,$nom,$fonction,$adresse,$pays,$user['id']]);
        $_SESSION['user']['prenom'] = $prenom;
        $_SESSION['user']['nom']    = $nom;
        flash('success','Informations mises à jour.');
        header('Location: profil.php'); exit;
    }
}

// Changer le mot de passe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_pwd'])) {
    verifyCsrf();
    $ancien = $_POST['ancien'] ?? '';
    $nouveau = $_POST['nouveau'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!password_verify($ancien, $data['mot_de_passe'])) {
        $errors[] = 'Ancien mot de passe incorrect.';
    } elseif (strlen($nouveau) < 8) {
        $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
    } elseif ($nouveau !== $confirm) {
        $errors[] = 'Les deux nouveaux mots de passe ne correspondent pas.';
    } else {
        $db->prepare('UPDATE utilisateurs SET mot_de_passe=? WHERE id_utilisateur=?')
           ->execute([password_hash($nouveau, PASSWORD_BCRYPT), $user['id']]);
        flash('success','Mot de passe modifié avec succès.');
        header('Location: profil.php'); exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>
<style>
.profil-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:8px;}
.profil-avatar{width:72px;height:72px;border-radius:50%;background:var(--cacao-profond);color:var(--creme);display:flex;align-items:center;justify-content:center;font-family:'Lora',serif;font-size:26px;font-weight:600;margin-bottom:14px;}
.section-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:24px;}
.section-card h2{font-size:16px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--creme-bord);}
@media(max-width:720px){.profil-grid{grid-template-columns:1fr;}}
</style>

<main class="container" style="flex:1;">
  <p style="margin-bottom:12px;"><a href="tableau-bord.php" style="font-size:13px;color:var(--brun-moyen);">← Tableau de bord</a></p>

  <?php if (!empty($errors)): ?>
    <div class="notice notice-red"><div><?php foreach($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div></div>
  <?php endif; ?>
  <?php showFlash(); ?>

  <!-- En-tête profil -->
  <div style="display:flex;align-items:center;gap:18px;margin-bottom:28px;" class="reveal">
    <div class="profil-avatar"><?= strtoupper(substr($data['prenom'],0,1).substr($data['nom'],0,1)) ?></div>
    <div>
      <h1 style="font-size:22px;"><?= htmlspecialchars($data['prenom'].' '.$data['nom']) ?></h1>
      <p style="font-size:13px;color:var(--brun-moyen);"><?= htmlspecialchars($data['fonction']) ?> &middot; <?= htmlspecialchars($data['raison_sociale']) ?></p>
      <p style="font-size:12px;color:var(--texte-doux);"><?= htmlspecialchars($data['email']) ?></p>
    </div>
  </div>

  <div class="profil-grid">
    <!-- Infos personnelles -->
    <div class="section-card reveal">
      <h2>Informations personnelles</h2>
      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-row">
          <div class="field">
            <label class="field-label">Prénom</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($data['prenom']) ?>">
          </div>
          <div class="field">
            <label class="field-label">Nom</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($data['nom']) ?>">
          </div>
        </div>
        <div class="field">
          <label class="field-label">Fonction</label>
          <input type="text" name="fonction" value="<?= htmlspecialchars($data['fonction']) ?>">
        </div>
        <div class="field">
          <label class="field-label">Pays</label>
          <input type="text" name="pays" value="<?= htmlspecialchars($data['pays']) ?>">
        </div>
        <div class="field">
          <label class="field-label">Adresse</label>
          <textarea name="adresse"><?= htmlspecialchars($data['adresse']) ?></textarea>
        </div>
        <button type="submit" name="save_infos" class="btn btn-primary btn-block">Enregistrer</button>
      </form>
    </div>

    <!-- Changer mot de passe -->
    <div class="section-card reveal delay-2">
      <h2>Changer le mot de passe</h2>
      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="field">
          <label class="field-label">Mot de passe actuel</label>
          <input type="password" name="ancien" placeholder="••••••••">
        </div>
        <div class="field">
          <label class="field-label">Nouveau mot de passe</label>
          <input type="password" name="nouveau" placeholder="Au moins 8 caractères">
        </div>
        <div class="field">
          <label class="field-label">Confirmer le nouveau mot de passe</label>
          <input type="password" name="confirm" placeholder="••••••••">
        </div>
        <button type="submit" name="save_pwd" class="btn btn-primary btn-block">Modifier le mot de passe</button>
      </form>

      <!-- Infos société (lecture seule) -->
      <div style="margin-top:28px;padding-top:20px;border-top:1px solid var(--creme-bord);">
        <p style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--texte-doux);margin-bottom:12px;">Informations société</p>
        <div style="font-size:13px;color:var(--brun-moyen);line-height:2;">
          <div><strong>Raison sociale :</strong> <?= htmlspecialchars($data['raison_sociale']) ?></div>
          <div><strong>SIRET/RC :</strong> <?= htmlspecialchars($data['siret']) ?></div>
          <div><strong>Secteur :</strong> <?= htmlspecialchars($data['secteur']) ?></div>
          <div><strong>Membre depuis :</strong> <?= date('d/m/Y', strtotime($data['date_inscription'])) ?></div>
        </div>
        <p style="font-size:11px;color:var(--texte-doux);margin-top:8px;">Pour modifier ces informations, contactez-nous.</p>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
