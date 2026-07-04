<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Ouverture de compte';
$activeNav = '';
$depth = 0;

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    // Récupération et nettoyage des champs
    $raison   = trim($_POST['raison']   ?? '');
    $siret    = trim($_POST['siret']    ?? '');
    $secteur  = trim($_POST['secteur']  ?? '');
    $pays     = trim($_POST['pays']     ?? '');
    $adresse  = trim($_POST['adresse']  ?? '');
    $prenom   = trim($_POST['prenom']   ?? '');
    $nom      = trim($_POST['nom']      ?? '');
    $fonction = trim($_POST['fonction'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $mdp      = $_POST['mdp']           ?? '';
    $mdp2     = $_POST['mdp2']          ?? '';

    // Validations
    if (!$raison)   $errors[] = 'La raison sociale est obligatoire.';
    if (!$siret)    $errors[] = 'Le numéro SIRET/RC est obligatoire.';
    if (!$secteur)  $errors[] = 'Le secteur d\'activité est obligatoire.';
    if (!$pays)     $errors[] = 'Le pays est obligatoire.';
    if (!$adresse)  $errors[] = 'L\'adresse est obligatoire.';
    if (!$prenom)   $errors[] = 'Le prénom est obligatoire.';
    if (!$nom)      $errors[] = 'Le nom est obligatoire.';
    if (!$fonction) $errors[] = 'La fonction est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse e-mail invalide.';
    if (strlen($mdp) < 8) $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($mdp !== $mdp2)   $errors[] = 'Les deux mots de passe ne correspondent pas.';

    if (empty($errors)) {
        $db = getDB();

        // Vérifie l'unicité de l'email et du siret
        $stmt = $db->prepare('SELECT COUNT(*) FROM utilisateurs WHERE email = ? OR siret = ?');
        $stmt->execute([$email, $siret]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Cette adresse e-mail ou ce numéro SIRET/RC est déjà enregistré.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        $stmt = getDB()->prepare(
            'INSERT INTO utilisateurs
             (raison_sociale, siret, secteur, pays, adresse, prenom, nom, fonction, email, mot_de_passe, role, statut_compte)
             VALUES (?,?,?,?,?,?,?,?,?,?,\'client\',\'en_attente\')'
        );
        $stmt->execute([$raison, $siret, $secteur, $pays, $adresse, $prenom, $nom, $fonction, $email, $hash]);
        $success = true;
    }
}

include __DIR__ . '/includes/header.php';
?>

<style>
.insc-hero{background:var(--creme);border-bottom:1px solid var(--creme-bord);padding:28px 24px;text-align:center;}
.insc-hero h1{font-size:26px;margin-bottom:6px;}
.insc-hero p{font-size:14px;color:var(--brun-moyen);}
</style>

<div class="insc-hero">
  <h1>Ouvrir un compte partenaire</h1>
  <p>Remplissez ce formulaire. Votre compte sera activé sous 48 h après vérification par notre équipe.</p>
</div>

<main class="container-narrow" style="flex:1 0 auto;">
  <?php if ($success): ?>
    <div class="notice notice-green" style="margin-top:24px;">
       Votre demande a bien été enregistrée. Vous recevrez une confirmation par e-mail dès que votre compte sera activé.
    </div>
    <p style="text-align:center;margin-top:12px;">
      <a href="partenaire/connexion.php" class="btn btn-primary">Aller à la connexion</a>
    </p>

  <?php else: ?>

    <?php if (!empty($errors)): ?>
      <div class="notice notice-red" style="margin-top:20px;">
        <div>
          <?php foreach ($errors as $e): ?>
            <div> <?= htmlspecialchars($e) ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate style="margin-top:20px;">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

      <p class="form-section-title" style="margin-top:0;">Votre entreprise</p>

      <div class="field">
        <label class="field-label" for="raison">Raison sociale *</label>
        <input type="text" id="raison" name="raison" placeholder="Chocolaterie Müller GmbH"
               value="<?= htmlspecialchars($_POST['raison'] ?? '') ?>">
      </div>

      <div class="form-row">
        <div class="field">
          <label class="field-label" for="siret">Numéro SIRET / RC *</label>
          <input type="text" id="siret" name="siret" placeholder="12345678900012"
                 value="<?= htmlspecialchars($_POST['siret'] ?? '') ?>">
        </div>
        <div class="field">
          <label class="field-label" for="secteur">Secteur d'activité *</label>
          <select id="secteur" name="secteur">
            <?php foreach (['Chocolaterie','Industrie agroalimentaire','Négoce / import','Torréfacteur','Autre'] as $s): ?>
              <option value="<?= $s ?>" <?= ($_POST['secteur'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label class="field-label" for="pays">Pays *</label>
          <input type="text" id="pays" name="pays" placeholder="France"
                 value="<?= htmlspecialchars($_POST['pays'] ?? '') ?>">
        </div>
        <div class="field">
          <label class="field-label" for="adresse">Adresse *</label>
          <input type="text" id="adresse" name="adresse" placeholder="12 rue des Chocolatiers, 75000 Paris"
                 value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
        </div>
      </div>

      <p class="form-section-title">Contact</p>

      <div class="form-row">
        <div class="field">
          <label class="field-label" for="prenom">Prénom *</label>
          <input type="text" id="prenom" name="prenom" placeholder="Marie"
                 value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
        </div>
        <div class="field">
          <label class="field-label" for="nom">Nom *</label>
          <input type="text" id="nom" name="nom" placeholder="Dupont"
                 value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
        </div>
      </div>

      <div class="field">
        <label class="field-label" for="fonction">Fonction *</label>
        <input type="text" id="fonction" name="fonction" placeholder="Directeur des Achats"
               value="<?= htmlspecialchars($_POST['fonction'] ?? '') ?>">
      </div>

      <p class="form-section-title">Identifiants de connexion</p>

      <div class="field">
        <label class="field-label" for="email">Adresse e-mail *</label>
        <input type="email" id="email" name="email" placeholder="contact@societe.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="form-row">
        <div class="field">
          <label class="field-label" for="mdp">Mot de passe * <small>(min. 8 car.)</small></label>
          <input type="password" id="mdp" name="mdp" placeholder="••••••••">
        </div>
        <div class="field">
          <label class="field-label" for="mdp2">Confirmer le mot de passe *</label>
          <input type="password" id="mdp2" name="mdp2" placeholder="••••••••">
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
        Envoyer ma demande
      </button>
    </form>

    <p style="text-align:center;font-size:13px;color:var(--brun-moyen);margin-top:18px;">
      Déjà partenaire ? <a href="partenaire/connexion.php" style="color:var(--cacao-profond);font-weight:500;">Se connecter</a>
    </p>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
