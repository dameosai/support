<?php
$page_title = 'Sent Emails';
require __DIR__ . '/assets/php/header.php';

$all = [];
try {
    $all = support_db()->query('SELECT * FROM sent_emails ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $all = [];
}
$pag = dameos_paginate_items($all, 'page', 10);
?>
<div class="portal-header"><div><span class="portal-eyebrow">Support</span><h1>Sent Emails Log</h1></div></div>

<div class="portal-card">
    <?php if (empty($pag['items'])): ?>
        <p class="portal-sub">No sent emails recorded yet.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>From</th><th>To</th><th>Subject</th><th>Status</th><th>Sent At</th></tr></thead>
            <tbody>
                <?php foreach ($pag['items'] as $e): ?>
                <tr>
                    <td><?php echo h((string) $e['from_email']); ?></td>
                    <td><?php echo h((string) $e['to_email']); ?></td>
                    <td><strong><?php echo h((string) $e['subject']); ?></strong></td>
                    <td><span class="portal-badge"><?php echo h((string) ($e['status'] ?? 'success')); ?></span></td>
                    <td><?php echo h((string) $e['created_at']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php dameos_render_pagination($pag); ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
