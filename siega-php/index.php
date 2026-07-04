<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Accueil';
$activeNav = 'accueil';
$depth = 0;
include __DIR__ . '/includes/header.php';
?>

<style>
/* ── HERO ─────────────────────────────────────────────────── */
.hero{
  position:relative;min-height:100vh;display:flex;align-items:center;
  background:var(--cacao-profond);overflow:hidden;margin-top:-68px;
}
.hero-img{
  position:absolute;inset:0;
  background-image:url('https://images.unsplash.com/photo-1610611424854-5e07032143d8?auto=format&fit=crop&w=1600&q=80');
  background-size:cover;background-position:center;
  transform:scale(1.05);
  animation:heroZoom 8s ease-out forwards;
}
@keyframes heroZoom{to{transform:scale(1);}}
.hero-overlay{
  position:absolute;inset:0;
  background:linear-gradient(110deg,rgba(44,26,14,.95) 0%,rgba(44,26,14,.80) 50%,rgba(44,26,14,.35) 100%);
}
.hero-particles{position:absolute;inset:0;overflow:hidden;pointer-events:none;}
.particle{
  position:absolute;width:2px;height:2px;background:rgba(200,134,44,.4);border-radius:50%;
  animation:particleFloat linear infinite;
}
@keyframes particleFloat{
  0%{transform:translateY(100vh) translateX(0);opacity:0;}
  10%{opacity:1;}
  90%{opacity:.5;}
  100%{transform:translateY(-100px) translateX(var(--dx,20px));opacity:0;}
}
.hero-content{
  position:relative;max-width:1080px;margin:0 auto;padding:0 24px;
  padding-top:80px;
}
.hero-eyebrow{
  font-size:11px;letter-spacing:3px;color:var(--or-cabosse);
  text-transform:uppercase;margin-bottom:18px;
  display:flex;align-items:center;gap:10px;
  animation:fadeInDown .8s ease .3s both;
}
.hero-eyebrow::before{content:'';width:32px;height:1px;background:var(--or-cabosse);}
.hero h1{
  font-size:clamp(34px,5.5vw,64px);line-height:1.1;
  color:var(--blanc-casse);margin-bottom:22px;max-width:680px;
  animation:fadeInUp .9s ease .5s both;
}
.hero h1 em{font-style:normal;color:var(--or-cabosse);}
.hero-desc{
  max-width:480px;font-size:16px;color:#D4C4A8;margin-bottom:36px;
  line-height:1.7;animation:fadeInUp .9s ease .7s both;
}
.hero-actions{
  display:flex;gap:14px;flex-wrap:wrap;
  animation:fadeInUp .9s ease .9s both;
}
.btn-hero-primary{
  background:var(--or-cabosse);color:var(--cacao-profond);
  padding:14px 28px;font-size:15px;font-weight:600;border-radius:10px;
  box-shadow:0 4px 20px rgba(200,134,44,.4);
  transition:var(--transition);
}
.btn-hero-primary:hover{background:var(--or-vif);transform:translateY(-2px);box-shadow:0 8px 28px rgba(200,134,44,.5);}
.btn-hero-outline{
  border:1.5px solid rgba(255,255,255,.3);color:var(--creme);
  padding:14px 28px;font-size:15px;border-radius:10px;
  backdrop-filter:blur(4px);background:rgba(255,255,255,.05);
  transition:var(--transition);
}
.btn-hero-outline:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.5);}
.hero-scroll{
  position:absolute;bottom:32px;left:50%;transform:translateX(-50%);
  display:flex;flex-direction:column;align-items:center;gap:8px;
  color:rgba(255,255,255,.4);font-size:11px;letter-spacing:1px;
  animation:fadeIn 1s ease 1.5s both;cursor:pointer;
}
.scroll-line{width:1px;height:40px;background:linear-gradient(to bottom,rgba(200,134,44,.6),transparent);animation:scrollPulse 1.5s ease-in-out infinite;}
@keyframes scrollPulse{0%,100%{opacity:.4;transform:scaleY(1);}50%{opacity:1;transform:scaleY(1.2);}}

/* ── STATS ────────────────────────────────────────────────── */
.stats-band{background:var(--cacao-profond);border-top:1px solid rgba(255,255,255,.06);}
.stats-inner{
  max-width:1080px;margin:0 auto;padding:32px 24px;
  display:grid;grid-template-columns:repeat(4,1fr);gap:0;
}
.stat-item{
  text-align:center;padding:20px;
  border-right:1px solid rgba(255,255,255,.07);
  transition:background .3s;
}
.stat-item:last-child{border-right:none;}
.stat-item:hover{background:rgba(255,255,255,.03);}
.stat-num{
  font-family:'Lora',serif;font-size:36px;color:var(--or-cabosse);
  font-weight:600;display:block;line-height:1;margin-bottom:6px;
}
.stat-lbl{font-size:12px;color:#9C8E72;letter-spacing:.3px;}

/* ── SECTION SAVOIR-FAIRE ─────────────────────────────────── */
.section-pad{padding:80px 0;}
.section-header{text-align:center;margin-bottom:48px;}
.section-eyebrow{font-size:11px;letter-spacing:2.5px;text-transform:uppercase;color:var(--or-cabosse);margin-bottom:10px;font-weight:600;}
.section-title{font-size:clamp(24px,3.5vw,36px);margin-bottom:12px;}
.section-sub{font-size:15px;color:var(--brun-moyen);max-width:500px;margin:0 auto;}

.features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.feature-card{
  border-radius:var(--radius-card);overflow:hidden;
  background:var(--blanc);border:1px solid var(--creme-bord);
  transition:transform .35s ease,box-shadow .35s ease;
}
.feature-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-lg);}
.feature-photo{
  height:180px;background-size:cover;background-position:center;
  position:relative;overflow:hidden;
}
.feature-photo::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(to top,rgba(44,26,14,.5),transparent 50%);
  opacity:0;transition:opacity .3s;
}
.feature-card:hover .feature-photo::after{opacity:1;}
.feature-body{padding:20px;}
.feature-icon{font-size:22px;margin-bottom:8px;}
.feature-title{font-size:16px;font-weight:600;margin-bottom:6px;}
.feature-desc{font-size:13px;color:var(--brun-moyen);line-height:1.6;}

/* ── FILIERES ─────────────────────────────────────────────── */
.filieres-section{background:var(--creme);padding:80px 0;}
.filieres-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;}
.filiere{
  position:relative;height:300px;border-radius:16px;overflow:hidden;cursor:pointer;
}
.filiere-img{
  position:absolute;inset:0;background-size:cover;background-position:center;
  transition:transform .6s ease;
}
.filiere:hover .filiere-img{transform:scale(1.08);}
.filiere-ov{
  position:absolute;inset:0;
  background:linear-gradient(0deg,rgba(44,26,14,.88) 0%,rgba(44,26,14,.1) 60%);
  transition:background .3s;
}
.filiere:hover .filiere-ov{background:linear-gradient(0deg,rgba(44,26,14,.95) 0%,rgba(44,26,14,.2) 60%);}
.filiere-txt{position:absolute;left:24px;bottom:22px;right:24px;}
.filiere-txt h3{font-size:26px;color:var(--blanc-casse);margin-bottom:4px;}
.filiere-txt p{font-size:13px;color:#D4C4A8;margin-bottom:12px;}
.filiere-link{
  display:inline-flex;align-items:center;gap:6px;
  font-size:12px;color:var(--or-cabosse);font-weight:500;
  opacity:0;transform:translateY(6px);transition:opacity .3s,transform .3s;
}
.filiere:hover .filiere-link{opacity:1;transform:translateY(0);}

/* ── TERROIR ──────────────────────────────────────────────── */
.terroir-section{padding:80px 0;}
.terroir-inner{
  display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;
  max-width:1080px;margin:0 auto;padding:0 24px;
}
.terroir-text h2{font-size:32px;margin-bottom:16px;}
.terroir-text p{font-size:15px;color:var(--brun-moyen);margin-bottom:14px;line-height:1.7;}
.terroir-checks{margin:20px 0 28px;}
.terroir-check{display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:14px;}
.terroir-check::before{content:'';color:var(--or-cabosse);font-weight:700;width:20px;flex-shrink:0;}
.terroir-photo-wrap{position:relative;}
.terroir-photo{
  height:420px;border-radius:20px;background-size:cover;background-position:center;
  box-shadow:var(--shadow-lg);
}
.terroir-badge{
  position:absolute;bottom:-20px;right:-20px;
  background:var(--or-cabosse);color:var(--cacao-profond);
  width:100px;height:100px;border-radius:50%;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  font-family:'Lora',serif;
  box-shadow:0 8px 24px rgba(200,134,44,.4);
  animation:float 3s ease-in-out infinite;
}
.terroir-badge .big{font-size:22px;font-weight:600;line-height:1;}
.terroir-badge .small{font-size:10px;text-align:center;line-height:1.3;margin-top:2px;}

/* ── CTA BAND ─────────────────────────────────────────────── */
.cta-section{
  background:linear-gradient(135deg,var(--cacao-profond) 0%,var(--brun-moyen) 100%);
  padding:72px 24px;text-align:center;position:relative;overflow:hidden;
}
.cta-section::before{
  content:'';position:absolute;inset:0;
  background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.cta-section h2{font-size:32px;color:var(--blanc-casse);margin-bottom:10px;position:relative;}
.cta-section p{font-size:16px;color:#D4C4A8;margin-bottom:28px;max-width:500px;margin-left:auto;margin-right:auto;position:relative;}
.cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap;position:relative;}

@media(max-width:768px){
  .hero{min-height:90vh;}
  .stats-inner{grid-template-columns:1fr 1fr;}
  .stat-item{border-right:none;border-bottom:1px solid rgba(255,255,255,.07);}
  .features-grid{grid-template-columns:1fr;}
  .filieres-grid{grid-template-columns:1fr;}
  .terroir-inner{grid-template-columns:1fr;gap:32px;}
  .terroir-photo{height:280px;}
  .terroir-badge{right:10px;bottom:-10px;}
}
</style>

<!-- ══ HERO ════════════════════════════════════════════════ -->
<section class="hero">
  <div class="hero-img"></div>
  <div class="hero-overlay"></div>
  <div class="hero-particles" id="particles"></div>

  <div class="hero-content">
    <p class="hero-eyebrow">Cameroun · Cacao &amp; Café d'exportation</p>
    <h1>Du terroir camerounais<br>aux <em>marchés du monde</em></h1>
    <p class="hero-desc">
      Fèves de cacao et grains de café d'exception, tracés de la plantation au conteneur.
      Qualité certifiée, transparence totale pour nos partenaires internationaux.
    </p>
    <div class="hero-actions">
      <a href="devis.php"     class="btn-hero-primary">Demander un devis</a>
      <a href="catalogue.php" class="btn-hero-outline">Découvrir le catalogue →</a>
    </div>
  </div>

  <div class="hero-scroll" onclick="window.scrollTo({top:window.innerHeight,behavior:'smooth'})">
    <span>Défiler</span>
    <div class="scroll-line"></div>
  </div>
</section>

<!-- ══ STATS ════════════════════════════════════════════════ -->
<div class="stats-band">
  <div class="stats-inner">
    <div class="stat-item reveal delay-1">
      <span class="stat-num" data-target="20" data-suffix=" ans">0 ans</span>
      <span class="stat-lbl">d'expérience à l'export</span>
    </div>
    <div class="stat-item reveal delay-2">
      <span class="stat-num" data-target="3" data-suffix=" continents">0 continents</span>
      <span class="stat-lbl">desservis</span>
    </div>
    <div class="stat-item reveal delay-3">
      <span class="stat-num" data-target="100" data-suffix="%">0%</span>
      <span class="stat-lbl">cargaisons tracées</span>
    </div>
    <div class="stat-item reveal delay-4">
      <span class="stat-num">2 ports</span>
      <span class="stat-lbl">Douala &amp; Kribi</span>
    </div>
  </div>
</div>

<!-- ══ SAVOIR-FAIRE ═════════════════════════════════════════ -->
<section class="section-pad">
  <div style="max-width:1080px;margin:0 auto;padding:0 24px;">
    <div class="section-header reveal">
      <p class="section-eyebrow">Notre expertise</p>
      <h2 class="section-title">Un savoir-faire reconnu à l'international</h2>
      <p class="section-sub">De la collecte au conditionnement, chaque étape est maîtrisée pour garantir une qualité constante.</p>
    </div>

    <div class="features-grid">
      <article class="feature-card reveal delay-1">
        <div class="feature-photo" style="background-image:url('https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=600&q=80');"></div>
        <div class="feature-body">
          <div class="feature-icon"></div>
          <div class="feature-title">Terroir d'exception</div>
          <p class="feature-desc">Cultivés dans les régions fertiles du Cameroun, nos produits bénéficient d'un microclimat idéal et d'un savoir-faire ancestral.</p>
        </div>
      </article>
      <article class="feature-card reveal delay-2">
        <div class="feature-photo" style="background-image:url('https://images.unsplash.com/photo-1631206753348-db44968fd440?auto=format&fit=crop&w=600&q=80');"></div>
        <div class="feature-body">
          <div class="feature-icon"></div>
          <div class="feature-title">Commerce responsable</div>
          <p class="feature-desc">Rémunération équitable des producteurs, pratiques durables et accompagnement des communautés agricoles locales.</p>
        </div>
      </article>
      <article class="feature-card reveal delay-3">
        <div class="feature-photo" style="background-image:url('https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=600&q=80');"></div>
        <div class="feature-body">
          <div class="feature-icon"></div>
          <div class="feature-title">Suivi en temps réel</div>
          <p class="feature-desc">Suivez votre cargaison étape par étape via votre espace partenaire, de la commande à la livraison au port.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ══ FILIERES ═════════════════════════════════════════════ -->
<section class="filieres-section">
  <div style="max-width:1080px;margin:0 auto;padding:0 24px;">
    <div class="section-header reveal">
      <p class="section-eyebrow">Nos filières</p>
      <h2 class="section-title">Cacao &amp; Café du Cameroun</h2>
    </div>
    <div class="filieres-grid">
      <div class="filiere reveal-left">
        <div class="filiere-img" style="background-image:url('https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=800&q=80');"></div>
        <div class="filiere-ov"></div>
        <div class="filiere-txt">
          <h3>Le Cacao</h3>
          <p>Fèves Grade 1, Grade 2 et Bio — pour la haute chocolaterie et l'industrie agroalimentaire.</p>
          <a href="catalogue.php" class="filiere-link">Voir les variétés →</a>
        </div>
      </div>
      <div class="filiere reveal-right">
        <div class="filiere-img" style="background-image:url('https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=800&q=80');"></div>
        <div class="filiere-ov"></div>
        <div class="filiere-txt">
          <h3>Le Café</h3>
          <p>Arabica et Robusta d'altitude — pour torréfacteurs et négociants à la recherche d'authenticité.</p>
          <a href="catalogue.php" class="filiere-link">Voir les variétés →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ TERROIR ══════════════════════════════════════════════ -->
<section class="terroir-section">
  <div class="terroir-inner">
    <div class="reveal-left">
      <p class="section-eyebrow">Notre histoire</p>
      <h2 class="terroir-text">Une histoire de terroir et de confiance</h2>
      <div class="terroir-text">
        <p>L'ETS SIEGA sélectionne les meilleures fèves de cacao et grains de café auprès d'un réseau de producteurs camerounais partenaires. Chaque lot est trié, préparé et expédié selon des standards exigeants.</p>
        <div class="terroir-checks">
          <div class="terroir-check">Traçabilité de la plantation au port de destination</div>
          <div class="terroir-check">Certification phytosanitaire pour chaque expédition</div>
          <div class="terroir-check">Option cacao biologique certifié Agriculture Bio EU</div>
          <div class="terroir-check">Conformité aux normes ICCO internationales</div>
        </div>
        <a href="catalogue.php" class="btn btn-primary" style="font-size:15px;padding:13px 28px;">Découvrir nos produits</a>
      </div>
    </div>
    <div class="terroir-photo-wrap reveal-right">
      <div class="terroir-photo" style="background-image:url('https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=800&q=80');"></div>
      <div class="terroir-badge">
        <span class="big">+20</span>
        <span class="small">ans<br>d'export</span>
      </div>
    </div>
  </div>
</section>

<!-- ══ CTA ══════════════════════════════════════════════════ -->
<section class="cta-section">
  <h2 class="reveal">Chocolatier, torréfacteur ou industriel ?</h2>
  <p class="reveal delay-1">Ouvrez un compte partenaire et accédez à nos offres personnalisées, au suivi de vos commandes et à vos documents logistiques.</p>
  <div class="cta-btns reveal delay-2">
    <a href="inscription.php" class="btn btn-accent" style="padding:14px 28px;font-size:15px;">Ouvrir un compte partenaire</a>
    <a href="contact.php"     class="btn btn-hero-outline" style="padding:14px 28px;font-size:15px;">Nous contacter</a>
  </div>
</section>

<script>
// Particules héro
const container = document.getElementById('particles');
if (container) {
  for (let i = 0; i < 18; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.cssText = `
      left:${Math.random()*100}%;
      width:${Math.random()*3+1}px;
      height:${Math.random()*3+1}px;
      animation-duration:${Math.random()*8+6}s;
      animation-delay:${Math.random()*6}s;
      --dx:${(Math.random()-0.5)*60}px;
      opacity:${Math.random()*.5+.1};
    `;
    container.appendChild(p);
  }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
