<?php
require_once __DIR__ . '/../includes/config.php';

if (!empty($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user']['role'] === 'admin' ? '../admin/tableau-bord.php' : 'tableau-bord.php'));
    exit;
}

$error = '';
$show_code = false; // Affiche le champ code si admin détecté

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mdp'] ?? '';
    $code  = trim($_POST['code_admin'] ?? '');

    if ($email && $mdp) {
        $stmt = getDB()->prepare('SELECT * FROM utilisateurs WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {

            // ── Admin : vérification du code secret ──
            if ($user['role'] === 'admin') {
                if (empty($code)) {
                    // Identifiants OK → afficher le champ code SANS comptabiliser de tentative
                    $show_code = true;
                } elseif (!hash_equals(ADMIN_CODE, $code)) {
                    // Mauvais code → erreur mais pas de brute-force
                    $error = "Code d'accès administrateur incorrect.";
                    $show_code = true;
                } else {
                    // Tout bon : connexion admin
                    clearAttempts($email);
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'             => $user['id_utilisateur'],
                        'prenom'         => $user['prenom'],
                        'nom'            => $user['nom'],
                        'email'          => $user['email'],
                        'raison_sociale' => $user['raison_sociale'],
                        'role'           => $user['role'],
                    ];
                    header('Location: ../admin/tableau-bord.php'); exit;
                }

            // ── Client normal ──
            } else {
                // Anti brute-force seulement sur les clients
                if (checkBruteForce($email)) {
                    $error = 'Trop de tentatives. Réessayez dans '.LOCKOUT_MINUTES.' minutes.';
                } elseif ($user['statut_compte'] === 'en_attente') {
                    $error = 'Votre compte est en cours de validation. Notre équipe vous contactera sous 48 h.';
                } elseif ($user['statut_compte'] === 'suspendu') {
                    $error = 'Votre compte a été suspendu. Contactez-nous à contact@ets-siega.cm.';
                } else {
                    clearAttempts($email);
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'             => $user['id_utilisateur'],
                        'prenom'         => $user['prenom'],
                        'nom'            => $user['nom'],
                        'email'          => $user['email'],
                        'raison_sociale' => $user['raison_sociale'],
                        'role'           => $user['role'],
                    ];
                    header('Location: tableau-bord.php'); exit;
                }
            }

        } else {
            // Mauvais identifiants → comptabiliser uniquement pour les non-admin
            recordAttempt($email);
            $error = 'Identifiant ou mot de passe incorrect.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — ETS SIEGA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --cacao:#2C1A0E; --brun:#6B4226; --or:#C8862C; --or-vif:#E09B3D;
  --creme:#F2E8D5; --creme-bord:#E0D5C0; --blanc:#FFFFFF;
  --texte-doux:#9C8E72; --rouge:#9B1C1C; --rouge-bg:#FDECEA;
  --radius:10px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{height:100%;}
body{
  font-family:'Inter',system-ui,sans-serif;
  min-height:100vh;display:grid;grid-template-columns:1fr 1fr;
  -webkit-font-smoothing:antialiased;
}
a{color:inherit;text-decoration:none;}

/* ── PANNEAU GAUCHE (visuel) ─────────────────────────────── */
.visual-panel{
  position:relative;overflow:hidden;
  background:var(--cacao);
}
.visual-bg{
  position:absolute;inset:0;
  background-image:url('https://images.unsplash.com/photo-1610611424854-5e07032143d8?auto=format&fit=crop&w=900&q=80');
  background-size:cover;background-position:center;
  filter:brightness(.45);
  transform:scale(1.04);
  animation:panelZoom 12s ease-out forwards;
}
@keyframes panelZoom{to{transform:scale(1);}}
.visual-content{
  position:relative;height:100%;display:flex;flex-direction:column;
  justify-content:space-between;padding:40px;
}
.visual-logo{display:flex;align-items:center;gap:12px;}
.visual-logo img{height:48px;border-radius:50%;border:2px solid rgba(200,134,44,.5);padding:2px;background:rgba(255,255,255,.05);}
.visual-logo span{font-family:'Lora',serif;font-size:18px;color:var(--creme);font-weight:600;letter-spacing:.3px;}
.visual-bottom{}
.visual-tag{
  display:inline-block;font-size:10px;letter-spacing:2.5px;text-transform:uppercase;
  color:var(--or);border:1px solid rgba(200,134,44,.4);border-radius:999px;
  padding:5px 14px;margin-bottom:18px;
}
.visual-title{
  font-family:'Lora',serif;font-size:clamp(26px,3vw,36px);
  color:var(--creme);line-height:1.2;margin-bottom:16px;
}
.visual-title em{font-style:italic;color:var(--or);}
.visual-desc{font-size:13px;color:#C0A98C;line-height:1.7;max-width:340px;margin-bottom:28px;}
.features-list{display:flex;flex-direction:column;gap:10px;}
.feature-item{
  display:flex;align-items:center;gap:10px;font-size:13px;color:#B8A08A;
}
.feature-dot{
  width:6px;height:6px;border-radius:50%;background:var(--or);flex-shrink:0;
}

/* ── PANNEAU DROIT (formulaire) ──────────────────────────── */
.form-panel{
  background:#FAFAF8;display:flex;align-items:center;justify-content:center;
  padding:40px 32px;
}
.form-wrap{width:100%;max-width:380px;}

.form-header{margin-bottom:36px;}
.form-back{
  display:inline-flex;align-items:center;gap:6px;
  font-size:12px;color:var(--texte-doux);margin-bottom:28px;
  transition:color .2s;
}
.form-back:hover{color:var(--brun);}
.form-back svg{transition:transform .2s;}
.form-back:hover svg{transform:translateX(-3px);}
.form-title{font-family:'Lora',serif;font-size:26px;color:var(--cacao);margin-bottom:6px;}
.form-sub{font-size:14px;color:var(--texte-doux);line-height:1.5;}

/* Champs */
.field{margin-bottom:20px;}
.field label{
  display:block;font-size:12px;font-weight:600;letter-spacing:.5px;
  text-transform:uppercase;color:var(--brun);margin-bottom:8px;
}
.input-wrap{position:relative;}
.input-wrap input{
  width:100%;font-family:'Inter',sans-serif;font-size:14px;
  padding:13px 16px 13px 44px;
  border:1.5px solid var(--creme-bord);border-radius:var(--radius);
  background:var(--blanc);color:var(--cacao);
  transition:border-color .25s,box-shadow .25s;
  outline:none;
}
.input-wrap input:focus{
  border-color:var(--or);
  box-shadow:0 0 0 3px rgba(200,134,44,.12);
}
.input-icon{
  position:absolute;left:14px;top:50%;transform:translateY(-50%);
  color:var(--texte-doux);pointer-events:none;transition:color .25s;
}
.input-wrap input:focus ~ .input-icon,
.input-wrap:has(input:focus) .input-icon{color:var(--or);}
/* Bouton voir mdp */
.toggle-pwd{
  position:absolute;right:14px;top:50%;transform:translateY(-50%);
  background:none;border:none;cursor:pointer;color:var(--texte-doux);
  padding:4px;transition:color .2s;
}
.toggle-pwd:hover{color:var(--brun);}

/* Ligne mdp oublié */
.field-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;}
.field-row label{margin-bottom:0;}
.forgot-link{font-size:12px;color:var(--or);font-weight:500;transition:color .2s;}
.forgot-link:hover{color:var(--or-vif);}

/* Erreur */
.alert{
  display:flex;align-items:flex-start;gap:10px;
  padding:12px 14px;border-radius:var(--radius);
  background:var(--rouge-bg);color:var(--rouge);
  font-size:13px;border-left:3px solid var(--rouge);
  margin-bottom:20px;animation:shakeX .4s ease;
}
@keyframes shakeX{
  0%,100%{transform:translateX(0);}
  20%,60%{transform:translateX(-5px);}
  40%,80%{transform:translateX(5px);}
}

/* Bouton submit */
.btn-submit{
  width:100%;padding:14px;border:none;border-radius:var(--radius);
  background:var(--cacao);color:var(--creme);
  font-family:'Inter',sans-serif;font-size:15px;font-weight:600;
  cursor:pointer;letter-spacing:.3px;
  position:relative;overflow:hidden;
  transition:background .25s,transform .15s,box-shadow .25s;
  box-shadow:0 4px 14px rgba(44,26,14,.25);
}
.btn-submit::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(rgba(255,255,255,.07),rgba(255,255,255,0));
  transition:opacity .2s;
}
.btn-submit:hover{background:#3d2410;box-shadow:0 6px 20px rgba(44,26,14,.35);transform:translateY(-1px);}
.btn-submit:active{transform:scale(.98);}
.btn-submit.loading{opacity:.7;cursor:wait;}

/* Séparateur */
.divider{display:flex;align-items:center;gap:12px;margin:22px 0;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--creme-bord);}
.divider span{font-size:12px;color:var(--texte-doux);}

/* Footer du formulaire */
.form-footer{text-align:center;font-size:13px;color:var(--texte-doux);margin-top:20px;}
.form-footer a{color:var(--brun);font-weight:500;transition:color .2s;}
.form-footer a:hover{color:var(--cacao);}


/* Champ code admin */
.code-admin-wrap{
  overflow:hidden;
  max-height:0;opacity:0;
  transition:max-height .4s ease, opacity .4s ease, margin .4s ease;
  margin-bottom:0;
}
.code-admin-wrap.visible{
  max-height:120px;opacity:1;
  margin-bottom:20px;
}
.code-admin-badge{
  display:inline-flex;align-items:center;gap:6px;
  font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;
  color:var(--or);background:rgba(200,134,44,.1);
  border:1px solid rgba(200,134,44,.25);border-radius:999px;
  padding:4px 10px;margin-bottom:10px;
}

/* Animations d'entrée */
.form-wrap > *{
  opacity:0;transform:translateY(16px);
  animation:slideUp .5s ease forwards;
}
.form-header{animation-delay:.1s;}
.field:nth-child(1){animation-delay:.2s;}
.field:nth-child(2){animation-delay:.25s;}
.field:nth-child(3){animation-delay:.3s;}
.btn-submit{animation-delay:.35s;}
.divider,.form-footer,.admin-link{animation-delay:.4s;}
@keyframes slideUp{to{opacity:1;transform:translateY(0);}}

/* Responsive */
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
      <span class="visual-tag">Espace partenaire</span>
      <h1 class="visual-title">Votre espace<br><em>dédié à l'export</em></h1>
      <p class="visual-desc">Gérez vos commandes, suivez vos cargaisons en temps réel et accédez à tous vos documents logistiques.</p>
      <div class="features-list">
        <div class="feature-item"><span class="feature-dot"></span>Suivi logistique étape par étape</div>
        <div class="feature-item"><span class="feature-dot"></span>Téléchargement de vos documents</div>
        <div class="feature-item"><span class="feature-dot"></span>Passage de commandes en ligne</div>
      </div>
    </div>
  </div>
</div>

<!-- PANNEAU DROIT -->
<div class="form-panel">
  <div class="form-wrap">

    <div class="form-header">
      <a href="../index.php" class="form-back">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Retour au site
      </a>
      <h1 class="form-title">Connexion</h1>
      <p class="form-sub">Accédez à votre espace partenaire ETS SIEGA.</p>
    </div>

    <?php if ($error): ?>
      <div class="alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate id="loginForm">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

      <div class="field">
        <label for="email">Adresse e-mail</label>
        <div class="input-wrap">
          <input type="email" id="email" name="email" placeholder="contact@societe.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email" required>
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          </span>
        </div>
      </div>

      <div class="field">
        <div class="field-row">
          <label for="mdp">Mot de passe</label>
          <a href="mot-de-passe-oublie.php" class="forgot-link">Mot de passe oublié ?</a>
        </div>
        <div class="input-wrap">
          <input type="password" id="mdp" name="mdp" placeholder="••••••••" autocomplete="current-password" required>
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
          </span>
          <button type="button" class="toggle-pwd" onclick="togglePwd()" id="toggleBtn" title="Afficher/masquer">
            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <!-- Champ code d'accès admin (apparaît uniquement si admin détecté) -->
      <div class="code-admin-wrap <?= $show_code ? 'visible' : '' ?>" id="codeWrap">
        <div class="code-admin-badge">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
          Accès administrateur
        </div>
        <div class="input-wrap">
          <input type="text" id="code_admin" name="code_admin"
                 placeholder="Code d'accès"
                 autocomplete="off"
                 value="<?= htmlspecialchars($_POST['code_admin'] ?? '') ?>"
                 <?= $show_code ? '' : 'disabled' ?>>
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </span>
        </div>
      </div>

      <button type="submit" class="btn-submit" id="submitBtn">
        Se connecter
      </button>
    </form>

    <div class="divider"><span>ou</span></div>

    <div class="form-footer">
      Pas encore partenaire ?
      <a href="../inscription.php">Ouvrir un compte</a>
    </div>


  </div>
</div>

<script>
function togglePwd() {
  const input = document.getElementById('mdp');
  const icon  = document.getElementById('eyeIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
  } else {
    input.type = 'password';
    icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
  }
}

document.getElementById('loginForm').addEventListener('submit', function() {
  const btn  = document.getElementById('submitBtn');
  btn.textContent = 'Connexion en cours…';
  btn.classList.add('loading');
  btn.disabled = true;
});

// Si $show_code est vrai côté PHP, activer le champ
const codeWrap  = document.getElementById('codeWrap');
const codeInput = document.getElementById('code_admin');
if (codeWrap && codeWrap.classList.contains('visible') && codeInput) {
  codeInput.disabled = false;
  codeInput.focus();
}
</script>

<script>
// Raccourci secret : Ctrl + Shift + A  (invisible, non documenté)
let _seq = [];
document.addEventListener('keydown', e => {
  if (e.ctrlKey && e.shiftKey && e.key === 'A') {
    window.location.href = '../admin/tableau-bord.php';
  }
});
</script>
</body>
</html>
