<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../');
require_once dirname(__DIR__) . '/includes/blog-bootstrap.php';

$blogLayoutFull = true;

$error = '';

if (blog_is_admin()) {
    header('Location: admin/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
    $pass = isset($_POST['password']) ? (string) $_POST['password'] : '';
    if (blog_admin_credentials_ok($user, $pass)) {
        $_SESSION['blog_admin'] = true;
        $_SESSION['blog_admin_user'] = $user;
        header('Location: admin/index.php');
        exit;
    }
    $error = 'Identifiant ou mot de passe incorrect.';
}

$pageTitle = 'Connexion — Blog Hellyse';
$pageDescription = 'Accès réservé à la rédaction du blog.';
$blogNavCurrent = 'connexion';

require dirname(__DIR__) . '/includes/blog-header.php';
?>

<div class="connexion-page">
<section class="blog-hero">
  <h1>Connexion rédaction</h1>
  <p>Connectez-vous pour créer des articles, ajouter des images et modérer les commentaires.</p>
</section>

<div class="blog-admin-login" style="max-width:420px">
  <?php if ($error !== ''): ?>
    <div class="blog-flash err" style="margin-bottom:1rem"><?= blog_h($error) ?></div>
  <?php endif; ?>
  <form method="post" autocomplete="on">
    <div class="blog-form-row">
      <label for="username">Identifiant</label>
      <input type="text" id="username" name="username" required maxlength="120" autocomplete="username">
    </div>
    <div class="blog-form-row">
      <label for="password">Mot de passe</label>
      <input type="password" id="password" name="password" required autocomplete="current-password">
    </div>
    <button type="submit" class="blog-form-submit" style="width:100%">Se connecter</button>
  </form>
  <p style="margin-top:1.25rem;text-align:center;font-size:0.82rem;color:var(--light-text)">
    <a href="index.php">← Retour au blog</a>
    ·
    <a href="<?= blog_h(blog_home_url()) ?>">Site Hellyse</a>
  </p>
</div>
</div>

<?php require dirname(__DIR__) . '/includes/blog-footer.php'; ?>
