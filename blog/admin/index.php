<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

$pageTitle = 'Articles — Admin blog Hellyse';
$pageDescription = '';
$blogNavCurrent = '';
$pdo = blog_db();
$posts = $pdo->query('SELECT * FROM posts ORDER BY IFNULL(published_at, created_at) DESC, id DESC')->fetchAll();
$totalPosts = count($posts);
$publishedPosts = 0;
$draftPosts = 0;
foreach ($posts as $item) {
    if ((int) $item['is_published'] === 1) {
        $publishedPosts++;
    } else {
        $draftPosts++;
    }
}
$totalComments = (int) $pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn();
$pendingComments = (int) $pdo->query('SELECT COUNT(*) FROM comments WHERE is_approved = 0')->fetchColumn();

require dirname(__DIR__, 2) . '/includes/blog-header.php';
?>

<div class="blog-admin-wrap">
  <div class="hl-admin-header">
    <div>
      <h1 class="hl-admin-title">Gestion des articles</h1>
      <p class="hl-admin-subtitle">
        Créez, modifiez et publiez vos articles. Cliquez sur "Modifier" pour ouvrir l’éditeur avec aperçu en direct.
      </p>
    </div>
    <div class="hl-admin-top-actions">
      <a href="comments.php" class="blog-form-submit hl-admin-btn hl-admin-btn--mid">Gérer les commentaires</a>
      <a href="post-edit.php" class="blog-form-submit hl-admin-btn">+ Nouvel article</a>
      <a href="logout.php" class="blog-form-submit hl-admin-btn hl-admin-btn--muted">Déconnexion</a>
    </div>
  </div>

  <div class="hl-admin-stats">
    <div class="hl-admin-stat-card">
      <div class="hl-admin-stat-label">Articles</div>
      <div class="hl-admin-stat-value"><?= $totalPosts ?></div>
      <div class="hl-admin-stat-note"><?= $publishedPosts ?> publiés · <?= $draftPosts ?> brouillons</div>
    </div>
    <div class="hl-admin-stat-card">
      <div class="hl-admin-stat-label">Commentaires</div>
      <div class="hl-admin-stat-value"><?= $totalComments ?></div>
      <div class="hl-admin-stat-note"><?= $pendingComments ?> en attente</div>
    </div>
  </div>

  <div class="hl-admin-table-wrap">
  <table class="blog-admin-table">
    <thead>
      <tr>
        <th>Article</th>
        <th>URL</th>
        <th>Statut</th>
        <th>Date de publication</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($posts as $p): ?>
        <tr>
          <td>
            <strong style="color:var(--hl-text)"><?= blog_h($p['title']) ?></strong>
          </td>
          <td>
            <a href="../post.php?slug=<?= blog_h(rawurlencode($p['slug'])) ?>" target="_blank" rel="noopener" class="hl-admin-link-code">
              /blog/post.php?slug=<?= blog_h($p['slug']) ?>
            </a>
          </td>
          <td>
            <span class="hl-admin-status <?= (int) $p['is_published'] === 1 ? 'is-published' : 'is-draft' ?>">
              <?= (int) $p['is_published'] === 1 ? 'Publié' : 'Brouillon' ?>
            </span>
          </td>
          <td><?= blog_h($p['published_at'] ? date('d/m/Y H:i', strtotime((string) $p['published_at'])) : 'Non publié') ?></td>
          <td class="blog-admin-actions">
            <a href="post-edit.php?id=<?= (int) $p['id'] ?>">Modifier</a>
            <a href="../post.php?slug=<?= blog_h(rawurlencode($p['slug'])) ?>" target="_blank" rel="noopener">Voir</a>
            <a href="post-delete.php?id=<?= (int) $p['id'] ?>&csrf=<?= blog_h(blog_csrf_token()) ?>" onclick="return confirm('Supprimer cet article et ses images ?');">Supprimer</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>

  <?php if ($posts === []): ?>
    <p class="blog-empty">Aucun article. <a href="post-edit.php">Créer votre premier article</a></p>
  <?php endif; ?>
</div>

<?php require dirname(__DIR__, 2) . '/includes/blog-footer.php'; ?>
