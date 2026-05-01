<?php
declare(strict_types=1);

function blog_config(): array
{
    static $cfg;
    if ($cfg === null) {
        $cfg = require dirname(__DIR__) . '/config/blog.php';
    }
    return $cfg;
}

function blog_is_admin(): bool
{
    return !empty($_SESSION['blog_admin']);
}

/** Vérifie identifiant + mot de passe rédacteur (config/blog.php). */
function blog_admin_credentials_ok(?string $username, ?string $password): bool
{
    if (!is_string($username) || !is_string($password)) {
        return false;
    }
    $c = blog_config();
    $u = (string) ($c['admin_username'] ?? 'admin');
    $p = (string) ($c['admin_password'] ?? '');
    return hash_equals($u, $username) && hash_equals($p, $password);
}

function blog_ensure_visitor_cookie(): void
{
    if (!empty($_COOKIE['hellyse_vid']) && preg_match('/^[a-f0-9]{32}$/', $_COOKIE['hellyse_vid'])) {
        return;
    }
    $key = bin2hex(random_bytes(16));
    setcookie('hellyse_vid', $key, [
        'expires'  => time() + 365 * 86400,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['hellyse_vid'] = $key;
}

function blog_visitor_key(): string
{
    return $_COOKIE['hellyse_vid'] ?? '';
}

function blog_csrf_token(): string
{
    return $_SESSION['blog_csrf'] ?? '';
}

function blog_verify_csrf(?string $token): bool
{
    return is_string($token) && hash_equals(blog_csrf_token(), $token);
}

function blog_slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = strtolower((string) $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'article';
}

function blog_unique_slug(PDO $pdo, string $base, ?int $exceptId = null): string
{
    $slug = $base;
    $n = 2;
    while (true) {
        $sql = 'SELECT id FROM posts WHERE slug = ?';
        $params = [$slug];
        if ($exceptId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $exceptId;
        }
        $st = $pdo->prepare($sql);
        $st->execute($params);
        if (!$st->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $n;
        $n++;
    }
}

function blog_h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function blog_initial(string $name): string
{
    $name = trim($name);
    if ($name === '') {
        return '?';
    }
    if (function_exists('mb_substr')) {
        return mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return strtoupper(substr($name, 0, 1));
}

function blog_upload_dir(int $postId): string
{
    return blog_config()['root_path'] . '/uploads/blog/' . $postId;
}

/** Chemin relatif stocké en base (depuis la racine du site) */
function blog_upload_relative(int $postId, string $filename): string
{
    return 'uploads/blog/' . $postId . '/' . $filename;
}

/** URL affichée dans le navigateur (préfixe selon la page courante) */
function blog_media_src(string $dbPath): string
{
    $prefix = defined('BLOG_REL_ROOT') ? BLOG_REL_ROOT : '../';
    return $prefix . ltrim($dbPath, '/');
}

function blog_asset_url(string $path): string
{
    $base = blog_config()['base_url'];
    $path = ltrim($path, '/');
    return ($base !== '' ? rtrim($base, '/') . '/' : '') . $path;
}

function blog_home_url(): string
{
    $prefix = defined('BLOG_REL_ROOT') ? BLOG_REL_ROOT : '../';
    return $prefix . 'index.html';
}

function blog_rrmdir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    foreach (scandir($dir) ?: [] as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        is_dir($path) ? blog_rrmdir($path) : @unlink($path);
    }
    @rmdir($dir);
}

/**
 * @return string|null nom de fichier sauvegardé ou null
 */
function blog_save_uploaded_image(array $file, string $destDir): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $tmp = $file['tmp_name'] ?? '';
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    $map = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    if (!isset($map[$mime])) {
        return null;
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return null;
    }
    $name = bin2hex(random_bytes(8)) . '.' . $map[$mime];
    if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
        return null;
    }
    $path = $destDir . DIRECTORY_SEPARATOR . $name;
    if (!move_uploaded_file($tmp, $path)) {
        return null;
    }
    return $name;
}
