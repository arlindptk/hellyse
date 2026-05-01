<?php
declare(strict_types=1);
$prefix = defined('BLOG_REL_ROOT') ? BLOG_REL_ROOT : '../';
$pageTitle = $pageTitle ?? 'Blog — Hellyse électrolyse';
$pageDescription = $pageDescription ?? 'Actualités et conseils autour de l’épilation définitive par électrolyse à Herstal.';
$blogNavCurrent = $blogNavCurrent ?? '';
$blogConnexionHref = ($prefix === '../../') ? '../connexion.php' : 'connexion.php';
$blogLayoutFull = $blogLayoutFull ?? false;
if (!$blogLayoutFull && str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/blog/admin/')) {
    $blogLayoutFull = true;
}
?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= blog_h($pageTitle) ?></title>
  <meta name="description" content="<?= blog_h($pageDescription) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@200;300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= blog_h($prefix) ?>assets/css/blog.css">
</head>
<body class="blog-body">
<header class="hl-topbar">
  <a href="<?= blog_h($prefix) ?>index.html" class="hl-topbar-logo"><span class="hl-topbar-brand">Hellyse</span><span class="hl-topbar-tag">électrolyse</span></a>
  <nav class="hl-topbar-nav" aria-label="Raccourcis">
    <a href="<?= blog_h($prefix) ?>index.html">Site</a>
    <a href="<?= blog_h($prefix) ?>blog/index.php" class="<?= $blogNavCurrent === 'blog' ? 'is-active' : '' ?>">Blog</a>
    <a href="<?= blog_h($prefix) ?>index.html#contact">RDV</a>
    <a href="<?= blog_h($blogConnexionHref) ?>" class="<?= $blogNavCurrent === 'connexion' ? 'is-active' : '' ?>">Connexion</a>
  </nav>
</header>
<?php if (!empty($blogLayoutFull)): ?>
<main class="blog-main blog-main--full">
<?php else: ?>
<main class="blog-main">
  <div class="hl-layout">
    <?php require __DIR__ . '/blog-sidebar-left.php'; ?>
    <div class="hl-feed" id="hl-feed-main">
<?php endif; ?>
