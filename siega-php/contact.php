<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Contact';
$activeNav = 'contact';
$depth = 0;

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $nom     = trim($_POST['nom']     ?? '');
    $email   = trim($_POST['email']   ?? '');
    $sujet   = trim($_POST['sujet']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$nom)     $errors[] = 'Votre nom est requis.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail invalide.';
    if (!$sujet)   $errors[] = 'Le sujet est requis.';
    if (!$message) $errors[] = 'Le message ne peut pas être vide.';

    if (empty($errors)) {
        // Sauvegarde en BDD
        try {
            getDB()->prepare(
                'INSERT INTO contacts (nom, email, sujet, message) VALUES (?,?,?,?)'
            )->execute([$nom, $email, $sujet, $message]);
        } catch (PDOException $e) {}

        // Notification à l'admin
        sendNotification(
            'admin@ets-siega.cm',
            'Nouveau message de ' . $nom,
            '<strong>De :</strong> ' . htmlspecialchars($nom) . ' (' . htmlspecialchars($email) . ')<br>
             <strong>Sujet :</strong> ' . htmlspecialchars($sujet) . '<br><br>
             <strong>Message :</strong><br>' . nl2br(htmlspecialchars($message))
        );

        $success = true;
    }
}

include __DIR__ . '/includes/header.php';
?>

<style>
.contact-hero{background:var(--creme);border-bottom:1px solid var(--creme-bord);padding:40px 24px;text-align:center;}
.contact-hero h1{font-size:28px;margin-bottom:8px;}
.contact-hero p{font-size:14px;color:var(--brun-moyen);}
.contact-grid{display:grid;grid-template-columns:1fr 300px;gap:32px;margin-top:28px;}
.info-item{display:flex;gap:12px;margin-bottom:18px;font-size:14px;align-items:flex-start;}
.info-icon{width:36px;height:36px;border-radius:8px;background:var(--creme);border:1px solid var(--creme-bord);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.info-icon svg{width:16px;height:16px;color:var(--brun-moyen);}
.info-text strong{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.4px;color:var(--texte-doux);margin-bottom:2px;}
@media(max-width:760px){.contact-grid{grid-template-columns:1fr;}}
</style>

<div class="contact-hero">
  <h1>Nous contacter</h1>
  <p>Une question commerciale ? Notre équipe vous répond sous 48 h.</p>
</div>

<main class="container" style="flex:1 0 auto;">
  <div class="contact-grid">

    <!-- Formulaire -->
    <div>
      <?php if ($success): ?>
        <div class="notice notice-green" style="margin-top:8px;">
          Votre message a bien été envoyé. Nous vous répondons sous 48 h.
        </div>
        <p style="margin-top:16px;">
          <a href="index.php" class="btn btn-outline">Retour à l'accueil</a>
        </p>
      <?php else: ?>

        <?php if (!empty($errors)): ?>
          <div class="notice notice-red" style="margin-top:8px;">
            <div><?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div>
          </div>
        <?php endif; ?>

        <form method="POST" class="card card-pad" novalidate style="margin-top:8px;">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <div class="form-row">
            <div class="field">
              <label class="field-label" for="nom">Nom complet *</label>
              <input type="text" id="nom" name="nom" placeholder="Votre nom"
                     value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="field">
              <label class="field-label" for="email">E-mail *</label>
              <input type="email" id="email" name="email" placeholder="contact@societe.com"
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
          </div>
          <div class="field">
            <label class="field-label" for="sujet">Sujet *</label>
            <input type="text" id="sujet" name="sujet" placeholder="Demande de renseignements…"
                   value="<?= htmlspecialchars($_POST['sujet'] ?? '') ?>">
          </div>
          <div class="field">
            <label class="field-label" for="message">Message *</label>
            <textarea id="message" name="message" style="min-height:140px;"
                      placeholder="Décrivez votre besoin…"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Envoyer le message</button>
        </form>
      <?php endif; ?>
    </div>

    <!-- Infos de contact -->
    <div style="margin-top:8px;">
      <h2 style="font-size:16px;margin-bottom:18px;">Nos coordonnées</h2>

      <div class="info-item">
        <div class="info-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div class="info-text">
          <strong>Adresse</strong>
          Quartier des Affaires, Douala, Cameroun
        </div>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div class="info-text">
          <strong>E-mail</strong>
          <a href="mailto:contact@ets-siega.cm" style="color:var(--brun-moyen);">contact@ets-siega.cm</a>
        </div>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="info-text">
          <strong>Horaires</strong>
          Lun – Ven, 8h – 17h (WAT)
        </div>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <div class="info-text">
          <strong>Ports d'expédition</strong>
          Douala &amp; Kribi
        </div>
      </div>

      <div style="margin-top:24px;padding:16px;background:var(--creme);border-radius:var(--radius-card);border:1px solid var(--creme-bord);">
        <p style="font-size:13px;color:var(--brun-moyen);margin-bottom:12px;">
          Vous êtes déjà partenaire ?
        </p>
        <a href="partenaire/connexion.php" class="btn btn-primary btn-block btn-sm">
          Accéder à mon espace
        </a>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
