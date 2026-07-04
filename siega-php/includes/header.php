<?php
$depth    = $depth ?? 0;
$base     = str_repeat('../', $depth);
$isLogged = !empty($_SESSION['user']);
$isAdmin  = $isLogged && $_SESSION['user']['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'ETS SIEGA') ?> — ETS SIEGA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
/* ============================================================
   ETS SIEGA — Design System v2 (Pro + Animations)
   ============================================================ */
:root{
  --cacao-profond:#2C1A0E; --brun-moyen:#6B4226; --brun-clair:#8A5A33;
  --or-cabosse:#C8862C;    --or-clair:#F2D9A8;   --or-vif:#E09B3D;
  --vert-feuille:#5A6B3B;
  --creme:#F2E8D5;         --creme-bord:#E0D5C0; --blanc-casse:#FBF7F0;
  --blanc:#FFFFFF;         --texte-doux:#9C8E72;
  --bleu-bg:#E6F1FB;  --bleu-txt:#0C447C;
  --vert-bg:#EAF3DE;  --vert-txt:#3B6D11;
  --ambre-bg:#FAEEDA; --ambre-txt:#854F0B;
  --gris-bg:#F1EFE8;  --gris-txt:#5F5E5A;
  --rouge-bg:#FDECEA; --rouge-txt:#9B1C1C;
  --radius:8px; --radius-card:14px;
  --shadow-sm:0 1px 3px rgba(44,26,14,.08);
  --shadow-md:0 4px 16px rgba(44,26,14,.12);
  --shadow-lg:0 12px 40px rgba(44,26,14,.18);
  --transition:all .3s cubic-bezier(.4,0,.2,1);
}

*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
* { box-sizing: border-box; }
html { height: 100%; }
body {
  font-family:'Inter',system-ui,sans-serif;
  background:var(--blanc-casse);
  color:var(--cacao-profond);
  line-height:1.6;
  -webkit-font-smoothing:antialiased;
  overflow-x:hidden;
  min-height:100%;
  display:flex;
  flex-direction:column;
}
main { flex: 1 0 auto; }
.site-footer { flex-shrink: 0; }
h1,h2,h3,h4{font-family:'Lora',Georgia,serif;font-weight:600;line-height:1.25;}
a{color:inherit;text-decoration:none;}
img{max-width:100%;}

/* ── NAVBAR ────────────────────────────────────────────── */
.site-header{
  position:fixed;top:0;left:0;right:0;z-index:900;
  padding:0 32px;
  display:flex;align-items:center;justify-content:space-between;
  height:68px;
  background:rgba(44,26,14,0.0);
  backdrop-filter:blur(0px);
  transition:background .4s ease, backdrop-filter .4s ease, box-shadow .4s ease, height .3s ease;
}
.site-header.scrolled{
  background:rgba(44,26,14,.96);
  backdrop-filter:blur(16px);
  box-shadow:0 2px 20px rgba(0,0,0,.3);
  height:60px;
}
/* Pages intérieures → header toujours sombre */
.site-header.solid{
  background:rgba(44,26,14,.98);
  backdrop-filter:blur(16px);
  height:60px;
}

.logo{
  display:inline-flex;align-items:center;gap:10px;
  font-family:'Lora',serif;font-size:18px;color:var(--creme);font-weight:600;
  transition:opacity .2s;
}
.logo:hover{opacity:.85;}
.logo img{height:44px;width:44px;border-radius:50%;object-fit:cover;background:var(--blanc-casse);padding:2px;border:2px solid rgba(200,134,44,.4);transition:border-color .3s;}
.logo:hover img{border-color:var(--or-cabosse);}
.logo-name{letter-spacing:.5px;}

/* Nav liens */
.nav{display:flex;align-items:center;gap:6px;font-size:13px;}
.nav-link{
  color:#D4C4A8;padding:6px 12px;border-radius:6px;font-weight:400;
  position:relative;transition:color .25s;letter-spacing:.2px;
}
.nav-link::after{
  content:'';position:absolute;bottom:2px;left:12px;right:12px;height:1.5px;
  background:var(--or-cabosse);border-radius:2px;
  transform:scaleX(0);transform-origin:center;transition:transform .3s ease;
}
.nav-link:hover{color:var(--creme);}
.nav-link:hover::after,.nav-link.active::after{transform:scaleX(1);}
.nav-link.active{color:var(--or-cabosse);font-weight:500;}

.btn-login{
  margin-left:8px;
  border:1.5px solid rgba(200,134,44,.6);
  color:var(--or-cabosse);
  border-radius:var(--radius);padding:7px 16px;
  font-size:13px;font-weight:500;
  transition:var(--transition);
  white-space:nowrap;
}
.btn-login:hover{background:var(--or-cabosse);color:var(--cacao-profond);border-color:var(--or-cabosse);}

.user-pill{
  display:flex;align-items:center;gap:8px;
  font-size:13px;color:var(--or-cabosse);
}
.user-pill a{color:#D4C4A8;transition:color .2s;}
.user-pill a:hover{color:var(--creme);}

/* Burger mobile */
.burger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px;background:none;border:none;}
.burger span{display:block;width:22px;height:2px;background:var(--creme);border-radius:2px;transition:var(--transition);}
.burger.open span:nth-child(1){transform:translateY(7px) rotate(45deg);}
.burger.open span:nth-child(2){opacity:0;transform:scaleX(0);}
.burger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg);}

/* Menu mobile */
.mobile-menu{
  display:none;position:fixed;top:60px;left:0;right:0;
  background:rgba(44,26,14,.98);backdrop-filter:blur(20px);
  padding:16px 24px 24px;z-index:899;
  transform:translateY(-10px);opacity:0;
  transition:transform .3s ease,opacity .3s ease;
  border-bottom:1px solid rgba(200,134,44,.2);
}
.mobile-menu.open{transform:translateY(0);opacity:1;}
.mobile-menu a{display:block;padding:12px 0;color:#D4C4A8;font-size:15px;border-bottom:1px solid rgba(255,255,255,.06);}
.mobile-menu a:last-child{border-bottom:none;}
.mobile-menu a:hover{color:var(--or-cabosse);}

/* ── SPACER (compense le header fixed) ─────────────────── */
.header-spacer{height:68px;}
.header-spacer.solid{height:60px;}

/* ── BOUTONS ────────────────────────────────────────────── */
.btn{
  font-family:'Inter',sans-serif;font-size:14px;font-weight:500;
  border-radius:var(--radius);padding:11px 22px;cursor:pointer;border:none;
  display:inline-flex;align-items:center;gap:7px;
  transition:var(--transition);position:relative;overflow:hidden;
}
.btn::after{
  content:'';position:absolute;inset:0;
  background:rgba(255,255,255,0);transition:background .2s;
}
.btn:hover::after{background:rgba(255,255,255,.07);}
.btn:active{transform:scale(.97);}
.btn-primary{background:var(--brun-moyen);color:var(--blanc-casse);box-shadow:var(--shadow-sm);}
.btn-primary:hover{background:#7a4d2e;box-shadow:var(--shadow-md);}
.btn-accent{background:var(--or-cabosse);color:var(--cacao-profond);box-shadow:var(--shadow-sm);}
.btn-accent:hover{background:var(--or-vif);box-shadow:var(--shadow-md);}
.btn-outline{background:transparent;color:var(--brun-moyen);border:1.5px solid var(--brun-moyen);}
.btn-outline:hover{background:var(--brun-moyen);color:var(--blanc-casse);}
.btn-danger{background:#C0392B;color:#fff;}
.btn-danger:hover{background:#a93226;}
.btn-block{width:100%;justify-content:center;}
.btn-sm{padding:7px 13px;font-size:12px;}
.btn:disabled{opacity:.4;cursor:not-allowed;}

/* ── CARDS ──────────────────────────────────────────────── */
.card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);overflow:hidden;box-shadow:var(--shadow-sm);}
.card-pad{padding:22px;}

/* ── FORMULAIRES ────────────────────────────────────────── */
label.field-label{display:block;font-size:13px;font-weight:500;color:var(--cacao-profond);margin-bottom:6px;}
input,select,textarea{
  width:100%;font-family:'Inter',sans-serif;font-size:14px;
  padding:10px 14px;border:1.5px solid var(--creme-bord);
  border-radius:var(--radius);background:var(--blanc);color:var(--cacao-profond);
  transition:border-color .2s,box-shadow .2s;
}
input:focus,select:focus,textarea:focus{
  outline:none;border-color:var(--or-cabosse);
  box-shadow:0 0 0 3px rgba(200,134,44,.15);
}
textarea{min-height:90px;resize:vertical;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.form-section-title{font-family:'Inter',sans-serif;font-size:11px;letter-spacing:.8px;color:var(--texte-doux);text-transform:uppercase;margin:20px 0 12px;font-weight:600;}
.field{margin-bottom:16px;}

/* ── BADGES ─────────────────────────────────────────────── */
.badge{font-size:11px;padding:4px 10px;border-radius:999px;white-space:nowrap;display:inline-block;font-weight:500;}
.badge-blue{background:var(--bleu-bg);color:var(--bleu-txt);}
.badge-green{background:var(--vert-bg);color:var(--vert-txt);}
.badge-amber{background:var(--ambre-bg);color:var(--ambre-txt);}
.badge-gray{background:var(--gris-bg);color:var(--gris-txt);}
.badge-red{background:var(--rouge-bg);color:var(--rouge-txt);}

/* ── NOTICES ────────────────────────────────────────────── */
.notice{display:flex;gap:10px;align-items:flex-start;padding:12px 16px;border-radius:var(--radius);font-size:13px;line-height:1.5;margin-bottom:16px;border-left:3px solid;}
.notice-amber{background:var(--ambre-bg);color:var(--ambre-txt);border-color:var(--or-cabosse);}
.notice-green{background:var(--vert-bg);color:var(--vert-txt);border-color:var(--vert-txt);}
.notice-red{background:var(--rouge-bg);color:var(--rouge-txt);border-color:#C0392B;}

/* ── LAYOUT ─────────────────────────────────────────────── */
.container{max-width:1080px;margin:0 auto;padding:48px 24px;}
.container-narrow{max-width:560px;margin:0 auto;padding:32px 22px;}
.grid-auto{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;}
.grid-3{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;}

/* ── ANIMATIONS ─────────────────────────────────────────── */
@keyframes fadeInUp{
  from{opacity:0;transform:translateY(28px);}
  to{opacity:1;transform:translateY(0);}
}
@keyframes fadeInDown{
  from{opacity:0;transform:translateY(-20px);}
  to{opacity:1;transform:translateY(0);}
}
@keyframes fadeIn{
  from{opacity:0;}to{opacity:1;}
}
@keyframes scaleIn{
  from{opacity:0;transform:scale(.92);}
  to{opacity:1;transform:scale(1);}
}
@keyframes slideInLeft{
  from{opacity:0;transform:translateX(-30px);}
  to{opacity:1;transform:translateX(0);}
}
@keyframes slideInRight{
  from{opacity:0;transform:translateX(30px);}
  to{opacity:1;transform:translateX(0);}
}
@keyframes shimmer{
  0%{background-position:200% center;}
  100%{background-position:-200% center;}
}
@keyframes pulse-ring{
  0%{transform:scale(1);opacity:.5;}
  100%{transform:scale(1.6);opacity:0;}
}
@keyframes float{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-8px);}
}
@keyframes countUp{
  from{opacity:0;transform:translateY(10px);}
  to{opacity:1;transform:translateY(0);}
}

/* Classes utilitaires d'animation */
.reveal{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease;}
.reveal.visible{opacity:1;transform:translateY(0);}
.reveal-left{opacity:0;transform:translateX(-28px);transition:opacity .65s ease,transform .65s ease;}
.reveal-left.visible{opacity:1;transform:translateX(0);}
.reveal-right{opacity:0;transform:translateX(28px);transition:opacity .65s ease,transform .65s ease;}
.reveal-right.visible{opacity:1;transform:translateX(0);}
.reveal-scale{opacity:0;transform:scale(.94);transition:opacity .55s ease,transform .55s ease;}
.reveal-scale.visible{opacity:1;transform:scale(1);}

/* Délais en cascade */
.delay-1{transition-delay:.1s!important;}
.delay-2{transition-delay:.2s!important;}
.delay-3{transition-delay:.3s!important;}
.delay-4{transition-delay:.4s!important;}
.delay-5{transition-delay:.5s!important;}
.delay-6{transition-delay:.6s!important;}

/* Flash messages */
.flash{padding:12px 16px;border-radius:var(--radius);margin-bottom:18px;font-size:13px;border-left:3px solid;}
.flash-success{background:var(--vert-bg);color:var(--vert-txt);border-color:var(--vert-txt);}
.flash-error{background:var(--rouge-bg);color:var(--rouge-txt);border-color:#C0392B;}

/* Loader page */
.page-loader{position:fixed;inset:0;background:var(--cacao-profond);z-index:9999;display:flex;align-items:center;justify-content:center;transition:opacity .5s ease,visibility .5s ease;}
.page-loader.done{opacity:0;visibility:hidden;}
.loader-logo{animation:float 2s ease-in-out infinite;font-size:48px;}

/* ── FOOTER ─────────────────────────────────────────────── */
.site-footer{background:var(--cacao-profond);color:#C9B89C;margin-top:0;}
.footer-inner{max-width:1080px;margin:0 auto;padding:48px 24px 28px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:36px;}
.footer-brand .logo{margin-bottom:14px;}
.footer-brand p{font-size:13px;line-height:1.7;color:#9C8E72;max-width:260px;margin-bottom:16px;}
.footer-col h4{font-family:'Lora',serif;font-size:15px;color:var(--creme);margin-bottom:14px;font-weight:500;}
.footer-col ul{list-style:none;}
.footer-col ul li{margin-bottom:8px;}
.footer-col ul li a{font-size:13px;color:#9C8E72;transition:color .2s;}
.footer-col ul li a:hover{color:var(--or-cabosse);}
.footer-social{display:flex;gap:10px;margin-top:4px;}
.social-btn{width:34px;height:34px;border-radius:8px;background:rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;font-size:15px;transition:background .2s,transform .2s;cursor:pointer;}
.social-btn:hover{background:var(--or-cabosse);transform:translateY(-2px);}
.footer-bottom{border-top:1px solid rgba(255,255,255,.07);padding:18px 24px;max-width:1080px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.footer-bottom p{font-size:12px;color:#6B5E4E;}
.footer-bottom .badge-cert{font-size:11px;background:rgba(200,134,44,.1);color:var(--or-cabosse);border:1px solid rgba(200,134,44,.2);border-radius:999px;padding:3px 10px;}

/* Or animé (titre spécial) */
.gold-text{
  background:linear-gradient(90deg,var(--or-cabosse),#E8B86D,var(--or-cabosse));
  background-size:200% auto;
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:shimmer 3s linear infinite;
}

/* Séparateur décoratif */
.divider{display:flex;align-items:center;gap:16px;margin:32px 0;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--creme-bord);}
.divider span{font-size:18px;}

/* Responsive */
@media(max-width:768px){
  .footer-inner{grid-template-columns:1fr 1fr;gap:28px;}
  .form-row{grid-template-columns:1fr;}
  .nav{display:none;}
  .burger{display:flex;}
}
@media(max-width:480px){
  .footer-inner{grid-template-columns:1fr;}
  .container{padding:32px 16px;}
}
</style>
</head>
<body>

<!-- Loader page -->
<div class="page-loader" id="pageLoader">
  <div class="loader-logo" style="width:56px;height:56px;border-radius:50%;background:rgba(200,134,44,.15);border:2px solid rgba(200,134,44,.3);"></div>
</div>

<!-- ══ HEADER ══════════════════════════════════════════════ -->
<header class="site-header <?= ($depth > 0 || (isset($solidHeader) && $solidHeader)) ? 'solid' : '' ?>" id="siteHeader">
  <a href="<?= $base ?>index.php" class="logo">
    <img src="<?= $base ?>images/logo-siega.png" alt="ETS SIEGA">
    <span class="logo-name">ETS SIEGA</span>
  </a>

  <?php if ($isAdmin): ?>
    <div class="user-pill">
      <span style="display:flex;align-items:center;gap:7px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity:.7;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Administrateur
      </span>
      <span style="color:rgba(255,255,255,.2);">|</span>
      <a href="<?= $base ?>logout.php">Déconnexion</a>
    </div>

  <?php elseif ($isLogged): ?>
    <div class="user-pill">
      <span style="display:flex;align-items:center;gap:7px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity:.7;"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <?= htmlspecialchars($_SESSION['user']['raison_sociale']) ?>
      </span>
      <span style="color:rgba(255,255,255,.2);">|</span>
      <a href="<?= $base ?>logout.php">Déconnexion</a>
    </div>

  <?php else: ?>
    <nav class="nav" id="desktopNav">
      <a href="<?= $base ?>index.php"     class="nav-link <?= ($activeNav??'') === 'accueil'   ? 'active':'' ?>">Accueil</a>
      <a href="<?= $base ?>catalogue.php" class="nav-link <?= ($activeNav??'') === 'catalogue' ? 'active':'' ?>">Catalogue</a>
      <a href="<?= $base ?>apropos.php"   class="nav-link <?= ($activeNav??'') === 'apropos'   ? 'active':'' ?>">À propos</a>
      <a href="<?= $base ?>contact.php"   class="nav-link <?= ($activeNav??'') === 'contact'   ? 'active':'' ?>">Contact</a>
      <a href="<?= $base ?>marche.php" class="nav-link <?= ($activeNav??'') === 'marche' ? 'active':'' ?>">Marchés</a>
      <a href="<?= $base ?>partenaire/connexion.php" class="btn-login">Espace partenaire</a>
    </nav>
    <button class="burger" id="burger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  <?php endif; ?>
</header>

<!-- Menu mobile -->
<?php if (!$isLogged && !$isAdmin): ?>
<div class="mobile-menu" id="mobileMenu">
  <a href="<?= $base ?>index.php">Accueil</a>
  <a href="<?= $base ?>catalogue.php">Catalogue</a>
  <a href="<?= $base ?>apropos.php">À propos</a>
  <a href="<?= $base ?>contact.php">Contact</a>
  <a href="<?= $base ?>marche.php">Marchés</a>
  <a href="<?= $base ?>partenaire/connexion.php" style="color:var(--or-cabosse);font-weight:500;">Espace partenaire</a>
</div>
<?php endif; ?>

<div class="header-spacer <?= ($depth > 0) ? 'solid' : '' ?>"></div>

<?php include __DIR__ . '/cours-marche.php'; ?>

<script>
// ── Loader
window.addEventListener('load', () => {
  setTimeout(() => document.getElementById('pageLoader').classList.add('done'), 300);
});

// ── Navbar scroll effect
const header = document.getElementById('siteHeader');
if (header && !header.classList.contains('solid')) {
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 40);
  }, {passive:true});
}

// ── Burger menu
const burger = document.getElementById('burger');
const mobileMenu = document.getElementById('mobileMenu');
if (burger && mobileMenu) {
  burger.addEventListener('click', () => {
    burger.classList.toggle('open');
    mobileMenu.style.display = mobileMenu.style.display === 'block' ? 'none' : 'block';
    setTimeout(() => mobileMenu.classList.toggle('open'), 10);
  });
}

// ── Scroll reveal (IntersectionObserver)
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      revealObserver.unobserve(e.target);
    }
  });
}, {threshold:0.12, rootMargin:'0px 0px -40px 0px'});

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.reveal,.reveal-left,.reveal-right,.reveal-scale')
    .forEach(el => revealObserver.observe(el));
});

// ── Compteurs animés
function animateCounter(el) {
  const target = parseFloat(el.dataset.target);
  const prefix = el.dataset.prefix || '';
  const suffix = el.dataset.suffix || '';
  const isFloat = String(target).includes('.');
  const duration = 1800;
  const step = 16;
  const steps = duration / step;
  let current = 0;
  const increment = target / steps;
  const timer = setInterval(() => {
    current += increment;
    if (current >= target) { current = target; clearInterval(timer); }
    el.textContent = prefix + (isFloat ? current.toFixed(1) : Math.round(current)) + suffix;
  }, step);
}

const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      animateCounter(e.target);
      counterObserver.unobserve(e.target);
    }
  });
}, {threshold:0.5});

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));
});
</script>
