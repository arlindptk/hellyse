<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../');
require_once dirname(__DIR__) . '/includes/blog-bootstrap.php';

$pageTitle = 'Blog — Hellyse électrolyse';
$pageDescription = 'Conseils et actualités sur l’épilation définitive par électrolyse à Herstal.';
$blogNavCurrent = 'blog';
$blogPage = 'feed';

$pdo = blog_db();
$sql = <<<SQL
SELECT p.*,
  (SELECT image_url FROM post_images WHERE post_id = p.id ORDER BY sort_order ASC, id ASC LIMIT 1) AS cover_url,
  (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) AS like_count,
  (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND is_approved = 1) AS comment_count
FROM posts p
WHERE p.is_published = 1
ORDER BY IFNULL(p.published_at, p.created_at) DESC, p.id DESC
SQL;
$posts = $pdo->query($sql)->fetchAll();
$blogSidebarPostCount = count($posts);

require dirname(__DIR__) . '/includes/blog-header.php';
?>

<header class="hl-feed-header">
  <h1 class="hl-feed-title">Fil d’actualité</h1>
  <p class="hl-feed-subtitle">Publications du salon Hellyse — réagissez en toute liberté, sans inscription.</p>
</header>

<?php if ($posts === []): ?>
  <div class="hl-post hl-post--empty">
    <p class="hl-empty-msg">Aucune publication pour le moment. Revenez bientôt.</p>
    <?php if (blog_is_admin()): ?>
      <a href="admin/post-edit.php" class="hl-btn hl-btn--primary">Créer la première publication</a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="hl-post-stream" id="hl-post-stream">
    <?php foreach ($posts as $post): ?>
      <?php
        $dt = $post['published_at'] ?? $post['created_at'];
        $ts = $dt ? strtotime((string) $dt) : false;
        $dateStr = $ts ? date('j', $ts) . ' ' . [
            1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
            7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
        ][(int) date('n', $ts)] . ' · ' . date('H\hi', $ts) : '';
        $likes = (int) $post['like_count'];
        $coms = (int) $post['comment_count'];
        $rawBlob = $post['title'] . ' ' . ($post['excerpt'] ?? '') . ' ' . ($post['body'] ?? '');
        $searchBlob = function_exists('mb_strtolower') ? mb_strtolower($rawBlob, 'UTF-8') : strtolower($rawBlob);
      ?>
      <article class="hl-post hl-post--preview" data-search-text="<?= blog_h($searchBlob) ?>">
        <a class="hl-post-hit" href="post.php?slug=<?= blog_h(rawurlencode($post['slug'])) ?>" tabindex="-1" aria-hidden="true"></a>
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
          <h2 class="hl-post-title"><?= blog_h($post['title']) ?></h2>
          <?php if (!empty($post['excerpt'])): ?>
            <p class="hl-post-text"><?= blog_h($post['excerpt']) ?></p>
          <?php endif; ?>
          <?php if (!empty($post['cover_url'])): ?>
            <div class="hl-post-image">
              <img src="<?= blog_h(blog_media_src($post['cover_url'])) ?>" alt="" loading="lazy">
            </div>
          <?php endif; ?>
        </div>
        <div class="hl-post-stats">
          <span class="hl-stat"><span aria-hidden="true">👍</span> <span class="hl-stat-num"><?= $likes ?></span> j’aime</span>
          <span class="hl-stat"><span aria-hidden="true">💬</span> <span class="hl-stat-num"><?= $coms ?></span> commentaire<?= $coms !== 1 ? 's' : '' ?></span>
        </div>
        <div class="hl-post-actions">
          <span class="hl-action-btn"><span class="hl-action-ico">👍</span> J’aime</span>
          <span class="hl-action-btn"><span class="hl-action-ico">💬</span> Commenter</span>
          <span class="hl-action-btn"><span class="hl-action-ico">↗️</span> Partager</span>
          <span class="hl-action-btn"><span class="hl-action-ico">📅</span> RDV</span>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if (blog_is_admin()): ?>
    <p class="hl-admin-foot"><a href="admin/index.php">Administration du blog</a></p>
  <?php endif; ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/blog-footer.php'; ?>
