<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: comments.php');
    exit;
}

$token = $_POST['csrf'] ?? '';
if (!blog_verify_csrf(is_string($token) ? $token : null)) {
    header('Location: comments.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$action = $_POST['action'] ?? '';
if ($id < 1 || !in_array($action, ['approve', 'delete'], true)) {
    header('Location: comments.php');
    exit;
}

$pdo = blog_db();
if ($action === 'approve') {
    $pdo->prepare('UPDATE comments SET is_approved = 1 WHERE id = ?')->execute([$id]);
} else {
    $pdo->prepare('DELETE FROM comments WHERE id = ?')->execute([$id]);
}

header('Location: comments.php');
exit;
