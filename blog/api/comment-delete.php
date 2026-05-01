<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../');
require_once dirname(__DIR__, 2) . '/includes/blog-bootstrap.php';

function blog_comment_delete_redirect(): string
{
    $slug = isset($_POST['slug']) ? trim((string) $_POST['slug']) : '';
    if ($slug !== '') {
        return '../post.php?slug=' . rawurlencode($slug) . '#commentaires';
    }
    return '../index.php';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!blog_is_admin()) {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Action réservée à l’administration.'];
    header('Location: ' . blog_comment_delete_redirect());
    exit;
}

$token = $_POST['csrf'] ?? '';
if (!blog_verify_csrf(is_string($token) ? $token : null)) {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Session expirée. Réessayez.'];
    header('Location: ' . blog_comment_delete_redirect());
    exit;
}

$commentId = isset($_POST['comment_id']) ? (int) $_POST['comment_id'] : 0;
if ($commentId < 1) {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Commentaire introuvable.'];
    header('Location: ' . blog_comment_delete_redirect());
    exit;
}

$pdo = blog_db();
$st = $pdo->prepare('DELETE FROM comments WHERE id = ?');
$st->execute([$commentId]);

$_SESSION['blog_flash'] = ['type' => 'ok', 'message' => 'Commentaire supprimé.'];
header('Location: ' . blog_comment_delete_redirect());
exit;
