<?php
require_once dirname(__DIR__) . '/helper/helper.php';
$current_user = support_require_access();
$current_page = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index'), '.php');
$site_name    = (string) ($global_settings['site_name'] ?? 'Dameosai');
support_log($current_page, 'info', 'page_view', 'Support page rendered.', ['user_id' => $current_user['id'] ?? '']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? h($page_title) . ' - ' : ''; ?><?php echo h($site_name); ?> Support</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/support.css?v=<?php echo (int) @filemtime(DAMEOS_APP_ROOT . '/assets/css/support.css'); ?>">
</head>
<body>
<div class="portal-shell">
    <aside class="portal-sidebar" aria-label="Support Navigation">
        <a href="index" class="portal-brand">
            <span class="portal-brand-badge">S</span>
            <span>Dameosai Support</span>
        </a>
        <nav class="portal-nav">
            <span class="portal-nav-label">Support Desk</span>
            <a href="index" class="<?php echo $current_page === 'index' ? 'is-active' : ''; ?>">Dashboard</a>
            <a href="tickets" class="<?php echo $current_page === 'tickets' ? 'is-active' : ''; ?>">Support Tickets</a>
            <a href="messages" class="<?php echo $current_page === 'messages' ? 'is-active' : ''; ?>">Contact Inquiries</a>
            <a href="emails" class="<?php echo $current_page === 'emails' ? 'is-active' : ''; ?>">Sent Emails</a>
        </nav>
        <div class="portal-sidebar-footer">
            <a href="<?php echo h(support_portal_url('admin', 'index')); ?>" class="portal-btn portal-btn-outline">Admin Hub</a>
            <a href="<?php echo h(support_portal_url('auth', 'login?logout=1')); ?>" class="portal-btn portal-btn-danger">Sign Out</a>
        </div>
    </aside>
    <div class="portal-main">
        <header class="portal-topbar">
            <span class="portal-topbar-title">Support Portal</span>
            <div class="portal-user-chip">
                <span><?php echo h((string) ($current_user['name'] ?? 'User')); ?></span>
                <span class="portal-role-pill"><?php echo h((string) ($current_user['role'] ?? 'user')); ?></span>
            </div>
        </header>
        <main class="portal-content">
            <?php echo support_render_flash(); ?>
