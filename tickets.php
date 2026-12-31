<?php
require_once __DIR__ . '/assets/helper/helper.php';
$current_user = support_require_access();
$db = support_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        support_flash('error', 'Security token check failed.');
        header('Location: tickets', true, 303);
        exit;
    }
    $ticket_id = trim((string) ($_POST['ticket_id'] ?? ''));
    $status    = (string) ($_POST['status'] ?? '');
    $reply     = trim((string) ($_POST['reply_message'] ?? ''));

    if ($ticket_id !== '' && in_array($status, ['open', 'replied', 'closed'], true)) {
        try {
            if ($reply !== '') {
                $db->prepare('INSERT INTO support_ticket_replies (ticket_id, sender, message) VALUES (?, "admin", ?)')->execute([$ticket_id, $reply]);
                $db->prepare('UPDATE support_tickets SET reply_message = ?, status = ? WHERE ticket_id = ?')->execute([$reply, $status === 'open' ? 'replied' : $status, $ticket_id]);
            } else {
                $db->prepare('UPDATE support_tickets SET status = ? WHERE ticket_id = ?')->execute([$status, $ticket_id]);
            }
            support_flash('success', 'Ticket updated.');
        } catch (Throwable $e) {
            support_flash('error', 'Failed to update ticket.');
        }
    }
    header('Location: tickets', true, 303);
    exit;
}

$page_title = 'Support Tickets';
require __DIR__ . '/assets/php/header.php';

$all = [];
try {
    $all = $db->query('SELECT * FROM support_tickets ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $all = [];
}
$pag  = dameos_paginate_items($all, 'page', 10);
$csrf = generate_csrf_token();
?>
<div class="portal-header"><div><span class="portal-eyebrow">Support</span><h1>Support Tickets</h1></div></div>

<div class="portal-card">
    <?php if (empty($pag['items'])): ?>
        <p class="portal-sub">No support tickets found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>Ticket</th><th>User</th><th>Subject & Message</th><th>Status & Reply</th></tr></thead>
            <tbody>
                <?php foreach ($pag['items'] as $t): ?>
                <tr>
                    <td><strong><?php echo h((string) $t['ticket_id']); ?></strong><br><small><?php echo h((string) $t['created_at']); ?></small></td>
                    <td><?php echo h((string) $t['name']); ?><br><small><?php echo h((string) $t['email']); ?></small></td>
                    <td><strong><?php echo h((string) $t['subject']); ?></strong><br><small><?php echo h((string) $t['message']); ?></small></td>
                    <td>
                        <form method="post" style="display:flex;flex-direction:column;gap:6px;min-width:220px;">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>">
                            <input type="hidden" name="ticket_id" value="<?php echo h((string) $t['ticket_id']); ?>">
                            <textarea name="reply_message" rows="2" placeholder="Write reply..." style="padding:6px 8px;border-radius:8px;border:1px solid #e2e8f0;font-size:12px;"></textarea>
                            <div style="display:flex;gap:6px;">
                                <select name="status" style="padding:6px 8px;border-radius:8px;border:1px solid #e2e8f0;flex:1;">
                                    <?php foreach (['open', 'replied', 'closed'] as $st): ?>
                                        <option value="<?php echo h($st); ?>" <?php echo $t['status'] === $st ? 'selected' : ''; ?>><?php echo h(ucfirst($st)); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="portal-btn portal-btn-primary">Update</button>
                            </div>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php dameos_render_pagination($pag); ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
