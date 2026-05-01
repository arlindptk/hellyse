<?php
declare(strict_types=1);

define('BLOG_REL_ROOT', '../../');
require_once dirname(__DIR__, 2) . '/includes/blog-bootstrap.php';

unset($_SESSION['blog_admin'], $_SESSION['blog_admin_user']);
header('Location: ../connexion.php');
exit;
