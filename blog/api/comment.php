<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../');
require_once dirname(__DIR__, 2) . '/includes/blog-bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$token = $_POST['csrf'] ?? '';
if (!blog_verify_csrf(is_string($token) ? $token : null)) {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Session expirée. Réessayez.'];
    header('Location: ' . blog_comment_redirect());
    exit;
}

if (!empty($_POST['website'])) {
    header('Location: ' . blog_comment_redirect());
    exit;
}

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$slug = isset($_POST['slug']) ? trim((string) $_POST['slug']) : '';
$name = isset($_POST['author_name']) ? trim((string) $_POST['author_name']) : '';
$email = isset($_POST['author_email']) ? trim((string) $_POST['author_email']) : '';
$body = isset($_POST['body']) ? trim((string) $_POST['body']) : '';

function blog_comment_redirect(): string
{
    $slug = isset($_POST['slug']) ? trim((string) $_POST['slug']) : '';
    if ($slug !== '') {
        return '../post.php?slug=' . rawurlencode($slug) . '#commentaires';
    }
    return '../index.php';
}

if ($postId < 1 || $name === '' || $body === '') {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Merci de remplir tous les champs obligatoires.'];
    header('Location: ' . blog_comment_redirect());
    exit;
}

if (mb_strlen($name) > 120 || mb_strlen($body) > 4000) {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Texte trop long.'];
    header('Location: ' . blog_comment_redirect());
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['blog_flash'] = ['type' => 'err', 'message' => 'Adresse email invalide.'];
    header('Location: ' . blog_comment_redirect());
    exit;
}

$pdo = blog_db();
$st = $pdo->prepare('SELECT id FROM posts WHERE id = ? AND is_published = 1 LIMIT 1');
$st->execute([$postId]);
if (!$st->fetch()) {
    header('Location: ../index.php');
    exit;
}

$st = $pdo->prepare(
    'INSERT INTO comments (post_id, author_name, author_email, body, is_approved) VALUES (?, ?, ?, ?, 1)'
);
$st->execute([
    $postId,
    $name,
    $email !== '' ? $email : null,
    $body,
]);

$_SESSION['blog_flash'] = [
    'type' => 'ok',
    'message' => 'Merci ! Votre commentaire est publié.',
];

header('Location: ' . blog_comment_redirect());
exit;
