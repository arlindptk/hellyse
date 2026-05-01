<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../');
require_once dirname(__DIR__) . '/includes/blog-bootstrap.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
if ($slug === '') {
    header('Location: index.php');
    exit;
}

$pdo = blog_db();
$st = $pdo->prepare('SELECT * FROM posts WHERE slug = ? AND is_published = 1 LIMIT 1');
$st->execute([$slug]);
$post = $st->fetch();
$blogPage = 'post';
$blogSidebarPostCount = (int) $pdo->query('SELECT COUNT(*) FROM posts WHERE is_published = 1')->fetchColumn();

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Article introuvable — Hellyse';
    $pageDescription = '';
    $blogNavCurrent = 'blog';
    require dirname(__DIR__) . '/includes/blog-header.php';
    echo '<header class="hl-feed-header"><h1 class="hl-feed-title">Publication</h1></header>';
    echo '<div class="hl-post hl-post--empty"><p class="hl-empty-msg">Cette publication n’existe pas ou n’est plus en ligne.</p><p class="hl-back-link"><a href="index.php">← Retour au fil</a></p></div>';
    require dirname(__DIR__) . '/includes/blog-footer.php';
    exit;
}

$pid = (int) $post['id'];

$st = $pdo->prepare('SELECT * FROM post_images WHERE post_id = ? ORDER BY sort_order ASC, id ASC');
$st->execute([$pid]);
$images = $st->fetchAll();

$st = $pdo->prepare(
    'SELECT * FROM comments WHERE post_id = ? AND is_approved = 1 AND parent_id IS NULL ORDER BY created_at ASC'
);
$st->execute([$pid]);
$comments = $st->fetchAll();

$st = $pdo->prepare('SELECT COUNT(*) AS c FROM post_likes WHERE post_id = ?');
$st->execute([$pid]);
$likeCount = (int) $st->fetch()['c'];

$vk = blog_visitor_key();
$st = $pdo->prepare('SELECT 1 FROM post_likes WHERE post_id = ? AND visitor_key = ? LIMIT 1');
$st->execute([$pid, $vk]);
$userLiked = (bool) $st->fetch();

$pageTitle = $post['title'] . ' — Blog Hellyse';
$pageDescription = $post['excerpt'] ?? '';
$blogNavCurrent = 'blog';

$flash = $_SESSION['blog_flash'] ?? null;
unset($_SESSION['blog_flash']);
$isAdmin = blog_is_admin();

$dt = $post['published_at'] ?? $post['created_at'];
$ts = $dt ? strtotime((string) $dt) : false;
$dateStr = $ts ? date('j', $ts) . ' ' . [
    1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
    7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
][(int) date('n', $ts)] . ' · ' . date('H\hi', $ts) : '';

$shareUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
    . ($_SERVER['REQUEST_URI'] ?? '');

require dirname(__DIR__) . '/includes/blog-header.php';
?>

<article class="hl-post hl-post--single">
  <div class="hl-post-header">
    <div class="hl-post-author">
      <div class="hl-post-avatar" aria-hidden="true">H</div>
      <div class="hl-post-author-meta">
        <span class="hl-post-author-name">Hellyse électrolyse</span>
        <span class="hl-post-time"><?= blog_h($dateStr) ?> · Herstal</span>
      </div>
    </div>
    <span class="hl-post-menu" aria-hidden="true">⋯</span>
  </div>

  <div class="hl-post-body">
    <h1 class="hl-post-title hl-post-title--page"><?= blog_h($post['title']) ?></h1>
    <?php if (!empty($post['excerpt'])): ?>
      <p class="hl-post-text hl-post-text--lead"><?= blog_h($post['excerpt']) ?></p>
    <?php endif; ?>

    <?php if ($images !== []): ?>
      <?php foreach ($images as $img): ?>
        <figure class="hl-post-figure">
          <div class="hl-post-image">
            <img src="<?= blog_h(blog_media_src($img['image_url'])) ?>" alt="<?= blog_h($img['alt_text'] ?? '') ?>" loading="lazy">
          </div>
          <?php if (!empty($img['caption'])): ?>
            <figcaption class="hl-post-caption"><?= nl2br(blog_h($img['caption'])) ?></figcaption>
          <?php endif; ?>
        </figure>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($post['body'])): ?>
      <div class="hl-post-article"><?= nl2br(blog_h($post['body'])) ?></div>
    <?php endif; ?>
  </div>

  <div class="hl-post-stats hl-post-stats--live">
    <span class="hl-stat"><span aria-hidden="true">👍</span> <span class="hl-stat-num" data-like-count><?= $likeCount ?></span> j’aime</span>
    <a class="hl-stat hl-stat--link" href="#commentaires"><span aria-hidden="true">💬</span> <?= count($comments) ?> commentaire<?= count($comments) !== 1 ? 's' : '' ?></a>
  </div>

  <div class="hl-post-actions hl-post-actions--live">
    <button
      type="button"
      class="hl-action-btn hl-action-btn--real<?= $userLiked ? ' is-active' : '' ?>"
      data-blog-like
      data-post-id="<?= $pid ?>"
      data-csrf="<?= blog_h(blog_csrf_token()) ?>"
      aria-pressed="<?= $userLiked ? 'true' : 'false' ?>"
    ><span class="hl-action-ico">👍</span> J’aime</button>
    <a class="hl-action-btn hl-action-btn--real hl-action-btn--link" href="#commentaires"><span class="hl-action-ico">💬</span> Commenter</a>
    <button type="button" class="hl-action-btn hl-action-btn--real js-hl-share" data-share-url="<?= blog_h($shareUrl) ?>"><span class="hl-action-ico">↗️</span> Partager</button>
    <a class="hl-action-btn hl-action-btn--real hl-action-btn--link" href="<?= blog_h(BLOG_REL_ROOT . 'index.html#contact') ?>"><span class="hl-action-ico">📅</span> RDV</a>
  </div>

  <section class="hl-comments" id="commentaires">
    <h2 class="hl-comments-title">Commentaires</h2>
    <p class="hl-comments-hint">Pas besoin de compte : un prénom ou pseudo suffit. Votre message est publié immédiatement.</p>

    <?php if ($flash): ?>
      <div class="blog-flash <?= $flash['type'] === 'ok' ? 'ok' : 'err' ?>"><?= blog_h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="hl-comment-list">
      <?php foreach ($comments as $c): ?>
        <div class="hl-comment">
          <div class="hl-comment-avatar" aria-hidden="true"><?= blog_h(blog_initial($c['author_name'])) ?></div>
          <div class="hl-comment-bubble">
            <strong class="hl-comment-name"><?= blog_h($c['author_name']) ?></strong>
            <time class="hl-comment-time" datetime="<?= blog_h(date('c', strtotime((string) $c['created_at']))) ?>">
              <?= blog_h(date('d/m/Y à H:i', strtotime((string) $c['created_at']))) ?>
            </time>
            <p class="hl-comment-text"><?= nl2br(blog_h($c['body'])) ?></p>
            <?php if ($isAdmin): ?>
              <form method="post" action="api/comment-delete.php" class="hl-comment-admin-form" onsubmit="return confirm('Supprimer ce commentaire ?');">
                <input type="hidden" name="csrf" value="<?= blog_h(blog_csrf_token()) ?>">
                <input type="hidden" name="comment_id" value="<?= (int) $c['id'] ?>">
                <input type="hidden" name="slug" value="<?= blog_h($post['slug']) ?>">
                <button type="submit" class="hl-comment-admin-delete">Supprimer</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($comments === []): ?>
      <p class="hl-comment-empty">Soyez la première à commenter cette publication.</p>
    <?php endif; ?>

    <form class="hl-composer" method="post" action="api/comment.php" autocomplete="on">
      <input type="hidden" name="csrf" value="<?= blog_h(blog_csrf_token()) ?>">
      <input type="hidden" name="post_id" value="<?= $pid ?>">
      <input type="hidden" name="slug" value="<?= blog_h($post['slug']) ?>">
      <div class="hp-field" aria-hidden="true">
        <label for="website">Ne pas remplir</label>
        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
      </div>
      <div class="hl-composer-label">Écrire un commentaire</div>
      <input type="text" name="author_name" class="hl-composer-input" placeholder="Prénom ou pseudo" required maxlength="120" autocomplete="name">
      <input type="email" name="author_email" class="hl-composer-input" placeholder="Email (optionnel)" maxlength="255" autocomplete="email">
      <textarea name="body" class="hl-composer-textarea" placeholder="Votre message…" required maxlength="4000" rows="3"></textarea>
      <button type="submit" class="hl-btn hl-btn--primary">Publier</button>
    </form>
  </section>

  <p class="hl-back-link hl-back-link--footer"><a href="index.php">← Retour au fil</a></p>
</article>

<?php require dirname(__DIR__) . '/includes/blog-footer.php'; ?>
