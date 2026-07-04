<?php
require_once __DIR__ . '/../includes/config.php';

if (!empty($_SESSION['user'])) {
    header('Location: tableau-bord.php'); exit;
}

$step    = 'email';   // 'email' | 'code' | 'reset' | 'done'
$error   = '';
$success = '';

// ── Étape 1 : saisie de l'e-mail ────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_email'])) {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse e-mail invalide.';
        $step  = 'email';
    } else {
        $stmt = getDB()->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ? AND role = 'client' AND statut_compte = 'actif'");
        $stmt->execute([$email]);
        $found = $stmt->fetch();

        // On génère un code à 6 chiffres dans tous les cas (sécurité : pas d'info sur l'existence du compte)
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $_SESSION['reset'] = [
            'email'   => $email,
            'code'    => $code,
            'expires' => time() + 900, // 15 minutes
            'found'   => (bool)$found,
        ];

        // En production → mail($email, 'Réinitialisation ETS SIEGA', "Votre code : $code");
        // Pour le dev, on l'affiche dans la session (à retirer en prod)

        $step = 'code';
        $success = 'Si un compte existe pour cet e-mail, un code de vérification a été envoyé.';
    }
}

// ── Étape 2 : vérification du code ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_code'])) {
    verifyCsrf();
    $code  = trim($_POST['code'] ?? '');
    $reset = $_SESSION['reset'] ?? null;

    if (!$reset || time() > $reset['expires']) {
        $error = 'Le code a expiré. Recommencez.';
        $step  = 'email';
        unset($_SESSION['reset']);
    } elseif (!hash_equals($reset['code'], $code)) {
        $error = 'Code incorrect.';
        $step  = 'code';
    } else {
        $_SESSION['reset']['verified'] = true;
        $step = 'reset';
    }
}

// ── Étape 3 : nouveau mot de passe ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_reset'])) {
    verifyCsrf();
    $mdp  = $_POST['mdp']  ?? '';
    $mdp2 = $_POST['mdp2'] ?? '';
    $reset = $_SESSION['reset'] ?? null;

    if (!$reset || empty($reset['verified'])) {
        $error = 'Session expirée. Recommencez.';
        $step  = 'email';
    } elseif (strlen($mdp) < 8) {
        $error = 'Le mot de passe doit contenir au moins 8 caractères.';
        $step  = 'reset';
    } elseif ($mdp !== $mdp2) {
        $error = 'Les deux mots de passe ne correspondent pas.';
        $step  = 'reset';
    } elseif ($reset['found']) {
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        getDB()->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE email = ?")
               ->execute([$hash, $reset['email']]);
        unset($_SESSION['reset']);
        $step = 'done';
    } else {
        // Compte introuvable mais on simule le succès (sécurité)
        unset($_SESSION['reset']);
        $step = 'done';
    }
}

// Restaure l'étape depuis session
if ($step === 'email' && !empty($_SESSION['reset']) && empty($_SESSION['reset']['verified'])) $step = 'code';
if (!empty($_SESSION['reset']['verified'])) $step = 'reset';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mot de passe oublié — ETS SIEGA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --cacao:#2C1A0E;--brun:#6B4226;--or:#C8862C;--or-vif:#E09B3D;
  --creme:#F2E8D5;--creme-bord:#E0D5C0;--blanc:#FFFFFF;
  --texte-doux:#9C8E72;--rouge:#9B1C1C;--rouge-bg:#FDECEA;
  --vert:#3B6D11;--vert-bg:#EAF3DE;
  --radius:10px;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Inter',system-ui,sans-serif;
  min-height:100vh;display:grid;grid-template-columns:1fr 1fr;
  -webkit-font-smoothing:antialiased;
}
a{color:inherit;text-decoration:none;}

/* Panneau gauche identique à connexion */
.visual-panel{position:relative;overflow:hidden;background:var(--cacao);}
.visual-bg{
  position:absolute;inset:0;
  background-image:url('https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=900&q=80');
  background-size:cover;background-position:center;filter:brightness(.4);
}
.visual-content{position:relative;height:100%;display:flex;flex-direction:column;justify-content:space-between;padding:40px;}
.visual-logo{display:flex;align-items:center;gap:12px;}
.visual-logo img{height:48px;border-radius:50%;border:2px solid rgba(200,134,44,.5);padding:2px;background:rgba(255,255,255,.05);}
.visual-logo span{font-family:'Lora',serif;font-size:18px;color:var(--creme);font-weight:600;}
.visual-bottom .tag{display:inline-block;font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--or);border:1px solid rgba(200,134,44,.4);border-radius:999px;padding:5px 14px;margin-bottom:18px;}
.visual-bottom h2{font-family:'Lora',serif;font-size:30px;color:var(--creme);line-height:1.25;margin-bottom:12px;}
.visual-bottom p{font-size:13px;color:#C0A98C;line-height:1.7;max-width:320px;}

/* Panneau droit */
.form-panel{background:#FAFAF8;display:flex;align-items:center;justify-content:center;padding:40px 32px;}
.form-wrap{width:100%;max-width:400px;}
.form-back{display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--texte-doux);margin-bottom:32px;transition:color .2s;}
.form-back:hover{color:var(--brun);}
.form-back svg{transition:transform .2s;}
.form-back:hover svg{transform:translateX(-3px);}

/* Stepper */
.stepper{display:flex;align-items:center;gap:0;margin-bottom:36px;}
.step-item{display:flex;align-items:center;}
.step-circle{
  width:32px;height:32px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:600;flex-shrink:0;
  transition:background .3s,color .3s;
}
.step-circle.done{background:var(--or);color:var(--cacao);}
.step-circle.active{background:var(--cacao);color:var(--creme);}
.step-circle.pending{background:var(--creme-bord);color:var(--texte-doux);}
.step-label{font-size:11px;margin-left:6px;white-space:nowrap;font-weight:500;}
.step-label.done{color:var(--or);}
.step-label.active{color:var(--cacao);}
.step-label.pending{color:var(--texte-doux);}
.step-line{flex:1;height:1px;background:var(--creme-bord);margin:0 10px;min-width:20px;}
.step-line.done{background:var(--or);}

.form-title{font-family:'Lora',serif;font-size:24px;color:var(--cacao);margin-bottom:6px;}
.form-sub{font-size:14px;color:var(--texte-doux);line-height:1.5;margin-bottom:28px;}
.field{margin-bottom:20px;}
.field label{display:block;font-size:12px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--brun);margin-bottom:8px;}
.input-wrap{position:relative;}
.input-wrap input{
  width:100%;font-family:'Inter',sans-serif;font-size:14px;
  padding:13px 16px 13px 44px;
  border:1.5px solid var(--creme-bord);border-radius:var(--radius);
  background:var(--blanc);color:var(--cacao);
  transition:border-color .25s,box-shadow .25s;outline:none;
}
.input-wrap input:focus{border-color:var(--or);box-shadow:0 0 0 3px rgba(200,134,44,.12);}
.input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--texte-doux);pointer-events:none;}
.toggle-pwd{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--texte-doux);padding:4px;transition:color .2s;}
.toggle-pwd:hover{color:var(--brun);}

/* Code PIN */
.code-inputs{display:flex;gap:10px;justify-content:center;margin:8px 0 4px;}
.code-inputs input{
  width:52px;height:60px;text-align:center;font-size:24px;font-weight:600;
  border:1.5px solid var(--creme-bord);border-radius:var(--radius);
  padding:0;letter-spacing:0;
  transition:border-color .25s,box-shadow .25s;
}
.code-inputs input:focus{border-color:var(--or);box-shadow:0 0 0 3px rgba(200,134,44,.12);}
.code-hint{font-size:12px;color:var(--texte-doux);text-align:center;margin-top:8px;}

/* Alerte & succès */
.alert{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:var(--radius);font-size:13px;border-left:3px solid;margin-bottom:20px;}
.alert-error{background:var(--rouge-bg);color:var(--rouge);border-color:var(--rouge);}
.alert-success{background:var(--vert-bg);color:var(--vert);border-color:var(--vert);}

/* Bouton */
.btn-submit{
  width:100%;padding:14px;border:none;border-radius:var(--radius);
  background:var(--cacao);color:var(--creme);
  font-family:'Inter',sans-serif;font-size:15px;font-weight:600;cursor:pointer;
  transition:background .25s,transform .15s,box-shadow .25s;
  box-shadow:0 4px 14px rgba(44,26,14,.25);margin-top:4px;
}
.btn-submit:hover{background:#3d2410;box-shadow:0 6px 20px rgba(44,26,14,.35);transform:translateY(-1px);}
.btn-submit:active{transform:scale(.98);}

/* Succès final */
.success-card{text-align:center;padding:20px 0;}
.success-icon{
  width:72px;height:72px;border-radius:50%;
  background:var(--vert-bg);border:2px solid var(--vert);
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 20px;
  animation:successPop .5s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes successPop{from{transform:scale(0);opacity:0;}to{transform:scale(1);opacity:1;}}
.success-card h2{font-family:'Lora',serif;font-size:22px;margin-bottom:8px;}
.success-card p{font-size:14px;color:var(--texte-doux);margin-bottom:24px;line-height:1.6;}

.form-footer{text-align:center;font-size:13px;color:var(--texte-doux);margin-top:20px;}
.form-footer a{color:var(--brun);font-weight:500;transition:color .2s;}
.form-footer a:hover{color:var(--cacao);}

/* Dev hint */
.dev-hint{background:var(--creme);border-radius:var(--radius);padding:10px 14px;font-size:12px;color:var(--brun);margin-bottom:16px;border-left:3px solid var(--or);}

@media(max-width:768px){
  body{grid-template-columns:1fr;}
  .visual-panel{display:none;}
  .form-panel{padding:32px 24px;}
}
</style>
</head>
<body>

<!-- PANNEAU GAUCHE -->
<div class="visual-panel">
  <div class="visual-bg"></div>
  <div class="visual-content">
    <div class="visual-logo">
      <img src="../images/logo-siega.png" alt="ETS SIEGA">
      <span>ETS SIEGA</span>
    </div>
    <div class="visual-bottom">
      <span class="tag">Sécurité du compte</span>
      <h2>Réinitialisation<br>de votre mot de passe</h2>
      <p>Suivez les étapes pour récupérer l'accès à votre espace partenaire en toute sécurité.</p>
    </div>
  </div>
</div>

<!-- PANNEAU DROIT -->
<div class="form-panel">
  <div class="form-wrap">

    <a href="connexion.php" class="form-back">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      Retour à la connexion
    </a>

    <!-- Stepper -->
    <div class="stepper">
      <?php
      $steps = ['E-mail','Code','Nouveau mot de passe'];
      $currentStep = ($step === 'email' ? 0 : ($step === 'code' ? 1 : ($step === 'reset' ? 2 : 3)));
      foreach ($steps as $i => $label):
        $state = $i < $currentStep ? 'done' : ($i === $currentStep ? 'active' : 'pending');
      ?>
        <div class="step-item">
          <div class="step-circle <?= $state ?>">
            <?php if ($state === 'done'): ?>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <?php else: ?><?= $i + 1 ?><?php endif; ?>
          </div>
          <span class="step-label <?= $state ?>"><?= $label ?></span>
        </div>
        <?php if ($i < count($steps) - 1): ?>
          <div class="step-line <?= $i < $currentStep ? 'done' : '' ?>"></div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if ($success && $step === 'code'): ?>
      <div class="alert alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <!-- ── ÉTAPE 1 : EMAIL ── -->
    <?php if ($step === 'email'): ?>
      <h1 class="form-title">Mot de passe oublié ?</h1>
      <p class="form-sub">Saisissez votre adresse e-mail. Vous recevrez un code de vérification à 6 chiffres.</p>
      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="field">
          <label for="email">Adresse e-mail</label>
          <div class="input-wrap">
            <input type="email" id="email" name="email" placeholder="contact@societe.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </span>
          </div>
        </div>
        <button type="submit" name="action_email" class="btn-submit">Envoyer le code</button>
      </form>

    <!-- ── ÉTAPE 2 : CODE ── -->
    <?php elseif ($step === 'code'): ?>
      <h1 class="form-title">Vérification</h1>
      <p class="form-sub">Entrez le code à 6 chiffres envoyé à <strong><?= htmlspecialchars($_SESSION['reset']['email'] ?? '') ?></strong>.</p>

      <?php if (!empty($_SESSION['reset']['code'])): ?>
        <div class="dev-hint">
          Mode développement — Code : <strong><?= $_SESSION['reset']['code'] ?></strong>
          <br>Supprimez cette ligne en production.
        </div>
      <?php endif; ?>

      <form method="POST" novalidate id="codeForm">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="code" id="codeHidden">
        <div class="code-inputs">
          <?php for ($i = 0; $i < 6; $i++): ?>
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                   class="code-digit" data-index="<?= $i ?>"
                   autocomplete="<?= $i === 0 ? 'one-time-code' : 'off' ?>">
          <?php endfor; ?>
        </div>
        <p class="code-hint">Le code est valable 15 minutes.</p>
        <button type="submit" name="action_code" class="btn-submit" style="margin-top:20px;">Vérifier le code</button>
      </form>
      <div class="form-footer" style="margin-top:16px;">
        <form method="POST" style="display:inline;">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['reset']['email'] ?? '') ?>">
          <button type="submit" name="action_email" style="background:none;border:none;cursor:pointer;font-size:13px;color:var(--or);font-weight:500;font-family:inherit;">
            Renvoyer le code
          </button>
        </form>
      </div>

    <!-- ── ÉTAPE 3 : NOUVEAU MOT DE PASSE ── -->
    <?php elseif ($step === 'reset'): ?>
      <h1 class="form-title">Nouveau mot de passe</h1>
      <p class="form-sub">Choisissez un mot de passe sécurisé d'au moins 8 caractères.</p>
      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="field">
          <label for="mdp">Nouveau mot de passe</label>
          <div class="input-wrap">
            <input type="password" id="mdp" name="mdp" placeholder="Au moins 8 caractères" required>
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
            </span>
            <button type="button" class="toggle-pwd" onclick="togglePwd('mdp','eye1')">
              <svg id="eye1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <!-- Barre de force -->
          <div id="strengthBar" style="height:3px;border-radius:2px;background:var(--creme-bord);margin-top:8px;overflow:hidden;">
            <div id="strengthFill" style="height:100%;width:0;transition:width .3s,background .3s;border-radius:2px;"></div>
          </div>
          <div id="strengthLabel" style="font-size:11px;color:var(--texte-doux);margin-top:4px;"></div>
        </div>
        <div class="field">
          <label for="mdp2">Confirmer le mot de passe</label>
          <div class="input-wrap">
            <input type="password" id="mdp2" name="mdp2" placeholder="Répétez le mot de passe" required>
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
            </span>
            <button type="button" class="toggle-pwd" onclick="togglePwd('mdp2','eye2')">
              <svg id="eye2" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>
        <button type="submit" name="action_reset" class="btn-submit">Enregistrer le nouveau mot de passe</button>
      </form>

    <!-- ── ÉTAPE 4 : SUCCÈS ── -->
    <?php elseif ($step === 'done'): ?>
      <div class="success-card">
        <div class="success-icon">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#3B6D11" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h2>Mot de passe modifié</h2>
        <p>Votre mot de passe a été mis à jour avec succès. Vous pouvez maintenant vous connecter avec vos nouveaux identifiants.</p>
        <a href="connexion.php" class="btn-submit" style="display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;">
          Se connecter maintenant
        </a>
      </div>
    <?php endif; ?>

  </div>
</div>

<script>
// ── Gestion des champs code PIN ──────────────────────────────
const digits = document.querySelectorAll('.code-digit');
const hidden = document.getElementById('codeHidden');

if (digits.length) {
  digits.forEach((input, i) => {
    input.addEventListener('input', e => {
      const val = e.target.value.replace(/\D/g,'');
      e.target.value = val.slice(-1);
      if (val && i < digits.length - 1) digits[i+1].focus();
      updateHidden();
    });
    input.addEventListener('keydown', e => {
      if (e.key === 'Backspace' && !input.value && i > 0) {
        digits[i-1].focus(); digits[i-1].value = '';
        updateHidden();
      }
      if (e.key === 'ArrowLeft' && i > 0) digits[i-1].focus();
      if (e.key === 'ArrowRight' && i < digits.length-1) digits[i+1].focus();
    });
    input.addEventListener('paste', e => {
      e.preventDefault();
      const paste = (e.clipboardData.getData('text').replace(/\D/g,'')).slice(0,6);
      [...paste].forEach((ch, j) => { if (digits[j]) digits[j].value = ch; });
      if (digits[paste.length]) digits[paste.length].focus();
      else digits[digits.length-1].focus();
      updateHidden();
    });
  });

  function updateHidden() {
    if (hidden) hidden.value = [...digits].map(d => d.value).join('');
  }
  digits[0]?.focus();
}

// ── Toggle mot de passe ─────────────────────────────────────
function togglePwd(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon  = document.getElementById(iconId);
  if (!input) return;
  if (input.type === 'password') {
    input.type = 'text';
    icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
  } else {
    input.type = 'password';
    icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
  }
}

// ── Indicateur de force du mot de passe ─────────────────────
const mdpInput = document.getElementById('mdp');
if (mdpInput && document.getElementById('strengthFill')) {
  mdpInput.addEventListener('input', () => {
    const v = mdpInput.value;
    let score = 0;
    if (v.length >= 8)  score++;
    if (v.length >= 12) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    const fill   = document.getElementById('strengthFill');
    const label  = document.getElementById('strengthLabel');
    const levels = [
      {w:'20%', c:'#C0392B', l:'Très faible'},
      {w:'40%', c:'#E67E22', l:'Faible'},
      {w:'60%', c:'#F1C40F', l:'Moyen'},
      {w:'80%', c:'#27AE60', l:'Fort'},
      {w:'100%',c:'#1A7A40', l:'Très fort'},
    ];
    const lvl = levels[Math.min(score, 4)];
    fill.style.width      = v ? lvl.w : '0';
    fill.style.background = lvl.c;
    label.textContent     = v ? lvl.l : '';
    label.style.color     = lvl.c;
  });
}
</script>
</body>
</html>
