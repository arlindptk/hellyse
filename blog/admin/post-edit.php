<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$post = null;
$images = [];
$pdo = blog_db();

if ($id > 0) {
    $st = $pdo->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
    $st->execute([$id]);
    $post = $st->fetch();
    if (!$post) {
        header('Location: index.php');
        exit;
    }
    $st = $pdo->prepare('SELECT * FROM post_images WHERE post_id = ? ORDER BY sort_order, id');
    $st->execute([$id]);
    $images = $st->fetchAll();
}

$pageTitle = ($post ? 'Modifier' : 'Nouvel') . ' article — Admin Hellyse';
$pageDescription = '';
$blogNavCurrent = '';

require dirname(__DIR__, 2) . '/includes/blog-header.php';
?>

<div class="blog-admin-wrap blog-admin-form">
  <p style="margin-bottom:1rem"><a href="index.php">← Articles</a></p>
  <h1 style="font-family:'Cormorant Garamond',serif;font-size:1.75rem;color:var(--navy);margin-bottom:1.25rem">
    <?= $post ? 'Modifier l’article' : 'Nouvel article' ?>
  </h1>

  <div class="hl-admin-editor">
    <form method="post" action="post-save.php" enctype="multipart/form-data" class="hl-admin-editor-form">
      <input type="hidden" name="csrf" value="<?= blog_h(blog_csrf_token()) ?>">
      <input type="hidden" name="post_id" value="<?= $post ? (int) $post['id'] : 0 ?>">

      <div class="blog-form-row">
        <label for="title">Titre *</label>
        <input type="text" id="title" name="title" required maxlength="255" value="<?= $post ? blog_h($post['title']) : '' ?>" data-preview-title>
      </div>

      <div class="blog-form-row">
        <label for="slug">Slug URL (optionnel, généré depuis le titre si vide)</label>
        <input type="text" id="slug" name="slug" maxlength="280" placeholder="mon-article" value="<?= $post ? blog_h($post['slug']) : '' ?>">
      </div>

      <div class="blog-form-row">
        <label for="excerpt">Chapô / description courte</label>
        <textarea id="excerpt" name="excerpt" rows="3" maxlength="2000" data-preview-excerpt><?= $post ? blog_h($post['excerpt'] ?? '') : '' ?></textarea>
      </div>

      <div class="blog-form-row">
        <label for="body">Texte de l’article</label>
        <textarea id="body" name="body" rows="12" data-preview-body><?= $post ? blog_h($post['body'] ?? '') : '' ?></textarea>
      </div>

      <div class="blog-form-row">
        <label>
          <input type="checkbox" name="is_published" value="1" <?= (!$post || (int) $post['is_published'] === 1) ? 'checked' : '' ?>>
          Publier (visible sur le blog)
        </label>
      </div>

      <?php if ($images !== []): ?>
        <p class="hl-admin-note">Images actuelles :</p>
        <div class="hl-admin-image-grid">
          <?php foreach ($images as $im): ?>
            <figure class="hl-admin-image-card">
              <img src="<?= blog_h(blog_media_src($im['image_url'])) ?>" alt="" class="hl-admin-image-thumb">
              <?php if (!empty($im['caption'])): ?>
                <figcaption class="hl-admin-image-caption"><?= blog_h($im['caption']) ?></figcaption>
              <?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
        <p class="hl-admin-subnote">Pour retirer une image, supprimez l’article ou contactez le support technique. Vous pouvez ajouter des images ci-dessous.</p>
      <?php endif; ?>

      <div class="blog-form-row">
        <label for="images">Ajouter des images (JPEG, PNG, WebP, GIF — max 5 Mo chacune)</label>
        <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-preview-images>
      </div>

      <button type="submit" class="blog-form-submit">Enregistrer</button>
    </form>

    <aside class="hl-admin-preview-wrap">
      <div class="hl-admin-preview-head">Aperçu en direct</div>
      <article class="hl-post hl-post--single hl-admin-preview">
        <div class="hl-post-header">
          <div class="hl-post-author">
            <div class="hl-post-avatar" aria-hidden="true">H</div>
            <div class="hl-post-author-meta">
              <span class="hl-post-author-name">Hellyse électrolyse</span>
              <span class="hl-post-time"><?= blog_h(date('d/m/Y à H:i')) ?> · Herstal</span>
            </div>
          </div>
          <span class="hl-post-menu" aria-hidden="true">⋯</span>
        </div>

        <div class="hl-post-body">
          <h2 class="hl-post-title" data-preview-title-out><?= $post ? blog_h($post['title']) : 'Votre titre apparaîtra ici' ?></h2>
          <p class="hl-post-text hl-post-text--lead" data-preview-excerpt-out><?= $post && !empty($post['excerpt']) ? blog_h($post['excerpt']) : 'Ajoutez un chapô pour donner envie de lire.' ?></p>
          <div class="hl-admin-preview-images" data-preview-images-out>
            <?php foreach ($images as $im): ?>
              <figure class="hl-post-figure">
                <div class="hl-post-image">
                  <img src="<?= blog_h(blog_media_src($im['image_url'])) ?>" alt="">
                </div>
                <?php if (!empty($im['caption'])): ?>
                  <figcaption class="hl-post-caption"><?= blog_h($im['caption']) ?></figcaption>
                <?php endif; ?>
              </figure>
            <?php endforeach; ?>
          </div>
          <div class="hl-post-article" data-preview-body-out><?= $post && !empty($post['body']) ? nl2br(blog_h($post['body'])) : 'Le contenu principal de votre article s’affichera ici.' ?></div>
        </div>
      </article>
    </aside>
  </div>
</div>

<script>
  (function () {
    const titleInput = document.querySelector('[data-preview-title]');
    const excerptInput = document.querySelector('[data-preview-excerpt]');
    const bodyInput = document.querySelector('[data-preview-body]');
    const imagesInput = document.querySelector('[data-preview-images]');
    const titleOut = document.querySelector('[data-preview-title-out]');
    const excerptOut = document.querySelector('[data-preview-excerpt-out]');
    const bodyOut = document.querySelector('[data-preview-body-out]');
    const imagesOut = document.querySelector('[data-preview-images-out]');

    if (!titleInput || !excerptInput || !bodyInput || !titleOut || !excerptOut || !bodyOut) {
      return;
    }

    function escapeHtml(text) {
      return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function updateTextPreview() {
      const title = titleInput.value.trim();
      const excerpt = excerptInput.value.trim();
      const body = bodyInput.value.trim();

      titleOut.textContent = title !== '' ? title : 'Votre titre apparaîtra ici';
      excerptOut.textContent = excerpt !== '' ? excerpt : 'Ajoutez un chapô pour donner envie de lire.';
      bodyOut.innerHTML = body !== '' ? escapeHtml(body).replace(/\n/g, '<br>') : 'Le contenu principal de votre article s’affichera ici.';
    }

    function updateImagePreview() {
      if (!imagesInput || !imagesOut || !imagesInput.files || imagesInput.files.length === 0) {
        return;
      }
      imagesOut.innerHTML = '';
      Array.from(imagesInput.files).forEach(function (file) {
        if (!file.type.startsWith('image/')) {
          return;
        }
        const reader = new FileReader();
        reader.onload = function (event) {
          const figure = document.createElement('figure');
          figure.className = 'hl-post-figure';
          figure.innerHTML = '<div class="hl-post-image"><img alt=""></div>';
          const img = figure.querySelector('img');
          if (img) {
            img.src = String(event.target && event.target.result ? event.target.result : '');
          }
          imagesOut.appendChild(figure);
        };
        reader.readAsDataURL(file);
      });
    }

    titleInput.addEventListener('input', updateTextPreview);
    excerptInput.addEventListener('input', updateTextPreview);
    bodyInput.addEventListener('input', updateTextPreview);
    if (imagesInput) {
      imagesInput.addEventListener('change', updateImagePreview);
    }
    updateTextPreview();
  })();
</script>

<?php require dirname(__DIR__, 2) . '/includes/blog-footer.php'; ?>
