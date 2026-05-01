<?php
declare(strict_types=1);
$prefix = defined('BLOG_REL_ROOT') ? BLOG_REL_ROOT : '../';
$blogPage = $blogPage ?? 'feed';
$blogIndexHref = $prefix . 'blog/index.php';
$blogConnexionHref = ($prefix === '../../') ? '../connexion.php' : 'connexion.php';
?>
<aside class="hl-sidebar hl-sidebar--left">
  <nav class="hl-nav-menu" aria-label="Navigation blog">
    <a href="<?= blog_h($prefix) ?>index.html" class="hl-nav-item">
      <span class="hl-nav-icon" aria-hidden="true">🏠</span>
      <span>Accueil site</span>
    </a>
    <a href="<?= blog_h($blogIndexHref) ?>" class="hl-nav-item<?= $blogPage === 'feed' ? ' is-active' : '' ?>">
      <span class="hl-nav-icon" aria-hidden="true">📰</span>
      <span>Fil d’actualité</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#tech" class="hl-nav-item">
      <span class="hl-nav-icon" aria-hidden="true">✨</span>
      <span>Technologie Apilus</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#tarifs" class="hl-nav-item">
      <span class="hl-nav-icon" aria-hidden="true">💎</span>
      <span>Tarifs</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#faq" class="hl-nav-item">
      <span class="hl-nav-icon" aria-hidden="true">❓</span>
      <span>FAQ</span>
    </a>
    <a href="<?= blog_h($prefix) ?>index.html#contact" class="hl-nav-item">
      <span class="hl-nav-icon" aria-hidden="true">📅</span>
      <span>Prendre RDV</span>
    </a>
    <a href="<?= blog_h($blogConnexionHref) ?>" class="hl-nav-item<?= ($blogNavCurrent ?? '') === 'connexion' ? ' is-active' : '' ?>">
      <span class="hl-nav-icon" aria-hidden="true">🔐</span>
      <span>Connexion rédaction</span>
    </a>
  </nav>

  <div class="hl-section-card hl-profile-card">
    <div class="hl-profile-inner">
      <div class="hl-profile-avatar" aria-hidden="true">H</div>
      <div class="hl-profile-name">Hellyse électrolyse</div>
      <div class="hl-profile-handle">Herstal · Belgique</div>
      <p class="hl-profile-bio">Épilation définitive par électrolyse — technologie <strong>Apilus xCell PRO</strong>.</p>
      <div class="hl-stats-grid">
        <div class="hl-stat-box">
          <div class="hl-stat-value">100%</div>
          <div class="hl-stat-label">Définitif</div>
        </div>
        <div class="hl-stat-box">
          <div class="hl-stat-value"><?= isset($blogSidebarPostCount) ? (int) $blogSidebarPostCount : '—' ?></div>
          <div class="hl-stat-label"><?= (isset($blogSidebarPostCount) && (int) $blogSidebarPostCount === 1) ? 'Publication' : 'Publications' ?></div>
        </div>
      </div>
      <a class="hl-profile-cta" href="<?= blog_h($prefix) ?>index.html#contact">Réserver une séance</a>
    </div>
  </div>
</aside>
