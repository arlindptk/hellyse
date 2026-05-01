<?php
declare(strict_types=1);
$prefix = defined('BLOG_REL_ROOT') ? BLOG_REL_ROOT : '../';
$blogLayoutFull = $blogLayoutFull ?? false;
if (!$blogLayoutFull && str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/blog/admin/')) {
    $blogLayoutFull = true;
}
?>
<?php if (empty($blogLayoutFull)): ?>
    </div>
    <?php require __DIR__ . '/blog-sidebar-right.php'; ?>
  </div>
<?php endif; ?>
</main>
<footer class="blog-footer">
  <p>© <?= date('Y') ?> Hellyse électrolyse · Herstal</p>
  <p><a href="<?= blog_h($prefix) ?>index.html#contact">Prendre rendez-vous</a> · <a href="<?= blog_h($prefix) ?>blog/index.php">Fil du blog</a></p>
</footer>
<script src="<?= blog_h($prefix) ?>assets/js/blog.js" defer></script>
</body>
</html>
