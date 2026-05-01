<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../../');
require_once dirname(__DIR__, 2) . '/includes/blog-bootstrap.php';

if (blog_is_admin()) {
    header('Location: index.php');
    exit;
}

header('Location: ../connexion.php');
exit;
