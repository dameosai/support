<?php
$page_title = 'Dashboard';
require __DIR__ . '/assets/php/header.php';

$recent = [];
try {
    $recent = support_db()->query('SELECT id, ticket_id, name, email, subject, status, created_at FROM support_tickets ORDER BY id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $recent = [];
}
?>
<div class="portal-header">
    <div>
        <span class="portal-eyebrow">Support & Helpdesk</span>
        <h1>Support Dashboard</h1>
        <p class="portal-sub">Live tickets, replies, inquiries, and sent email logs.</p>
    </div>
    <a href="tickets" class="portal-btn portal-btn-primary">Manage Tickets</a>
</div>

<div class="portal-stats">
    <div class="portal-stat-card"><div class="portal-stat-label">Open Tickets</div><div class="portal-stat-value"><?php echo number_format(support_count('support_tickets', "status = 'open'")); ?></div></div>
    <div class="portal-stat-card"><div class="portal-stat-label">Total Tickets</div><div class="portal-stat-value"><?php echo number_format(support_count('support_tickets')); ?></div></div>
    <div class="portal-stat-card"><div class="portal-stat-label">Contact Inquiries</div><div class="portal-stat-value"><?php echo number_format(support_count('messages')); ?></div></div>
    <div class="portal-stat-card"><div class="portal-stat-label">Sent Emails</div><div class="portal-stat-value"><?php echo number_format(support_count('sent_emails')); ?></div></div>
</div>

<div class="portal-card">
    <h2>Recent Support Tickets</h2>
    <?php if (empty($recent)): ?>
        <p class="portal-sub">No support tickets found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>Ticket ID</th><th>Requester</th><th>Subject</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
                <?php foreach ($recent as $t): ?>
                <tr>
                    <td><strong><?php echo h((string) $t['ticket_id']); ?></strong></td>
                    <td><?php echo h((string) $t['name']); ?><br><small><?php echo h((string) $t['email']); ?></small></td>
                    <td><?php echo h((string) $t['subject']); ?></td>
                    <td><span class="portal-badge"><?php echo h((string) $t['status']); ?></span></td>
                    <td><?php echo h((string) $t['created_at']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
