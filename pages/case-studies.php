<?php
require_once __DIR__ . '/../includes/database.php';

$db = Database::getInstance();
$case_studies = $db->fetchAll("SELECT * FROM case_studies WHERE status = 'published' ORDER BY sort_order ASC, published_at DESC");
$industries = array_unique(array_filter(array_column($case_studies, 'industry')));

$page_title = 'Case Studies - Stratify Solutions';
$meta_description = 'Explore Stratify Solutions case studies. Real results from real businesses across energy, health, real estate, and infrastructure.';
$current_page = 'case-studies';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="page-hero__bg"><div class="page-hero__grid"></div><div class="page-hero__orb page-hero__orb--1"></div><div class="page-hero__orb page-hero__orb--2"></div></div>
    <div class="container">
        <div class="page-hero__content">
            <div class="breadcrumb">
                <span class="breadcrumb__item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></span><span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__current">Case Studies</span>
            </div>
            <span class="page-hero__label">Results</span>
            <h1 class="page-hero__title">Impact That <span class="text-gradient">Speaks Volumes</span></h1>
            <p class="page-hero__description">Real results from real businesses. Every number is verified, every outcome is measurable. See what strategy, partnerships, and systems deliver.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filters -->
        <div class="case-filters reveal">
            <button class="case-filter active" data-filter="all">All Industries</button>
            <?php foreach ($industries as $industry): ?>
                <button class="case-filter" data-filter="<?php echo htmlspecialchars($industry); ?>"><?php echo htmlspecialchars($industry); ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Case Studies Grid -->
        <div class="case-grid stagger-children reveal">
            <?php foreach ($case_studies as $case):
                $metrics = json_decode($case['metrics'], true) ?: [];
                $industry_class = htmlspecialchars($case['industry'] ?? '');
            ?>
            <div class="case-card" data-category="<?php echo $industry_class; ?>">
                <div class="case-card__image">
                    <div class="case-card__image-overlay"></div>
                    <span class="case-card__badge"><?php echo htmlspecialchars($case['industry']); ?></span>
                </div>
                <div class="case-card__content">
                    <h3 class="case-card__title"><?php echo htmlspecialchars($case['title']); ?></h3>
                    <p class="case-card__description"><?php echo htmlspecialchars($case['challenge']); ?></p>
                    <div class="case-card__metrics">
                        <?php $i = 0; foreach ($metrics as $label => $value): if ($i >= 3) break; $i++; ?>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value"><?php echo htmlspecialchars($value); ?></span>
                            <span class="case-card__metric-label"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $label))); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($case_studies)): ?>
        <div class="text-center" style="padding:var(--space-16) 0;">
            <p class="text-muted">No case studies available yet. Check back soon.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="hero__bg"><div class="hero__grid"></div><div class="hero__orb hero__orb--1"></div></div>
    <div class="container">
        <div class="cta-section__inner reveal">
            <h2 class="cta-section__title">Ready to Write Your <span class="text-gradient">Success Story?</span></h2>
            <p class="cta-section__description">These results aren't exceptional—they're our standard. Let's discuss what we can deliver for your enterprise.</p>
            <div class="cta-section__actions">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn--primary btn--lg">Get an Appointment <?php echo svg_icon('arrow-right'); ?></a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>