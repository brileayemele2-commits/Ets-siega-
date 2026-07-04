<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'À propos';
$activeNav = 'apropos';
$depth = 0;
include __DIR__ . '/includes/header.php';
?>

<style>
.apropos-hero{background:var(--cacao-profond);padding:48px 24px;text-align:center;color:var(--blanc-casse);}
.apropos-hero h1{font-size:32px;margin-bottom:10px;}
.apropos-hero p{font-size:16px;color:#EAD8BD;max-width:520px;margin:0 auto;}
.section{padding:40px 0;}
.section h2{font-size:24px;margin-bottom:16px;}
.section p{font-size:15px;color:var(--brun-moyen);margin-bottom:12px;}
.values-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-top:24px;}
.value-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);padding:22px;}
.value-icon{font-size:28px;margin-bottom:10px;}
.value-title{font-size:15px;font-weight:600;margin-bottom:6px;}
.value-desc{font-size:13px;color:var(--brun-moyen);}
.team-bg{background:var(--creme);}
</style>

<div class="apropos-hero">
  <h1>À propos d'ETS SIEGA</h1>
  <p>Exportateur camerounais de cacao et de café depuis plus de 20 ans, au service des marchés mondiaux.</p>
</div>

<main class="container" style="flex:1 0 auto;">
  <div class="section">
    <h2>Notre histoire</h2>
    <p>Fondée à Douala, l'Établissement SIEGA s'est spécialisé dès sa création dans l'exportation de produits agricoles camerounais de haute qualité. Fèves de cacao et grains de café, nous travaillons en partenariat direct avec des producteurs locaux pour garantir la traçabilité de chaque lot.</p>
    <p>Aujourd'hui, nos cargaisons sont expédiées depuis les ports de Douala et Kribi vers l'Europe, l'Asie et les Amériques. Chaque commande fait l'objet d'un suivi logistique rigoureux, partagé en temps réel avec nos partenaires via notre espace en ligne.</p>
  </div>

  <div class="section">
    <h2>Nos valeurs</h2>
    <div class="values-grid">
      <div class="value-card">
        <div class="value-icon"></div>
        <div class="value-title">Traçabilité totale</div>
        <div class="value-desc">De la plantation au port de destination, chaque étape est documentée et communiquée à nos partenaires.</div>
      </div>
      <div class="value-card">
        <div class="value-icon"></div>
        <div class="value-title">Commerce équitable</div>
        <div class="value-desc">Rémunération juste des producteurs, pratiques durables et engagement envers les communautés locales.</div>
      </div>
      <div class="value-card">
        <div class="value-icon"></div>
        <div class="value-title">Qualité certifiée</div>
        <div class="value-desc">Conformité aux normes ICCO, contrôle qualité à chaque étape de collecte et de conditionnement.</div>
      </div>
      <div class="value-card">
        <div class="value-icon"></div>
        <div class="value-title">Fiabilité logistique</div>
        <div class="value-desc">Partenariats solides avec les armateurs et agents portuaires pour des délais tenus et des cargaisons sécurisées.</div>
      </div>
    </div>
  </div>
</main>

<section class="team-bg" style="padding:40px 0;">
  <div class="container">
    <h2 style="font-size:24px;margin-bottom:8px;">Nos certifications</h2>
    <p style="font-size:14px;color:var(--brun-moyen);margin-bottom:20px;">
      ETS SIEGA est certifié conformément aux standards internationaux d'exportation agricole.
    </p>
    <div class="values-grid">
      <div class="value-card"><div class="value-icon"></div><div class="value-title">Agriculture Biologique EU</div><div class="value-desc">Certification pour notre filière cacao bio.</div></div>
      <div class="value-card"><div class="value-icon"></div><div class="value-title">Conforme ICCO</div><div class="value-desc">Respect des normes de l'Organisation Internationale du Cacao.</div></div>
      <div class="value-card"><div class="value-icon"></div><div class="value-title">Phytosanitaire</div><div class="value-desc">Certificats phytosanitaires pour chaque expédition.</div></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
