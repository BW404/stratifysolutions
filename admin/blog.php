<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

$auth = new Auth();
$auth->requireLogin();
$db = Database::getInstance();
$user = $auth->getUser();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['form_action'] ?? '';
    $id = intval($_POST['id'] ?? 0);

    if ($action === 'delete' && $id) {
        $db->delete('blog_posts', 'id = ?', [$id]);
        header('Location: blog.php?msg=deleted');
        exit;
    }

    if ($action === 'save') {
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'excerpt' => trim($_POST['excerpt'] ?? ''),
            'content' => trim($_POST['content'] ?? ''),
            'category_id' => intval($_POST['category_id'] ?? 0) ?: null,
            'status' => in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft',
            'is_featured' => intval($_POST['is_featured'] ?? 0),
            'meta_title' => trim($_POST['meta_title'] ?? ''),
            'meta_description' => trim($_POST['meta_description'] ?? ''),
        ];

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($id) {
            $db->update('blog_posts', $data, 'id = ?', [$id]);
            header('Location: blog.php?msg=updated');
        } else {
            $data['author_id'] = $user['id'];
            $db->insert('blog_posts', $data);
            header('Location: blog.php?msg=created');
        }
        exit;
    }
}

$edit_post = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_post = $db->fetch("SELECT * FROM blog_posts WHERE id = ?", [$edit_id]);
}

$posts = $db->fetchAll(
    "SELECT bp.*, bc.name as category_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id ORDER BY bp.created_at DESC"
);
$categories = $db->fetchAll("SELECT * FROM blog_categories ORDER BY name");
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Posts - Stratify Admin</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/admin/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-topbar">
            <h1 class="admin-topbar__title">Blog Posts</h1>
            <div class="admin-topbar__actions">
                <a href="?edit=0" class="btn btn--primary btn--sm">+ New Post</a>
            </div>
        </div>

        <div class="admin-content">
            <?php if ($msg === 'created'): ?><div class="form-success" style="margin-bottom:1rem;">Post created successfully.</div><?php endif; ?>
            <?php if ($msg === 'updated'): ?><div class="form-success" style="margin-bottom:1rem;">Post updated successfully.</div><?php endif; ?>
            <?php if ($msg === 'deleted'): ?><div class="form-success" style="margin-bottom:1rem;">Post deleted.</div><?php endif; ?>

            <?php if ($edit_post !== null || isset($_GET['edit'])): ?>
            <!-- Edit Form -->
            <div class="admin-form" style="margin-bottom:2rem;">
                <h2 class="admin-form__title"><?php echo $edit_post ? 'Edit Post' : 'New Post'; ?></h2>
                <form method="POST" action="">
                    <input type="hidden" name="form_action" value="save">
                    <input type="hidden" name="id" value="<?php echo $edit_post['id'] ?? 0; ?>">

                    <div class="form-group">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-input" value="<?php echo htmlspecialchars($edit_post['title'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-input" value="<?php echo htmlspecialchars($edit_post['slug'] ?? ''); ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">None</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_post['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft" <?php echo ($edit_post['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($edit_post['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-textarea" rows="3"><?php echo htmlspecialchars($edit_post['excerpt'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Content (HTML)</label>
                        <textarea name="content" class="form-textarea" rows="12" required><?php echo htmlspecialchars($edit_post['content'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <input type="checkbox" name="is_featured" value="1" <?php echo ($edit_post['is_featured'] ?? 0) ? 'checked' : ''; ?>> Featured Post
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-input" value="<?php echo htmlspecialchars($edit_post['meta_title'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-textarea" rows="2"><?php echo htmlspecialchars($edit_post['meta_description'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary">Save Post</button>
                    <a href="blog.php" class="btn btn--ghost" style="margin-left:0.5rem;">Cancel</a>
                </form>
            </div>
            <?php endif; ?>

            <!-- Posts Table -->
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td style="font-weight:500;max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($post['title']); ?></td>
                            <td><?php echo htmlspecialchars($post['category_name'] ?? '—'); ?></td>
                            <td><span class="admin-badge admin-badge--<?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span></td>
                            <td><?php echo $post['is_featured'] ? 'Yes' : 'No'; ?></td>
                            <td><?php echo number_format($post['views']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                            <td>
                                <a href="?edit=<?php echo $post['id']; ?>" class="btn btn--ghost btn--sm" style="font-size:0.7rem;">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this post?')">
                                    <input type="hidden" name="form_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="btn btn--ghost btn--sm" style="font-size:0.7rem;color:var(--color-error);">Delete</button>
                                </form>
                            </td>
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