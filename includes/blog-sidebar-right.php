<?php
declare(strict_types=1);
$prefix = defined('BLOG_REL_ROOT') ? BLOG_REL_ROOT : '../';
?>
<aside class="hl-sidebar hl-sidebar--right">
  <div class="hl-section-card">
    <label class="hl-search-label" for="hl-blog-search">Rechercher dans le fil</label>
    <input type="search" id="hl-blog-search" class="hl-search-input" placeholder="🔍 Titre ou mot-clé…" autocomplete="off" title="Filtre les publications affichées sur cette page">
    <p class="hl-search-hint">Astuce : saisissez un mot du titre ou du texte.</p>
  </div>

  <div class="hl-section-card">
    <h2 class="hl-section-title">
      <span class="hl-title-icon" aria-hidden="true">✦</span>
      En ce moment
    </h2>
    <a href="<?= blog_h($prefix) ?>index.html#tech" class="hl-trending-item">
      <div class="hl-trending-info">
        <div class="hl-trending-category">Technologie</div>
        <div class="hl-trending-name">Apilus xCell PRO</div>
        <div class="hl-trending-count">Référence mondiale en électrolyse</div>
      </div>
      <span class="hl-trending-arrow" aria-hidden="true">→</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#about" class="hl-trending-item">
      <div class="hl-trending-info">
        <div class="hl-trending-category">Méthode</div>
        <div class="hl-trending-name">Poil par poil</div>
        <div class="hl-trending-count">Précision &amp; confort</div>
      </div>
      <span class="hl-trending-arrow" aria-hidden="true">→</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#avant-apres" class="hl-trending-item">
      <div class="hl-trending-info">
        <div class="hl-trending-category">Résultats</div>
        <div class="hl-trending-name">Avant / après</div>
        <div class="hl-trending-count">Suivis réels</div>
      </div>
      <span class="hl-trending-arrow" aria-hidden="true">→</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#avis" class="hl-trending-item">
      <div class="hl-trending-info">
        <div class="hl-trending-category">Témoignages</div>
        <div class="hl-trending-name">Avis clientes</div>
        <div class="hl-trending-count">Retours d’expérience</div>
      </div>
      <span class="hl-trending-arrow" aria-hidden="true">→</span>
    </a>
  </div>

  <div class="hl-section-card">
    <h2 class="hl-section-title">
      <span class="hl-title-icon" aria-hidden="true">📍</span>
      Le salon
    </h2>
    <div class="hl-discover">
      <p class="hl-discover-line"><strong>Adresse</strong><br>Rue de l’Ainalée 26<br>4040 Herstal</p>
      <p class="hl-discover-line"><strong>Contact</strong><br><a href="tel:0470987730">0470 98 77 30</a> · WhatsApp</p>
      <a class="hl-follow-link" href="<?= blog_h($prefix) ?>index.html#contact">Voir la prise de RDV</a>
    </div>
  </div>

  <div class="hl-section-card">
    <div class="hl-info-box">
      <div class="hl-info-box-title">💡 À savoir</div>
      <p class="hl-info-box-text">L’électrolyse convient à <strong>tous les types de poils</strong> (y compris blancs et fins) et à toutes les carnations — une alternative précise lorsque le laser atteint ses limites.</p>
    </div>
    <div class="hl-info-box">
      <div class="hl-info-box-title">🌿 Bien-être</div>
      <p class="hl-info-box-text">Chaque séance est pensée comme une parenthèse : écoute, douceur et accompagnement sur la durée (souvent 12 à 18 mois selon les zones).</p>
    </div>
  </div>

  <div class="hl-section-card">
    <h2 class="hl-section-title">
      <span class="hl-title-icon" aria-hidden="true">🏷️</span>
      Thèmes
    </h2>
    <div class="hl-topics">
      <a class="hl-topic-tag" href="<?= blog_h($prefix) ?>index.html#about">#Électrolyse</a>
      <a class="hl-topic-tag" href="<?= blog_h($prefix) ?>index.html#tech">#Apilus</a>
      <span class="hl-topic-tag hl-topic-tag--static">#Herstal</span>
      <a class="hl-topic-tag" href="<?= blog_h($prefix) ?>index.html#tarifs">#Tarifs</a>
      <a class="hl-topic-tag" href="<?= blog_h($prefix) ?>index.html#faq">#FAQ</a>
    </div>
  </div>

  <p class="hl-aside-footer">
    © <?= date('Y') ?> Hellyse électrolyse<br>
    <span class="hl-aside-footer-sub">Épilation définitive · Dectro Apilus</span>
  </p>
</aside>
