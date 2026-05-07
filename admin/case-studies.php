<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

$auth = new Auth();
$auth->requireLogin();
$db = Database::getInstance();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['form_action'] ?? '';
    $id = intval($_POST['id'] ?? 0);

    if ($action === 'delete' && $id) {
        $db->delete('case_studies', 'id = ?', [$id]);
        header('Location: case-studies.php?msg=deleted');
        exit;
    }

    if ($action === 'save') {
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'client_name' => trim($_POST['client_name'] ?? '') ?: null,
            'industry' => trim($_POST['industry'] ?? '') ?: null,
            'challenge' => trim($_POST['challenge'] ?? ''),
            'solution' => trim($_POST['solution'] ?? ''),
            'results' => trim($_POST['results'] ?? ''),
            'metrics' => trim($_POST['metrics'] ?? '') ?: null,
            'status' => in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft',
            'is_featured' => intval($_POST['is_featured'] ?? 0),
            'sort_order' => intval($_POST['sort_order'] ?? 0),
        ];

        if ($data['status'] === 'published' && $id) {
            $existing = $db->fetch("SELECT published_at FROM case_studies WHERE id = ?", [$id]);
            if (empty($existing['published_at'])) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        } elseif ($data['status'] === 'published' && !$id) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($id) {
            $db->update('case_studies', $data, 'id = ?', [$id]);
            header('Location: case-studies.php?msg=updated');
        } else {
            $db->insert('case_studies', $data);
            header('Location: case-studies.php?msg=created');
        }
        exit;
    }
}

$edit_case = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_case = $db->fetch("SELECT * FROM case_studies WHERE id = ?", [$edit_id]);
}

$cases = $db->fetchAll("SELECT * FROM case_studies ORDER BY sort_order ASC, created_at DESC");
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Studies - Stratify Admin</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/admin/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-topbar">
            <h1 class="admin-topbar__title">Case Studies</h1>
            <div class="admin-topbar__actions">
                <a href="?edit=0" class="btn btn--primary btn--sm">+ New Case Study</a>
            </div>
        </div>

        <div class="admin-content">
            <?php if ($msg === 'created'): ?><div class="form-success" style="margin-bottom:1rem;">Case study created.</div><?php endif; ?>
            <?php if ($msg === 'updated'): ?><div class="form-success" style="margin-bottom:1rem;">Case study updated.</div><?php endif; ?>
            <?php if ($msg === 'deleted'): ?><div class="form-success" style="margin-bottom:1rem;">Case study deleted.</div><?php endif; ?>

            <?php if ($edit_case !== null || isset($_GET['edit'])): ?>
            <div class="admin-form" style="margin-bottom:2rem;">
                <h2 class="admin-form__title"><?php echo $edit_case ? 'Edit Case Study' : 'New Case Study'; ?></h2>
                <form method="POST" action="">
                    <input type="hidden" name="form_action" value="save">
                    <input type="hidden" name="id" value="<?php echo $edit_case['id'] ?? 0; ?>">

                    <div class="form-group">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-input" value="<?php echo htmlspecialchars($edit_case['title'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-input" value="<?php echo htmlspecialchars($edit_case['slug'] ?? ''); ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Client Name</label>
                            <input type="text" name="client_name" class="form-input" value="<?php echo htmlspecialchars($edit_case['client_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Industry</label>
                            <input type="text" name="industry" class="form-input" value="<?php echo htmlspecialchars($edit_case['industry'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft" <?php echo ($edit_case['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($edit_case['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-input" value="<?php echo $edit_case['sort_order'] ?? 0; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Challenge</label>
                        <textarea name="challenge" class="form-textarea" rows="4"><?php echo htmlspecialchars($edit_case['challenge'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Solution</label>
                        <textarea name="solution" class="form-textarea" rows="4"><?php echo htmlspecialchars($edit_case['solution'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Results</label>
                        <textarea name="results" class="form-textarea" rows="4"><?php echo htmlspecialchars($edit_case['results'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Metrics (JSON format)</label>
                        <textarea name="metrics" class="form-textarea" rows="3" placeholder='{"qualified_leads": "185%", "roi": "340%"}'><?php echo htmlspecialchars($edit_case['metrics'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <input type="checkbox" name="is_featured" value="1" <?php echo ($edit_case['is_featured'] ?? 0) ? 'checked' : ''; ?>> Featured
                        </label>
                    </div>
                    <button type="submit" class="btn btn--primary">Save Case Study</button>
                    <a href="case-studies.php" class="btn btn--ghost" style="margin-left:0.5rem;">Cancel</a>
                </form>
            </div>
            <?php endif; ?>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Client</th>
                            <th>Industry</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($cases as $case): ?>
                        <tr>
                            <td style="font-weight:500;max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($case['title']); ?></td>
                            <td><?php echo htmlspecialchars($case['client_name'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($case['industry'] ?? '—'); ?></td>
                            <td><span class="admin-badge admin-badge--<?php echo $case['status']; ?>"><?php echo ucfirst($case['status']); ?></span></td>
                            <td><?php echo $case['is_featured'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <a href="?edit=<?php echo $case['id']; ?>" class="btn btn--ghost btn--sm" style="font-size:0.7rem;">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this case study?')">
                                    <input type="hidden" name="form_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $case['id']; ?>">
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