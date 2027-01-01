<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Support - Single Central Helper, RBAC & Bootstrap
 * ============================================================ */
if (!defined('DAMEOS_PORTAL')) {
    define('DAMEOS_PORTAL', 'support');
}
if (!defined('DAMEOS_APP_ROOT')) {
    define('DAMEOS_APP_ROOT', dirname(__DIR__, 2));
}

$liveRoot    = '/home/sites/31a/f/ff536b85a5';
$centralRoot = is_file($liveRoot . '/.env') ? $liveRoot : dirname(__DIR__, 3);
$centralCfg  = $centralRoot . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'config.php';

if (is_file($centralCfg)) {
    require_once $centralCfg;
}

if (function_exists('dameos_start_session')) {
    dameos_start_session();
} elseif (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

$support_urls    = function_exists('dameos_config_get') ? (array) dameos_config_get('urls', []) : [];
$global_settings = function_exists('dameos_load_site_settings') ? dameos_load_site_settings() : [];

if (!function_exists('h')) {
    function h(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
}

function support_log(string $file, string $level, string $event, string $message, array $context = []): void
{
    if (function_exists('dameos_write_log')) {
        dameos_write_log('support-' . $file, $level, $event, $message, $context);
    }
}

function support_portal_url(string $portal, string $path = ''): string
{
    global $support_urls;
    $base  = rtrim((string) ($support_urls[$portal] ?? ''), '/');
    $clean = ltrim($path, '/');
    if ($base === '') {
        return $clean === '' ? '/' : '/' . $clean;
    }
    return $clean === '' ? $base . '/' : $base . '/' . $clean;
}

function support_current_user(): ?array
{
    if (function_exists('dameos_sso_current_user')) {
        return dameos_sso_current_user();
    }
    $uid = (string) ($_SESSION['auth_user_id'] ?? ($_SESSION['user_id'] ?? ''));
    if ($uid === '') {
        return null;
    }
    try {
        $stmt = auth_db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$uid]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return is_array($row) ? $row : null;
    } catch (Throwable $e) {
        return null;
    }
}

function support_require_access(): array
{
    $user = support_current_user();
    if ($user === null) {
        $__curr = ((function_exists('dameos_is_https') && dameos_is_https()) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/');
        header('Location: ' . support_portal_url('auth', 'login?redirect=' . rawurlencode($__curr)), true, 302);
        exit;
    }
    $role    = (string) ($user['role'] ?? 'user');
    $allowed = function_exists('dameos_rbac_can_access_portal')
        ? dameos_rbac_can_access_portal($role, 'support')
        : in_array(strtolower($role), ['admin', 'super-admin'], true);

    if (!$allowed) {
        support_log('rbac', 'warning', 'access_denied', 'Blocked unauthorized Support access.', ['user_id' => $user['id'] ?? '', 'role' => $role]);
        if (function_exists('dameos_error_page_url')) {
            header('Location: ' . dameos_error_page_url(403), true, 302);
            exit;
        }
        http_response_code(403);
        exit('403 Forbidden — You do not have permission to access Support.');
    }
    return $user;
}

function support_flash(string $type, string $message): void
{
    if (function_exists('dameos_flash_set')) {
        dameos_flash_set($type, $message);
        return;
    }
    $_SESSION['support_flash'] = ['type' => $type, 'message' => $message];
}

function support_render_flash(): string
{
    if (function_exists('dameos_render_flash_notice')) {
        return dameos_render_flash_notice();
    }
    $f = $_SESSION['support_flash'] ?? null;
    unset($_SESSION['support_flash']);
    if (!is_array($f) || empty($f['message'])) {
        return '';
    }
    return '<div class="portal-alert portal-alert-' . h((string) $f['type']) . '">' . h((string) $f['message']) . '</div>';
}

function support_count(string $table, string $where = ''): int
{
    try {
        $sql = 'SELECT COUNT(*) FROM `' . preg_replace('/[^a-zA-Z0-9_]/', '', $table) . '`' . ($where !== '' ? ' WHERE ' . $where : '');
        return (int) support_db()->query($sql)->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}
