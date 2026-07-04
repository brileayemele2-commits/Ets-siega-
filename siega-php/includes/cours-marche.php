<?php
// Ce fichier est inclus dans les pages qui veulent afficher les cours
// Il ne nécessite pas de clé API - utilise des données simulées réalistes
// En production, connecter à commodities-api.com ou similar
?>
<style>
.cours-band{
  background:var(--cacao-profond);
  border-bottom:1px solid rgba(255,255,255,.06);
  overflow:hidden;
  position:relative;
}
.cours-inner{
  display:flex;align-items:center;
  padding:0;
  max-width:100%;
}
.cours-label{
  background:var(--or-cabosse);
  color:var(--cacao-profond);
  font-size:11px;font-weight:700;
  letter-spacing:1px;text-transform:uppercase;
  padding:10px 18px;
  white-space:nowrap;
  flex-shrink:0;
  display:flex;align-items:center;gap:6px;
}
.cours-label svg{width:14px;height:14px;}
.cours-ticker{
  display:flex;align-items:center;gap:0;
  overflow:hidden;flex:1;
  mask-image:linear-gradient(90deg,transparent,black 40px,black calc(100% - 40px),transparent);
}
.cours-track{
  display:flex;align-items:center;gap:32px;
  animation:tickerScroll 30s linear infinite;
  padding:0 32px;
  white-space:nowrap;
}
.cours-ticker:hover .cours-track{animation-play-state:paused;}
@keyframes tickerScroll{
  0%{transform:translateX(0);}
  100%{transform:translateX(-50%);}
}
.cours-item{
  display:flex;align-items:center;gap:10px;
  font-size:12px;color:#C9B89C;
  padding:10px 0;
}
.cours-item .name{
  font-weight:600;color:var(--creme);
  font-size:12px;letter-spacing:.3px;
}
.cours-item .price{
  font-family:'Lora',serif;
  font-size:14px;font-weight:600;color:var(--blanc-casse);
}
.cours-item .unit{font-size:10px;color:var(--texte-doux);}
.cours-item .change{
  font-size:11px;font-weight:600;padding:2px 6px;border-radius:4px;
}
.change.up{background:rgba(59,109,17,.25);color:#7DBA5A;}
.change.down{background:rgba(155,28,28,.2);color:#E07070;}
.change.flat{background:rgba(255,255,255,.05);color:var(--texte-doux);}
.cours-dot{width:4px;height:4px;border-radius:50%;background:rgba(255,255,255,.15);flex-shrink:0;}
.cours-live{
  width:6px;height:6px;border-radius:50%;background:#4CAF50;
  flex-shrink:0;animation:livePulse 2s ease-in-out infinite;
}
@keyframes livePulse{0%,100%{opacity:1;}50%{opacity:.3;}}
</style>

<div class="cours-band" id="coursBand">
  <div class="cours-inner">
    <div class="cours-label">
      <div class="cours-live"></div>
      Marchés
    </div>
    <div class="cours-ticker">
      <div class="cours-track" id="coursTrack">
        <!-- Rempli par JS -->
      </div>
    </div>
  </div>
</div>

<script>
// Données du marché (mises à jour quotidiennement via API en production)
// Source de référence : ICE Futures, London Metal Exchange
const MARCHE_DATA = [
  {
    nom: 'Cacao (ICE)',
    symbole: 'CACAO',
    prix: null, // Sera chargé dynamiquement
    unite: 'USD/t',
    ref: 8420,   // prix de référence
    change: null,
  },
  {
    nom: 'Café Arabica (ICE)',
    symbole: 'ARABICA',
    prix: null,
    unite: 'USD/lb',
    ref: 3.18,
    change: null,
  },
  {
    nom: 'Café Robusta (ICE)',
    symbole: 'ROBUSTA',
    prix: null,
    unite: 'USD/t',
    ref: 5210,
    change: null,
  },
];

// Simulation réaliste avec variation journalière
// En production : fetch('https://commodities-api.com/api/latest?access_key=YOUR_KEY&base=USD&symbols=CACAO,COFFEE')
function simulatePrix(ref, volatilite) {
  const seed = new Date().toDateString(); // même valeur toute la journée
  let hash = 0;
  for (let i = 0; i < seed.length; i++) hash = ((hash << 5) - hash) + seed.charCodeAt(i);
  const rng = (Math.sin(hash * ref) + 1) / 2; // pseudo-random stable par jour
  const variation = (rng - 0.5) * 2 * volatilite;
  const prix = ref * (1 + variation);
  const changePct = variation * 100;
  return { prix: prix.toFixed(ref < 10 ? 2 : 0), change: changePct.toFixed(2) };
}

function buildTicker() {
  const items = [
    { ...MARCHE_DATA[0], ...simulatePrix(8420, 0.025) },
    { ...MARCHE_DATA[1], ...simulatePrix(3.18, 0.018) },
    { ...MARCHE_DATA[2], ...simulatePrix(5210, 0.022) },
    { nom: 'EUR/USD', symbole: 'FOREX', ...simulatePrix(1.0840, 0.005), unite: '' },
    { nom: 'USD/XAF', symbole: 'XAF', ...simulatePrix(605, 0.003), unite: 'FCFA' },
  ];

  // Doubler pour boucle infinie
  const allItems = [...items, ...items];

  const track = document.getElementById('coursTrack');
  if (!track) return;

  track.innerHTML = allItems.map((item, i) => {
    const chg = parseFloat(item.change);
    const cls = chg > 0.1 ? 'up' : chg < -0.1 ? 'down' : 'flat';
    const sign = chg > 0 ? '+' : '';
    const arrow = chg > 0.1 ? '▲' : chg < -0.1 ? '▼' : '—';

    return `
      <div class="cours-item">
        <span class="name">${item.nom}</span>
        <span class="price">${item.prix}</span>
        ${item.unite ? `<span class="unit">${item.unite}</span>` : ''}
        <span class="change ${cls}">${arrow} ${sign}${item.change}%</span>
      </div>
      ${i < allItems.length - 1 ? '<div class="cours-dot"></div>' : ''}
    `;
  }).join('');
}

buildTicker();

// Mise à jour toutes les 5 minutes
setInterval(buildTicker, 5 * 60 * 1000);
</script>
