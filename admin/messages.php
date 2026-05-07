<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

$auth = new Auth();
$auth->requireLogin();

$db = Database::getInstance();
$user = $auth->getUser();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = intval($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id && in_array($action, ['read', 'replied', 'archived'])) {
        $db->update('contact_messages', ['status' => $action], 'id = ?', [$id]);
    }
    if ($id && $action === 'delete') {
        $db->delete('contact_messages', 'id = ?', [$id]);
    }
    header('Location: messages.php');
    exit;
}

$filter = $_GET['status'] ?? 'all';
$where = '1=1';
$params = [];

if ($filter !== 'all' && in_array($filter, ['new', 'read', 'replied', 'archived'])) {
    $where = 'status = ?';
    $params[] = $filter;
}

$messages = $db->fetchAll(
    "SELECT * FROM contact_messages WHERE {$where} ORDER BY created_at DESC",
    $params
);

$total = $db->count("contact_messages");
$new_count = $db->count("contact_messages", "status = 'new'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Stratify Admin</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/admin/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar (shared) -->
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-topbar">
            <h1 class="admin-topbar__title">Contact Messages</h1>
            <div class="admin-topbar__actions">
                <span style="font-size:0.85rem;color:var(--color-gray-500);"><?php echo $new_count; ?> new</span>
            </div>
        </div>

        <div class="admin-content">
            <!-- Filter -->
            <div class="case-filters" style="margin-bottom:var(--space-6);">
                <a href="?status=all" class="case-filter <?php echo $filter === 'all' ? 'active' : ''; ?>">All (<?php echo $total; ?>)</a>
                <a href="?status=new" class="case-filter <?php echo $filter === 'new' ? 'active' : ''; ?>">New</a>
                <a href="?status=read" class="case-filter <?php echo $filter === 'read' ? 'active' : ''; ?>">Read</a>
                <a href="?status=replied" class="case-filter <?php echo $filter === 'replied' ? 'active' : ''; ?>">Replied</a>
                <a href="?status=archived" class="case-filter <?php echo $filter === 'archived' ? 'active' : ''; ?>">Archived</a>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td style="font-weight:500;"><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars($msg['company'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($msg['service'] ?? '—'); ?></td>
                            <td><span class="admin-badge admin-badge--<?php echo $msg['status']; ?>"><?php echo ucfirst($msg['status']); ?></span></td>
                            <td><?php echo date('M j, Y', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <form method="POST" style="display:inline-flex;gap:4px;">
                                    <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                    <?php if ($msg['status'] === 'new'): ?>
                                    <button name="action" value="read" class="btn btn--ghost btn--sm" style="font-size:0.7rem;">Mark Read</button>
                                    <?php endif; ?>
                                    <button name="action" value="replied" class="btn btn--ghost btn--sm" style="font-size:0.7rem;">Replied</button>
                                    <button name="action" value="delete" class="btn btn--ghost btn--sm" style="font-size:0.7rem;color:var(--color-error);" onclick="return confirm('Delete this message?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($messages)): ?>
                        <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--color-gray-400);">No messages found</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>