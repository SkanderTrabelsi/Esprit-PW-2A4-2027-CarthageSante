<footer id="footer" class="footer-16 footer position-relative">
<div class="container">
  <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-start">

      <div class="col-lg-5">
        <div class="brand-section">
          <a href="index.html" class="logo d-flex align-items-center mb-4">
            <span class="sitename">Carthage Sante</span>
          </a>
          <p class="brand-description">Plateforme web de santé familiale
            (carnet de santé, rendez-vous, pharmacies)</p>

          <div class="contact-info mt-5">
            <div class="contact-item">
              <i class="bi bi-geo-alt"></i>
              <a href="https://maps.app.goo.gl/3Zmyni3jHtMHfEay9"
                 target="_blank" rel="noopener noreferrer">
                1, Pôle Technologique, 2 Rue André Ampère، Ariana 2083
              </a>
            </div>
            <div class="contact-item">
              <i class="bi bi-telephone"></i>
              <a href="tel:+21620042692">+216 20 042 692</a>
            </div>
            <div class="contact-item">
              <i class="bi bi-envelope"></i>
              <a href="mailto:santecarthage@gmail.com" target="_blank" rel="noopener noreferrer">santecarthage@gmail.com</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="footer-nav-wrapper">
          <div class="row">

            <div class="col-6 col-lg-3">
              <div class="nav-column">
                <h6>Services</h6>
                <nav class="footer-nav">
                  <a href="liste_medecins.php">Medecin</a>
                  <a href="liste_pharmacie.php">Pharmacies</a>
                  <a href="recherche_medicament.php">Medicaments</a>
                  <a href="don_sang.php">Don de sang</a>
                  <a href="liste_medecins.php">Medecin</a>
                </nav>
              </div>
            </div>

            <div class="col-6 col-lg-3">
              <div class="nav-column">
                <h6>Connect</h6>
                <nav class="footer-nav">
                  <a href="register.php">Créer un compte</a>
                  <a href="login.php">Se connecter</a>
                  <a href="carte.php">Nous contacter</a>
                </nav>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>

</div>

<div class="footer-bottom">
  <div class="container">
    <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
      <div class="row align-items-center">

        <div class="col-lg-6">
          <div class="copyright">
            <p>© <span class="sitename">NovaLab</span>. All rights reserved.</p>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="legal-links">
            <a href="#!">Privacy Policy</a>
            <a href="terms.php">Conditions d’utilisation</a>
            <a href="#!">Cookie Policy</a>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Scroll Top -->
<a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
</footer>

<?php
$pagesSang = [
    'don_sang.php', 'campagnes_don.php', 'inscription_don.php',
    'mes_dons.php', 'mes_inscriptions_don.php'
];
if (in_array(basename($_SERVER['SCRIPT_NAME']), $pagesSang, true)):
?>
<a id="bulle-ia" href="assistant_sang.php" draggable="false" title="Assistant IA" aria-label="Assistant IA">
    <i class="bi bi-chat-dots-fill"></i>
</a>
<style>
    #bulle-ia {
        position: fixed; left: 20px; bottom: 90px; z-index: 1050;
        width: 62px; height: 62px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: #dc3545; color: #fff; font-size: 28px;
        box-shadow: 0 6px 18px rgba(0,0,0,.35);
        cursor: grab; touch-action: none; user-select: none;
        animation: flotter 2s ease-in-out infinite;
    }
    @keyframes flotter { 50% { transform: translateY(-10px); } }
</style>
<script>
(function () {
    const b = document.getElementById('bulle-ia');
    let appui = false, deplace = false, x0, y0, dx, dy;
    b.addEventListener('pointerdown', e => {
        appui = true; deplace = false;
        x0 = e.clientX; y0 = e.clientY;
        dx = e.clientX - b.offsetLeft; dy = e.clientY - b.offsetTop;
        b.setPointerCapture(e.pointerId);
    });
    b.addEventListener('pointermove', e => {
        if (!appui) return;
        if (Math.hypot(e.clientX - x0, e.clientY - y0) > 5) deplace = true;
        if (!deplace) return;
        const x = Math.max(0, Math.min(e.clientX - dx, window.innerWidth - b.offsetWidth));
        const y = Math.max(0, Math.min(e.clientY - dy, window.innerHeight - b.offsetHeight));
        Object.assign(b.style, { left: x + 'px', top: y + 'px', right: 'auto', bottom: 'auto' });
    });
    b.addEventListener('pointerup', () => appui = false);
    b.addEventListener('pointercancel', () => appui = false);
    b.addEventListener('click', e => { if (deplace) e.preventDefault(); });
})();
</script>
<?php endif; ?>