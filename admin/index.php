<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

$auth = new Auth();
$auth->requireLogin();

$db = Database::getInstance();
$user = $auth->getUser();

// Dashboard stats
$total_posts = $db->count("blog_posts", "status = 'published'");
$draft_posts = $db->count("blog_posts", "status = 'draft'");
$total_messages = $db->count("contact_messages");
$new_messages = $db->count("contact_messages", "status = 'new'");
$total_cases = $db->count("case_studies", "status = 'published'");
$total_subscribers = $db->count("newsletter_subscribers", "status = 'active'");

// Recent messages
$recent_messages = $db->fetchAll(
    "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5"
);

// Recent posts
$recent_posts = $db->fetchAll(
    "SELECT bp.*, bc.name as category_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id ORDER BY bp.created_at DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stratify Admin</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/admin/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar__logo">
            <div class="admin-sidebar__logo-icon">S</div>
            <span class="admin-sidebar__logo-text">Stratify Admin</span>
        </div>
        <nav class="admin-nav">
            <div class="admin-nav__section">Main</div>
            <a href="index.php" class="admin-nav__link active">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <div class="admin-nav__section">Content</div>
            <a href="blog.php" class="admin-nav__link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                Blog Posts
            </a>
            <a href="case-studies.php" class="admin-nav__link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                Case Studies
            </a>
            <div class="admin-nav__section">Communication</div>
            <a href="messages.php" class="admin-nav__link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Messages
                <?php if ($new_messages > 0): ?>
                <span style="background:var(--color-primary);color:#fff;font-size:0.7rem;padding:2px 6px;border-radius:99px;margin-left:auto;"><?php echo $new_messages; ?></span>
                <?php endif; ?>
            </a>
            <div class="admin-nav__section">Settings</div>
            <a href="logout.php" class="admin-nav__link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </a>
        </nav>
        <div class="admin-sidebar__footer">
            <div class="admin-sidebar__user">
                <div class="admin-sidebar__user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                <div><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <div class="admin-topbar">
            <h1 class="admin-topbar__title">Dashboard</h1>
            <div class="admin-topbar__actions">
                <a href="<?php echo SITE_URL; ?>/index.php" target="_blank" class="btn btn--ghost btn--sm">View Site &rarr;</a>
            </div>
        </div>

        <div class="admin-content">
            <!-- Stats -->
            <div class="admin-stats">
                <div class="admin-stat-card">
                    <div class="admin-stat-card__label">Published Posts</div>
                    <div class="admin-stat-card__value"><?php echo $total_posts; ?></div>
                    <div class="admin-stat-card__change admin-stat-card__change--up"><?php echo $draft_posts; ?> drafts</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-card__label">Case Studies</div>
                    <div class="admin-stat-card__value"><?php echo $total_cases; ?></div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-card__label">Contact Messages</div>
                    <div class="admin-stat-card__value"><?php echo $total_messages; ?></div>
                    <div class="admin-stat-card__change admin-stat-card__change--up"><?php echo $new_messages; ?> new</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-card__label">Subscribers</div>
                    <div class="admin-stat-card__value"><?php echo $total_subscribers; ?></div>
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="admin-table-wrap" style="margin-bottom:var(--space-8);">
                <div class="admin-table-header">
                    <h3 class="admin-table-title">Recent Messages</h3>
                    <a href="messages.php" class="btn btn--ghost btn--sm">View All</a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recent_messages as $msg): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars($msg['service'] ?? '—'); ?></td>
                            <td><span class="admin-badge admin-badge--<?php echo $msg['status']; ?>"><?php echo ucfirst($msg['status']); ?></span></td>
                            <td><?php echo date('M j, Y', strtotime($msg['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_messages)): ?>
                        <tr><td colspan="5" style="text-align:center;padding:1.5rem;color:var(--color-gray-400);">No messages yet</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Posts -->
            <div class="admin-table-wrap">
                <div class="admin-table-header">
                    <h3 class="admin-table-title">Recent Posts</h3>
                    <a href="blog.php" class="btn btn--ghost btn--sm">Manage Posts</a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recent_posts as $post): ?>
                        <tr>
                            <td style="font-weight:500;max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($post['title']); ?></td>
                            <td><?php echo htmlspecialchars($post['category_name'] ?? '—'); ?></td>
                            <td><span class="admin-badge admin-badge--<?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span></td>
                            <td><?php echo number_format($post['views']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>