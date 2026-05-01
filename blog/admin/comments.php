<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

$pdo = blog_db();
$comments = $pdo->query(
    'SELECT c.*, p.title AS post_title, p.slug AS post_slug
     FROM comments c
     JOIN posts p ON p.id = c.post_id
     ORDER BY c.created_at DESC
     LIMIT 100'
)->fetchAll();
$pendingCount = 0;
foreach ($comments as $item) {
    if ((int) $item['is_approved'] === 0) {
        $pendingCount++;
    }
}

$pageTitle = 'Commentaires — Admin Hellyse';
$pageDescription = '';
$blogNavCurrent = '';

require dirname(__DIR__, 2) . '/includes/blog-header.php';
?>

<div class="blog-admin-wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
    <h1 style="font-family:'Cormorant Garamond',serif;font-size:1.75rem;color:var(--navy)">Commentaires</h1>
    <a href="index.php" class="blog-form-submit" style="display:inline-block;text-decoration:none;background:var(--mid)">← Articles</a>
  </div>

  <p class="hl-comments-hint" style="margin-bottom:1rem">
    Les nouveaux commentaires sont publiés automatiquement.
    <?php if ($pendingCount > 0): ?>
      <?= $pendingCount ?> commentaire<?= $pendingCount > 1 ? 's' : '' ?> ancien<?= $pendingCount > 1 ? 's' : '' ?> reste<?= $pendingCount > 1 ? 'nt' : '' ?> en attente.
    <?php endif; ?>
  </p>

  <?php if ($comments === []): ?>
    <p class="blog-empty">Aucun commentaire pour le moment.</p>
  <?php else: ?>
    <?php foreach ($comments as $c): ?>
      <div class="blog-form" style="margin-bottom:1.25rem">
        <p style="font-size:0.78rem;color:var(--mid);margin-bottom:0.5rem">
          Sur : <strong><?= blog_h($c['post_title']) ?></strong>
          — <a href="../post.php?slug=<?= blog_h(rawurlencode($c['post_slug'])) ?>" target="_blank" rel="noopener">Voir l’article</a>
        </p>
        <p><strong><?= blog_h($c['author_name']) ?></strong>
          <?php if (!empty($c['author_email'])): ?>
            &lt;<?= blog_h($c['author_email']) ?>&gt;
          <?php endif; ?>
          <span style="color:var(--light-text);font-size:0.8rem"> — <?= blog_h(date('d/m/Y H:i', strtotime((string) $c['created_at']))) ?></span>
        </p>
        <p style="margin:0.75rem 0;white-space:pre-wrap"><?= blog_h($c['body']) ?></p>
        <div style="margin-bottom:0.6rem">
          <span class="blog-flash <?= (int) $c['is_approved'] === 1 ? 'ok' : 'err' ?>" style="display:inline-block;margin:0;padding:0.35rem 0.55rem">
            <?= (int) $c['is_approved'] === 1 ? 'Publié' : 'En attente' ?>
          </span>
        </div>
        <?php if ((int) $c['is_approved'] === 0): ?>
          <form method="post" action="comment-action.php" style="display:inline">
            <input type="hidden" name="csrf" value="<?= blog_h(blog_csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <input type="hidden" name="action" value="approve">
            <button type="submit" class="blog-form-submit" style="margin-right:0.5rem">Publier</button>
          </form>
        <?php endif; ?>
        <form method="post" action="comment-action.php" style="display:inline" onsubmit="return confirm('Supprimer ce commentaire ?');">
          <input type="hidden" name="csrf" value="<?= blog_h(blog_csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
          <input type="hidden" name="action" value="delete">
          <button type="submit" class="blog-form-submit" style="background:var(--light-text)">Supprimer</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require dirname(__DIR__, 2) . '/includes/blog-footer.php'; ?>
