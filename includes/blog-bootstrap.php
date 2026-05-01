<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$config = require dirname(__DIR__) . '/config/blog.php';

require_once __DIR__ . '/blog-db.php';
require_once __DIR__ . '/blog-functions.php';

blog_ensure_visitor_cookie();

if (empty($_SESSION['blog_csrf'])) {
    $_SESSION['blog_csrf'] = bin2hex(random_bytes(32));
}
