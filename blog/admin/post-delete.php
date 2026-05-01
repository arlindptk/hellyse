<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$token = $_GET['csrf'] ?? '';
if ($id < 1 || !blog_verify_csrf(is_string($token) ? $token : null)) {
    header('Location: index.php');
    exit;
}

$pdo = blog_db();
$pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);

$dir = blog_upload_dir($id);
blog_rrmdir($dir);

header('Location: index.php');
exit;
