<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top" aria-label="Hauptnavigation">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $sitePagePrefix ?>#start" aria-label="VfL Neunheim – Startseite">
      <img src="/img/vfl/logo-white.svg" class="brand-mark" alt="">
      <span class="brand-name">
        VfL Neunheim
        <small>1968 e.V.</small>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#hauptmenue" aria-controls="hauptmenue" aria-expanded="false" aria-label="Navigation öffnen">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="hauptmenue">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= $sitePagePrefix ?>#verein">Unser VfL</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $sitePagePrefix ?>#sport">Sport &amp; Abteilungen</a></li>
        <li class="nav-item"><a class="nav-link<?= $activeSiteNavItem === 'news' ? ' active' : '' ?>" href="<?= $sitePagePrefix ?>#news"<?= $activeSiteNavItem === 'news' ? ' aria-current="page"' : '' ?>>Aktuelles</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $sitePagePrefix ?>#termine">Termine</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $sitePagePrefix ?>#foerderverein">Förderverein</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $sitePagePrefix ?>#kontakt">Kontakt</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-colored btn-sm px-3" href="https://www.vfl-neunheim.de/unser-vfl/formulare-downloads/" target="_blank" rel="noopener">Mitglied werden <i class="fa-solid fa-arrow-turn-up" aria-hidden="true"></i></a></li>
      </ul>
    </div>
  </div>
</nav>
