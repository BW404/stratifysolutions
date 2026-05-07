<?php
$page_title = 'Our Services - Stratify Solutions';
$meta_description = 'Stratify Solutions services: Growth & Revenue Strategy, Partnerships & Deal Origination, CRM Automation & Systems, Sales Pipeline & Lead Generation, Operational Efficiency, and Market Entry & Expansion.';
$current_page = 'services';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="page-hero__bg">
        <div class="page-hero__grid"></div>
        <div class="page-hero__orb page-hero__orb--1"></div>
        <div class="page-hero__orb page-hero__orb--2"></div>
    </div>
    <div class="container">
        <div class="page-hero__content">
            <div class="breadcrumb">
                <span class="breadcrumb__item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></span>
                <span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__current">Services</span>
            </div>
            <span class="page-hero__label">What We Deliver</span>
            <h1 class="page-hero__title">Strategy. Partnerships.<br><span class="text-gradient">Scalable Systems.</span></h1>
            <p class="page-hero__description">Six integrated capabilities designed to turn strategy into revenue. Over 15 years of commercial leadership, applied to your growth challenges.</p>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="section">
    <div class="container">
        <div class="services-grid stagger-children reveal">
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('trending-up'); ?></div>
                <h3 class="service-card__title">Growth & Revenue Strategy</h3>
                <p class="service-card__description">Data-driven growth frameworks, revenue modelling, and go-to-market strategies that align your commercial engine with real market opportunities.</p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="service-card__link">Explore Service <?php echo svg_icon('arrow-right'); ?></a>
            </div>
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('handshake'); ?></div>
                <h3 class="service-card__title">Partnerships & Deal Origination</h3>
                <p class="service-card__description">Identify, structure, and close strategic partnerships and deals that accelerate growth. From origination to execution, we open doors that matter.</p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="service-card__link">Explore Service <?php echo svg_icon('arrow-right'); ?></a>
            </div>
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('settings'); ?></div>
                <h3 class="service-card__title">CRM, Automation & Systems</h3>
                <p class="service-card__description">Implement and optimise CRM platforms, automate commercial workflows, and build scalable systems that eliminate manual bottlenecks.</p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="service-card__link">Explore Service <?php echo svg_icon('arrow-right'); ?></a>
            </div>
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('target'); ?></div>
                <h3 class="service-card__title">Sales Pipeline & Lead Generation</h3>
                <p class="service-card__description">Build predictable, high-quality pipelines through targeted lead generation, qualification frameworks, and structured sales processes.</p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="service-card__link">Explore Service <?php echo svg_icon('arrow-right'); ?></a>
            </div>
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('zap'); ?></div>
                <h3 class="service-card__title">Operational Efficiency & Process Optimisation</h3>
                <p class="service-card__description">Streamline operations, reduce waste, and embed continuous improvement. We find the 20% of changes that deliver 80% of the impact.</p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="service-card__link">Explore Service <?php echo svg_icon('arrow-right'); ?></a>
            </div>
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('globe'); ?></div>
                <h3 class="service-card__title">Market Entry & Business Expansion</h3>
                <p class="service-card__description">Navigate new markets with confidence. Market analysis, entry strategy, partner identification, and execution support for sustainable expansion.</p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="service-card__link">Explore Service <?php echo svg_icon('arrow-right'); ?></a>
            </div>
        </div>
    </div>
</section>

<!-- Why Integrated -->
<section class="section section--dark">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color:var(--color-primary-light);">Why Integrated</span>
            <h2 class="section-title text-white">Strategy + Partnerships + Systems <span class="text-gradient">= Revenue</span></h2>
            <p class="section-description" style="color:var(--color-gray-400);">Most consultancies fix one piece. We align all three. When your strategy, partnerships, and systems work together, revenue compounds instead of stalling.</p>
        </div>

        <div class="grid grid--3 stagger-children reveal" style="gap:var(--space-6);">
            <div class="card--glass" style="padding:var(--space-8);border-radius:var(--radius-2xl);text-align:center;">
                <div style="font-size:var(--text-5xl);font-weight:800;background:var(--gradient-text);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">3x</div>
                <h4 class="text-white" style="margin:var(--space-3) 0 var(--space-2);">Faster Revenue Impact</h4>
                <p style="color:var(--color-gray-400);font-size:var(--text-sm);margin-bottom:0;">Aligned strategy and execution eliminates the gap between planning and results. No more strategies that sit in decks.</p>
            </div>
            <div class="card--glass" style="padding:var(--space-8);border-radius:var(--radius-2xl);text-align:center;">
                <div style="font-size:var(--text-5xl);font-weight:800;background:var(--gradient-text);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">40%</div>
                <h4 class="text-white" style="margin:var(--space-3) 0 var(--space-2);">Higher Win Rate</h4>
                <p style="color:var(--color-gray-400);font-size:var(--text-sm);margin-bottom:0;">Deals sourced through integrated partnership networks close at significantly higher rates than cold outbound alone.</p>
            </div>
            <div class="card--glass" style="padding:var(--space-8);border-radius:var(--radius-2xl);text-align:center;">
                <div style="font-size:var(--text-5xl);font-weight:800;background:var(--gradient-text);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">1</div>
                <h4 class="text-white" style="margin:var(--space-3) 0 var(--space-2);">Accountability Partner</h4>
                <p style="color:var(--color-gray-400);font-size:var(--text-sm);margin-bottom:0;">One team owns strategy, partnerships, and systems. One set of commitments. No finger-pointing between vendors.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="hero__bg"><div class="hero__grid"></div><div class="hero__orb hero__orb--1"></div></div>
    <div class="container">
        <div class="cta-section__inner reveal">
            <h2 class="cta-section__title">Ready to Turn Strategy <span class="text-gradient">Into Revenue?</span></h2>
            <p class="cta-section__description">Let's discuss your commercial goals and identify the fastest path to measurable growth. No obligation, just honest strategic insight.</p>
            <div class="cta-section__actions">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn--primary btn--lg">Start the Conversation <?php echo svg_icon('arrow-right'); ?></a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>