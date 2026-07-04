<footer class="site-footer">
  <div class="footer-inner">

    <div class="footer-brand">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
        <img src="<?= $base ?>images/logo-siega.png" alt="ETS SIEGA"
             style="height:44px;border-radius:50%;background:var(--blanc-casse);padding:2px;border:2px solid rgba(200,134,44,.3);">
        <span style="font-family:'Lora',serif;color:var(--creme);font-size:17px;font-weight:600;">ETS SIEGA</span>
      </div>
      <p>Exportateur camerounais de cacao et café de haute qualité. De nos plantations aux marchés internationaux, avec traçabilité totale.</p>
      <div class="footer-social" style="margin-top:18px;">
        <div class="social-btn" title="LinkedIn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
        </div>
        <div class="social-btn" title="WhatsApp">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.125.558 4.121 1.529 5.845L0 24l6.335-1.502A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.882a9.877 9.877 0 01-5.031-1.381l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.118 12C2.118 6.981 6.981 2.118 12 2.118c5.019 0 9.882 4.863 9.882 9.882 0 5.019-4.863 9.882-9.882 9.882z"/></svg>
        </div>
        <div class="social-btn" title="Email">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
      </div>
    </div>

    <div class="footer-col">
      <h4>Navigation</h4>
      <ul>
        <li><a href="<?= $base ?>index.php">Accueil</a></li>
        <li><a href="<?= $base ?>catalogue.php">Catalogue</a></li>
        <li><a href="<?= $base ?>apropos.php">À propos</a></li>
        <li><a href="<?= $base ?>contact.php">Contact</a></li>
        <li><a href="<?= $base ?>devis.php">Demander un devis</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Produits</h4>
      <ul>
        <li><a href="<?= $base ?>catalogue.php">Cacao Grade 1</a></li>
        <li><a href="<?= $base ?>catalogue.php">Cacao Grade 2</a></li>
        <li><a href="<?= $base ?>catalogue.php">Cacao Biologique</a></li>
        <li><a href="<?= $base ?>catalogue.php">Café Arabica</a></li>
        <li><a href="<?= $base ?>catalogue.php">Café Robusta</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Coordonnées</h4>
      <ul>
        <li><a href="#">Douala, Cameroun</a></li>
        <li><a href="mailto:contact@ets-siega.cm">contact@ets-siega.cm</a></li>
        <li><a href="#">Lun–Ven, 8h–17h (WAT)</a></li>
        <li><a href="#">Ports : Douala &amp; Kribi</a></li>
      </ul>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; <?= date('Y') ?> ETS SIEGA &middot; Tous droits réservés</p>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <span class="badge-cert">Bio EU Certifié</span>
      <span class="badge-cert">Conforme ICCO</span>
    </div>
    <a href="<?= $base ?>partenaire/connexion.php" style="font-size:12px;color:#6B5E4E;">Espace partenaire &rarr;</a>
  </div>
</footer>
</body>
</html>
