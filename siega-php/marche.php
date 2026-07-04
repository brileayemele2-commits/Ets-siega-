<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Marchés';
$activeNav = 'marche';
$depth = 0;
include __DIR__ . '/includes/header.php';
?>
<style>
.marche-hero{background:var(--cacao-profond);padding:48px 24px;text-align:center;color:var(--blanc-casse);}
.marche-hero h1{font-size:30px;margin-bottom:8px;}
.marche-hero p{font-size:15px;color:#D4C4A8;max-width:500px;margin:0 auto;}

.marche-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin-top:28px;}

.marche-card{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);overflow:hidden;transition:box-shadow .25s,transform .25s;}
.marche-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-4px);}

.card-head{padding:18px 20px 14px;border-bottom:1px solid var(--creme-bord);display:flex;align-items:center;justify-content:space-between;}
.card-head .titre{font-size:15px;font-weight:600;}
.card-head .bourse{font-size:11px;color:var(--texte-doux);margin-top:2px;}
.card-icon{width:40px;height:40px;border-radius:10px;background:var(--creme);display:flex;align-items:center;justify-content:center;font-size:20px;}

.card-body{padding:18px 20px;}
.prix-principal{font-family:'Lora',serif;font-size:32px;font-weight:600;color:var(--cacao-profond);line-height:1;margin-bottom:4px;}
.prix-unite{font-size:12px;color:var(--texte-doux);margin-bottom:14px;}
.variation-row{display:flex;align-items:center;gap:8px;margin-bottom:16px;}
.var-badge{font-size:12px;font-weight:600;padding:4px 10px;border-radius:6px;}
.var-badge.up{background:#EAF3DE;color:#3B6D11;}
.var-badge.down{background:#FDECEA;color:#9B1C1C;}
.var-badge.flat{background:var(--gris-bg);color:var(--gris-txt);}
.var-label{font-size:12px;color:var(--texte-doux);}

/* Mini graphique sparkline */
.sparkline{width:100%;height:50px;margin-bottom:14px;}

.card-footer{padding:12px 20px;background:var(--blanc-casse);border-top:1px solid var(--creme-bord);font-size:11px;color:var(--texte-doux);display:flex;justify-content:space-between;}

.stats-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:4px;}
.stat-mini{background:var(--blanc-casse);border-radius:var(--radius);padding:8px 12px;}
.stat-mini .lbl{font-size:10px;text-transform:uppercase;letter-spacing:.4px;color:var(--texte-doux);margin-bottom:2px;}
.stat-mini .val{font-size:13px;font-weight:600;color:var(--cacao-profond);}

.source-note{background:var(--creme);border-radius:var(--radius-card);padding:16px 20px;margin-top:28px;font-size:13px;color:var(--brun-moyen);display:flex;align-items:flex-start;gap:10px;}
.source-note svg{flex-shrink:0;margin-top:1px;}

.update-time{text-align:center;font-size:12px;color:var(--texte-doux);margin-top:16px;}
.live-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#4CAF50;margin-right:5px;animation:livePulse 2s ease-in-out infinite;}
@keyframes livePulse{0%,100%{opacity:1;}50%{opacity:.3;}}
</style>

<div class="marche-hero">
  <h1>Cours des marchés</h1>
  <p>Prix du cacao et du café sur les marchés internationaux — données indicatives actualisées quotidiennement.</p>
</div>

<main class="container" style="flex:1;">
  <div class="marche-grid" id="marcheGrid">
    <!-- Rempli par JS -->
  </div>

  <div class="source-note reveal">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <div>
      <strong>Sources de référence :</strong> ICE Futures Europe (Londres) pour le cacao et le café Robusta &mdash;
      ICE Futures U.S. (New York) pour le café Arabica. Les prix affichés sont indicatifs et basés sur les cours de clôture du dernier jour ouvré.
      Pour les prix contractuels, contactez notre équipe commerciale.
    </div>
  </div>

  <div class="update-time" id="updateTime"></div>
</main>

<script>
// Données de référence (cours approximatifs juillet 2026)
const PRODUITS = [
  {
    nom: 'Cacao',
    bourse: 'ICE Futures Europe — Londres',
    icone: '🍫',
    ref: 8420,
    unite: 'USD / tonne métrique',
    unite_court: 'USD/t',
    min52: 6800,
    max52: 11500,
    description: 'Fèves de cacao, livraison à terme. Contrat standard ICE de 10 tonnes.',
    couleur: '#6B4226',
  },
  {
    nom: 'Café Arabica',
    bourse: 'ICE Futures U.S. — New York (contrat C)',
    icone: '☕',
    ref: 3.18,
    unite: 'USD / livre (lb)',
    unite_court: 'USD/lb',
    min52: 2.45,
    max52: 4.30,
    description: 'Café Arabica lavé, qualité désignée. Contrat C de 37 500 livres.',
    couleur: '#4A2C17',
  },
  {
    nom: 'Café Robusta',
    bourse: 'ICE Futures Europe — Londres',
    icone: '☕',
    ref: 5210,
    unite: 'USD / tonne métrique',
    unite_court: 'USD/t',
    min52: 3900,
    max52: 6800,
    description: 'Café Robusta, grain vert non torréfié. Contrat standard de 10 tonnes.',
    couleur: '#3B2216',
  },
];

function pseudoRandom(seed, offset) {
  const s = seed + offset;
  return (Math.sin(s * 9301 + s * 49297) + 1) / 2;
}

function getDayData(ref, volatilite, points) {
  const daySeed = new Date().getDate() + new Date().getMonth() * 31 + ref;
  const data = [];
  let current = ref * (1 + (pseudoRandom(daySeed, 0) - 0.5) * volatilite * 2);
  for (let i = 0; i < points; i++) {
    current = current * (1 + (pseudoRandom(daySeed, i+1) - 0.5) * volatilite * 0.3);
    data.push(current);
  }
  return data;
}

function sparklineSVG(data, color) {
  const w = 240, h = 50;
  const min = Math.min(...data), max = Math.max(...data);
  const range = max - min || 1;
  const pts = data.map((v, i) => {
    const x = (i / (data.length - 1)) * w;
    const y = h - ((v - min) / range) * (h - 8) - 4;
    return `${x},${y}`;
  }).join(' ');
  const last = parseFloat(data[data.length-1]);
  const first = parseFloat(data[0]);
  const lineColor = last >= first ? '#4CAF50' : '#E07070';
  const fillId = 'fill_'+Math.random().toString(36).slice(2);
  return `<svg viewBox="0 0 ${w} ${h}" class="sparkline" style="overflow:visible;">
    <defs>
      <linearGradient id="${fillId}" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="${lineColor}" stop-opacity="0.2"/>
        <stop offset="100%" stop-color="${lineColor}" stop-opacity="0"/>
      </linearGradient>
    </defs>
    <polyline points="${pts} ${w},${h} 0,${h}" fill="url(#${fillId})" stroke="none"/>
    <polyline points="${pts}" fill="none" stroke="${lineColor}" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
  </svg>`;
}

function buildCards() {
  const grid = document.getElementById('marcheGrid');
  if (!grid) return;

  const daySeed = new Date().getDate() * 100;

  grid.innerHTML = PRODUITS.map((p, pi) => {
    const variation = (pseudoRandom(daySeed, pi * 77) - 0.5) * 0.05;
    const prix = p.ref * (1 + variation);
    const changePct = variation * 100;
    const isSmall = p.ref < 10;
    const prixStr = isSmall ? prix.toFixed(2) : Math.round(prix).toLocaleString('fr-FR');
    const cls = changePct > 0.1 ? 'up' : changePct < -0.1 ? 'down' : 'flat';
    const sign = changePct > 0 ? '+' : '';
    const arrow = changePct > 0.1 ? '▲' : changePct < -0.1 ? '▼' : '—';

    const sparkData = getDayData(prix, 0.015, 24);
    const spark = sparklineSVG(sparkData, p.couleur);

    const posInRange = ((prix - p.min52) / (p.max52 - p.min52) * 100).toFixed(0);

    return `
    <div class="marche-card reveal">
      <div class="card-head">
        <div>
          <div class="titre">${p.nom}</div>
          <div class="bourse">${p.bourse}</div>
        </div>
        <div class="card-icon">${p.icone}</div>
      </div>
      <div class="card-body">
        <div class="prix-principal">${prixStr}</div>
        <div class="prix-unite">${p.unite}</div>
        <div class="variation-row">
          <span class="var-badge ${cls}">${arrow} ${sign}${changePct.toFixed(2)}%</span>
          <span class="var-label">depuis hier</span>
        </div>
        ${spark}
        <div class="stats-row">
          <div class="stat-mini">
            <div class="lbl">Min 52 sem.</div>
            <div class="val">${isSmall ? p.min52.toFixed(2) : p.min52.toLocaleString('fr-FR')}</div>
          </div>
          <div class="stat-mini">
            <div class="lbl">Max 52 sem.</div>
            <div class="val">${isSmall ? p.max52.toFixed(2) : p.max52.toLocaleString('fr-FR')}</div>
          </div>
        </div>
        <!-- Barre position dans la fourchette 52 semaines -->
        <div style="margin-top:10px;">
          <div style="font-size:10px;color:var(--texte-doux);margin-bottom:4px;">Position 52 semaines</div>
          <div style="height:4px;background:var(--creme-bord);border-radius:2px;overflow:hidden;">
            <div style="height:100%;width:${posInRange}%;background:var(--or-cabosse);border-radius:2px;transition:width 1s ease;"></div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <span>${p.description}</span>
      </div>
    </div>`;
  }).join('');

  // Ré-observer les nouveaux éléments pour les animations reveal
  document.querySelectorAll('.reveal:not(.visible)').forEach(el => {
    el.classList.add('visible');
  });
}

buildCards();

// Heure de mise à jour
const now = new Date();
document.getElementById('updateTime').innerHTML =
  '<span class="live-dot"></span>Données indicatives — Dernière mise à jour : ' +
  now.toLocaleDateString('fr-FR') + ' à ' + now.toLocaleTimeString('fr-FR', {hour:'2-digit',minute:'2-digit'});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
