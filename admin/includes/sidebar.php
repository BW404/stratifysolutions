<?php
require_once __DIR__ . '/../../includes/auth.php';
$auth = new Auth();
if (!$auth->isLoggedIn()) { header('Location: ../login.php'); exit; }
$user = $auth->getUser();
$db = Database::getInstance();
$new_messages = $db->count("contact_messages", "status = 'new'");
$current_admin_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="admin-sidebar">
    <div class="admin-sidebar__logo">
        <div class="admin-sidebar__logo-icon">S</div>
        <span class="admin-sidebar__logo-text">Stratify Admin</span>
    </div>
    <nav class="admin-nav">
        <div class="admin-nav__section">Main</div>
        <a href="index.php" class="admin-nav__link <?php echo $current_admin_page === 'index' ? 'active' : ''; ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <div class="admin-nav__section">Content</div>
        <a href="blog.php" class="admin-nav__link <?php echo $current_admin_page === 'blog' ? 'active' : ''; ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            Blog Posts
        </a>
        <a href="case-studies.php" class="admin-nav__link <?php echo $current_admin_page === 'case-studies' ? 'active' : ''; ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            Case Studies
        </a>
        <div class="admin-nav__section">Communication</div>
        <a href="messages.php" class="admin-nav__link <?php echo $current_admin_page === 'messages' ? 'active' : ''; ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            Messages
            <?php if ($new_messages > 0): ?>
            <span style="background:var(--color-primary);color:#fff;font-size:0.7rem;padding:2px 6px;border-radius:99px;margin-left:auto;"><?php echo $new_messages; ?></span>
            <?php endif; ?>
        </a>
        <div class="admin-nav__section">System</div>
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