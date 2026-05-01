<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['csrf'] ?? '';
if (!blog_verify_csrf(is_string($token) ? $token : null)) {
    header('Location: index.php');
    exit;
}

$title = trim((string) ($_POST['title'] ?? ''));
if ($title === '') {
    header('Location: post-edit.php');
    exit;
}

$slugInput = trim((string) ($_POST['slug'] ?? ''));
$excerpt = trim((string) ($_POST['excerpt'] ?? ''));
$body = trim((string) ($_POST['body'] ?? ''));
$isPublished = !empty($_POST['is_published']) ? 1 : 0;

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;

$pdo = blog_db();

$baseSlug = $slugInput !== '' ? blog_slugify($slugInput) : blog_slugify($title);
$slug = blog_unique_slug($pdo, $baseSlug, $postId > 0 ? $postId : null);

if ($postId > 0) {
    $st = $pdo->prepare('SELECT id, published_at FROM posts WHERE id = ? LIMIT 1');
    $st->execute([$postId]);
    $row = $st->fetch();
    if (!$row) {
        header('Location: index.php');
        exit;
    }

    $publishedAt = $row['published_at'];
    if ($isPublished === 1 && empty($publishedAt)) {
        $publishedAt = date('Y-m-d H:i:s');
    }

    $st = $pdo->prepare(
        'UPDATE posts SET title = ?, slug = ?, excerpt = ?, body = ?, is_published = ?, published_at = ? WHERE id = ?'
    );
    $st->execute([$title, $slug, $excerpt ?: null, $body ?: null, $isPublished, $publishedAt, $postId]);
    $id = $postId;
} else {
    $publishedAt = $isPublished === 1 ? date('Y-m-d H:i:s') : null;
    $st = $pdo->prepare(
        'INSERT INTO posts (title, slug, excerpt, body, is_published, published_at) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $st->execute([$title, $slug, $excerpt ?: null, $body ?: null, $isPublished, $publishedAt]);
    $id = (int) $pdo->lastInsertId();
}

$destDir = blog_upload_dir($id);

if (!empty($_FILES['images']) && is_array($_FILES['images']['name'])) {
    $stMax = $pdo->prepare('SELECT COALESCE(MAX(sort_order), -1) + 1 AS n FROM post_images WHERE post_id = ?');
    $stMax->execute([$id]);
    $sortOrder = (int) $stMax->fetch()['n'];

    $count = count($_FILES['images']['name']);
    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name'     => $_FILES['images']['name'][$i],
            'type'     => $_FILES['images']['type'][$i],
            'tmp_name' => $_FILES['images']['tmp_name'][$i],
            'error'    => $_FILES['images']['error'][$i],
            'size'     => $_FILES['images']['size'][$i],
        ];
        $saved = blog_save_uploaded_image($file, $destDir);
        if ($saved === null) {
            continue;
        }
        $rel = blog_upload_relative($id, $saved);
        $ins = $pdo->prepare(
            'INSERT INTO post_images (post_id, image_url, alt_text, caption, sort_order) VALUES (?, ?, ?, ?, ?)'
        );
        $ins->execute([$id, $rel, $title, null, $sortOrder]);
        $sortOrder++;
    }
}

header('Location: post-edit.php?id=' . $id);
exit;
