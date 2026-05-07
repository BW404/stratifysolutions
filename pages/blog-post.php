<?php
require_once __DIR__ . '/../includes/database.php';

$db = Database::getInstance();

$slug = trim($_GET['slug'] ?? '');
if (!$slug) {
    header('Location: ' . SITE_URL . '/pages/blog.php');
    exit;
}

$post = $db->fetch(
    "SELECT bp.*, bc.name as category_name, u.name as author_name
     FROM blog_posts bp
     LEFT JOIN blog_categories bc ON bp.category_id = bc.id
     LEFT JOIN users u ON bp.author_id = u.id
     WHERE bp.slug = ? AND bp.status = 'published'",
    [$slug]
);

if (!$post) {
    header('Location: ' . SITE_URL . '/pages/blog.php');
    exit;
}

// Increment views
$db->query("UPDATE blog_posts SET views = views + 1 WHERE id = ?", [$post['id']]);

// Related posts
$related = $db->fetchAll(
    "SELECT bp.*, bc.name as category_name
     FROM blog_posts bp
     LEFT JOIN blog_categories bc ON bp.category_id = bc.id
     WHERE bp.status = 'published' AND bp.id != ? AND bp.category_id = ?
     ORDER BY bp.published_at DESC LIMIT 3",
    [$post['id'], $post['category_id']]
);

$page_title = htmlspecialchars($post['title']) . ' - Stratify Solutions';
$meta_description = htmlspecialchars($post['excerpt'] ?? $post['title']);
$og_title = $page_title;
$og_description = $meta_description;
$current_page = 'blog';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="padding-bottom:var(--space-12);">
    <div class="page-hero__bg"><div class="page-hero__grid"></div><div class="page-hero__orb page-hero__orb--1"></div><div class="page-hero__orb page-hero__orb--2"></div></div>
    <div class="container">
        <div class="page-hero__content">
            <div class="breadcrumb">
                <span class="breadcrumb__item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></span><span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__item"><a href="<?php echo SITE_URL; ?>/pages/blog.php">Blog</a></span><span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__current"><?php echo htmlspecialchars($post['category_name'] ?? 'Article'); ?></span>
            </div>
            <div class="blog-detail__meta" style="margin-bottom:var(--space-4);">
                <?php if ($post['category_name']): ?>
                <span class="badge badge--primary"><?php echo htmlspecialchars($post['category_name']); ?></span>
                <?php endif; ?>
                <span style="color:var(--color-gray-400);font-size:var(--text-sm);"><?php echo date('F j, Y', strtotime($post['published_at'])); ?></span>
                <span style="color:var(--color-gray-400);font-size:var(--text-sm);">By <?php echo htmlspecialchars($post['author_name']); ?></span>
                <span style="color:var(--color-gray-400);font-size:var(--text-sm);"><?php echo number_format($post['views']); ?> views</span>
            </div>
            <h1 class="page-hero__title" style="font-size:var(--text-5xl);"><?php echo htmlspecialchars($post['title']); ?></h1>
        </div>
    </div>
</section>

<section class="section" style="padding-top:var(--space-12);">
    <div class="container">
        <div class="blog-detail reveal">
            <div class="blog-detail__content">
                <?php echo $post['content']; ?>
            </div>

            <!-- Share -->
            <div style="margin-top:var(--space-12);padding-top:var(--space-8);border-top:1px solid var(--color-gray-200);display:flex;align-items:center;gap:var(--space-4);">
                <span style="font-weight:var(--weight-semibold);color:var(--color-gray-700);">Share:</span>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(SITE_URL . '/pages/blog-post.php?slug=' . $post['slug']); ?>" class="footer__social-link" target="_blank" rel="noopener"><?php echo svg_icon('linkedin'); ?></a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/pages/blog-post.php?slug=' . $post['slug']); ?>&text=<?php echo urlencode($post['title']); ?>" class="footer__social-link" target="_blank" rel="noopener"><?php echo svg_icon('twitter'); ?></a>
            </div>
        </div>

        <!-- Related -->
        <?php if (!empty($related)): ?>
        <div style="margin-top:var(--space-20);">
            <div class="section-header">
                <span class="section-label">Related</span>
                <h2 class="section-title">More <span class="text-gradient">Insights</span></h2>
            </div>
            <div class="blog-grid">
                <?php foreach ($related as $r): ?>
                <div class="blog-card">
                    <div class="blog-card__image" style="background:var(--gradient-dark);display:flex;align-items:center;justify-content:center;">
                        <div style="width:40px;height:40px;background:var(--gradient-primary);border-radius:0.75rem;display:flex;align-items:center;justify-content:center;color:#fff;"><?php echo svg_icon('cpu'); ?></div>
                        <?php if ($r['category_name']): ?>
                        <span class="blog-card__category"><?php echo htmlspecialchars($r['category_name']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="blog-card__content">
                        <div class="blog-card__meta">
                            <span><?php echo date('M j, Y', strtotime($r['published_at'])); ?></span>
                        </div>
                        <h3 class="blog-card__title"><?php echo htmlspecialchars($r['title']); ?></h3>
                        <a href="<?php echo SITE_URL; ?>/pages/blog-post.php?slug=<?php echo htmlspecialchars($r['slug']); ?>" class="blog-card__link">Read More <?php echo svg_icon('arrow-right'); ?></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>