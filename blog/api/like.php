<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../');
require_once dirname(__DIR__, 2) . '/includes/blog-bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method']);
    exit;
}

$token = $_POST['csrf'] ?? '';
if (!blog_verify_csrf(is_string($token) ? $token : null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'csrf']);
    exit;
}

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
if ($postId < 1) {
    echo json_encode(['ok' => false, 'error' => 'post']);
    exit;
}

$vk = blog_visitor_key();
if ($vk === '' || !preg_match('/^[a-f0-9]{32}$/', $vk)) {
    echo json_encode(['ok' => false, 'error' => 'visitor']);
    exit;
}

$pdo = blog_db();

$st = $pdo->prepare('SELECT id FROM posts WHERE id = ? AND is_published = 1 LIMIT 1');
$st->execute([$postId]);
if (!$st->fetch()) {
    echo json_encode(['ok' => false, 'error' => 'post']);
    exit;
}

$st = $pdo->prepare('SELECT id FROM post_likes WHERE post_id = ? AND visitor_key = ? LIMIT 1');
$st->execute([$postId, $vk]);
$exists = (bool) $st->fetch();

if ($exists) {
    $pdo->prepare('DELETE FROM post_likes WHERE post_id = ? AND visitor_key = ?')->execute([$postId, $vk]);
    $liked = false;
} else {
    $pdo->prepare('INSERT INTO post_likes (post_id, visitor_key) VALUES (?, ?)')->execute([$postId, $vk]);
    $liked = true;
}

$st = $pdo->prepare('SELECT COUNT(*) AS c FROM post_likes WHERE post_id = ?');
$st->execute([$postId]);
$count = (int) $st->fetch()['c'];

echo json_encode(['ok' => true, 'liked' => $liked, 'count' => $count]);
