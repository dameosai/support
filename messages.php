<?php
require_once __DIR__ . '/assets/helper/helper.php';
$current_user = support_require_access();
$db = support_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        support_flash('error', 'Security token check failed.');
        header('Location: messages', true, 303);
        exit;
    }
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $db->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
            support_flash('success', 'Inquiry deleted.');
        } catch (Throwable $e) {
            support_flash('error', 'Failed to delete inquiry.');
        }
    }
    header('Location: messages', true, 303);
    exit;
}

$page_title = 'Contact Inquiries';
require __DIR__ . '/assets/php/header.php';

$all = [];
try {
    $all = $db->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $all = [];
}
$pag  = dameos_paginate_items($all, 'page', 10);
$csrf = generate_csrf_token();
?>
<div class="portal-header"><div><span class="portal-eyebrow">Support</span><h1>Contact Inquiries</h1></div></div>

<div class="portal-card">
    <?php if (empty($pag['items'])): ?>
        <p class="portal-sub">No contact inquiries found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>Sender</th><th>Subject & Message</th><th>Received</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($pag['items'] as $m): ?>
                <tr>
                    <td><strong><?php echo h((string) $m['name']); ?></strong><br><small><?php echo h((string) $m['email']); ?></small></td>
                    <td><strong><?php echo h((string) $m['subject']); ?></strong><br><small><?php echo h((string) $m['message']); ?></small></td>
                    <td><?php echo h((string) $m['created_at']); ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this inquiry?');">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>">
                            <input type="hidden" name="id" value="<?php echo (int) $m['id']; ?>">
                            <button type="submit" class="portal-btn portal-btn-danger">Delete</button>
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
