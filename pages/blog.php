<?php
require_once __DIR__ . '/../includes/database.php';

$db = Database::getInstance();

// Pagination
$page_num = max(1, intval($_GET['page'] ?? 1));
$per_page = 6;
$offset = ($page_num - 1) * $per_page;

// Search
$search = trim($_GET['search'] ?? '');
$category_filter = trim($_GET['category'] ?? '');

$where = "bp.status = 'published'";
$params = [];

if ($search) {
    $where .= " AND (bp.title LIKE ? OR bp.content LIKE ? OR bp.excerpt LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($category_filter) {
    $where .= " AND bc.slug = ?";
    $params[] = $category_filter;
}

// Get posts
$posts = $db->fetchAll(
    "SELECT bp.*, bc.name as category_name, bc.slug as category_slug, u.name as author_name
     FROM blog_posts bp
     LEFT JOIN blog_categories bc ON bp.category_id = bc.id
     LEFT JOIN users u ON bp.author_id = u.id
     WHERE {$where}
     ORDER BY bp.is_featured DESC, bp.published_at DESC
     LIMIT {$per_page} OFFSET {$offset}",
    $params
);

// Total for pagination
$total_posts = $db->count("blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id", $where, $params);
$total_pages = ceil($total_posts / $per_page);

// Categories
$categories = $db->fetchAll("SELECT * FROM blog_categories ORDER BY name ASC");

// Featured posts
$featured = $db->fetchAll(
    "SELECT bp.*, bc.name as category_name, bc.slug as category_slug, u.name as author_name
     FROM blog_posts bp
     LEFT JOIN blog_categories bc ON bp.category_id = bc.id
     LEFT JOIN users u ON bp.author_id = u.id
     WHERE bp.status = 'published' AND bp.is_featured = 1
     ORDER BY bp.published_at DESC LIMIT 2"
);

$page_title = 'Blog - Stratify Solutions';
$meta_description = 'Insights on growth strategy, partnerships, CRM systems, and operational efficiency from Stratify Solutions.';
$current_page = 'blog';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="page-hero__bg"><div class="page-hero__grid"></div><div class="page-hero__orb page-hero__orb--1"></div><div class="page-hero__orb page-hero__orb--2"></div></div>
    <div class="container">
        <div class="page-hero__content">
            <div class="breadcrumb">
                <span class="breadcrumb__item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></span><span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__current">Blog</span>
            </div>
            <span class="page-hero__label">Insights</span>
            <h1 class="page-hero__title">Thinking That <span class="text-gradient">Drives Results</span></h1>
            <p class="page-hero__description">Actionable insights on strategy, partnerships, and scalable systems from practitioners who build, not just advise.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Search & Filters -->
        <div class="reveal">
            <form class="blog-search" method="GET" action="">
                <input type="text" name="search" class="blog-search__input" placeholder="Search articles..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="blog-search__btn">Search</button>
            </form>

            <div class="case-filters" style="margin-bottom:var(--space-8);">
                <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="case-filter <?php echo !$category_filter ? 'active' : ''; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                <a href="?category=<?php echo htmlspecialchars($cat['slug']); ?>" class="case-filter <?php echo $category_filter === $cat['slug'] ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Featured -->
        <?php if (!$search && !$category_filter && !empty($featured)): ?>
        <div class="blog-featured reveal">
            <?php $main_featured = array_shift($featured); ?>
            <div class="blog-featured__main">
                <div class="blog-featured__image" style="background:var(--gradient-dark);aspect-ratio:16/9;display:flex;align-items:center;justify-content:center;">
                    <div style="text-align:center;padding:2rem;">
                        <div style="width:48px;height:48px;background:var(--gradient-primary);border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#fff;">
                            <?php echo svg_icon('cpu'); ?>
                        </div>
                        <span style="color:var(--color-primary-light);font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;"><?php echo htmlspecialchars($main_featured['category_name'] ?? 'Insights'); ?></span>
                    </div>
                </div>
                <div class="blog-featured__content">
                    <div class="blog-card__meta">
                        <span><?php echo htmlspecialchars($main_featured['category_name'] ?? ''); ?></span>
                        <span><?php echo date('M j, Y', strtotime($main_featured['published_at'])); ?></span>
                    </div>
                    <h3 class="blog-card__title" style="font-size:var(--text-2xl);margin-bottom:var(--space-4);"><?php echo htmlspecialchars($main_featured['title']); ?></h3>
                    <p style="color:var(--color-gray-500);line-height:var(--leading-relaxed);margin-bottom:var(--space-6);"><?php echo htmlspecialchars($main_featured['excerpt']); ?></p>
                    <a href="<?php echo SITE_URL; ?>/pages/blog-post.php?slug=<?php echo htmlspecialchars($main_featured['slug']); ?>" class="service-card__link">Read Article <?php echo svg_icon('arrow-right'); ?></a>
                </div>
            </div>
            <div class="blog-featured__sidebar">
                <?php foreach ($featured as $f): ?>
                <div class="blog-featured__small">
                    <div class="blog-card__meta" style="margin-bottom:var(--space-2);">
                        <span><?php echo htmlspecialchars($f['category_name'] ?? ''); ?></span>
                        <span><?php echo date('M j, Y', strtotime($f['published_at'])); ?></span>
                    </div>
                    <h4 style="font-size:var(--text-base);font-weight:var(--weight-semibold);margin-bottom:var(--space-2);line-height:var(--leading-snug);"><?php echo htmlspecialchars($f['title']); ?></h4>
                    <a href="<?php echo SITE_URL; ?>/pages/blog-post.php?slug=<?php echo htmlspecialchars($f['slug']); ?>" class="service-card__link" style="font-size:var(--text-xs);">Read <?php echo svg_icon('arrow-right'); ?></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Blog Grid -->
        <div class="blog-grid stagger-children reveal">
            <?php foreach ($posts as $post): ?>
            <div class="blog-card">
                <div class="blog-card__image" style="background:var(--gradient-dark);display:flex;align-items:center;justify-content:center;">
                    <div style="width:40px;height:40px;background:var(--gradient-primary);border-radius:0.75rem;display:flex;align-items:center;justify-content:center;color:#fff;">
                        <?php echo svg_icon('cpu'); ?>
                    </div>
                    <?php if ($post['category_name']): ?>
                    <span class="blog-card__category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                    <?php endif; ?>
                </div>
                <div class="blog-card__content">
                    <div class="blog-card__meta">
                        <span><?php echo htmlspecialchars($post['category_name'] ?? 'General'); ?></span>
                        <span><?php echo date('M j, Y', strtotime($post['published_at'])); ?></span>
                        <span><?php echo htmlspecialchars($post['author_name'] ?? 'Stratify Team'); ?></span>
                    </div>
                    <h3 class="blog-card__title"><?php echo htmlspecialchars($post['title']); ?></h3>
                    <p class="blog-card__excerpt"><?php echo htmlspecialchars($post['excerpt'] ?? ''); ?></p>
                    <a href="<?php echo SITE_URL; ?>/pages/blog-post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" class="blog-card__link">Read More <?php echo svg_icon('arrow-right'); ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($posts)): ?>
        <div class="text-center" style="padding:var(--space-16) 0;">
            <p class="text-muted">No articles found. Try adjusting your search or filters.</p>
        </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page_num > 1): ?>
            <a href="?page=<?php echo $page_num - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_filter ? '&category=' . urlencode($category_filter) : ''; ?>" class="pagination__link">&laquo;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_filter ? '&category=' . urlencode($category_filter) : ''; ?>" class="pagination__link <?php echo $i === $page_num ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($page_num < $total_pages): ?>
            <a href="?page=<?php echo $page_num + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_filter ? '&category=' . urlencode($category_filter) : ''; ?>" class="pagination__link">&raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>