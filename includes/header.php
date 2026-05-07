<?php
/* ============================================
   STRATIFY SOLUTIONS - Header Include
   ============================================ */

require_once __DIR__ . '/config.php';

if (!isset($current_page)) {
    $current_page = basename($_SERVER['PHP_SELF'], '.php');
    if ($current_page === 'index') $current_page = 'home';
}

$nav_links = [
    ['label' => 'Home', 'href' => 'index.php', 'id' => 'home'],
    ['label' => 'About', 'href' => 'pages/about.php', 'id' => 'about'],
    [
        'label' => 'Services', 'href' => 'pages/services.php', 'id' => 'services',
        'dropdown' => [
            ['title' => 'Growth & Revenue Strategy', 'desc' => 'Accelerate revenue', 'href' => 'pages/service-growth-strategy.php', 'icon' => 'trending-up'],
            ['title' => 'Partnerships & Deal Origination', 'desc' => 'Close high-value deals', 'href' => 'pages/service-partnerships.php', 'icon' => 'handshake'],
            ['title' => 'CRM, Automation & Systems', 'desc' => 'Streamline & scale', 'href' => 'pages/service-crm-automation.php', 'icon' => 'settings'],
            ['title' => 'Sales Pipeline & Lead Generation', 'desc' => 'Convert opportunities', 'href' => 'pages/service-sales-pipeline.php', 'icon' => 'target'],
            ['title' => 'Operational Efficiency', 'desc' => 'Optimise processes', 'href' => 'pages/service-operational-efficiency.php', 'icon' => 'zap'],
            ['title' => 'Market Entry & Expansion', 'desc' => 'Scale new markets', 'href' => 'pages/service-market-entry.php', 'icon' => 'globe'],
        ]
    ],
    ['label' => 'Case Studies', 'href' => 'pages/case-studies.php', 'id' => 'case-studies'],
    ['label' => 'Blog', 'href' => 'pages/blog.php', 'id' => 'blog'],
    ['label' => 'Contact', 'href' => 'pages/contact.php', 'id' => 'contact'],
];

function svg_icon($name) {
    $icons = [
        'target' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
        'globe' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        'database' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
        'cpu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>',
        'zap' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        'bar-chart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>',
        'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'chevron-down' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>',
        'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'phone' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 11.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'map-pin' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
        'twitter' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
        'trending-up' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>',
        'handshake' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11L13.5 6.5a2 2 0 0 0-3 0L6 11"/><path d="M4 11v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M10 21v-4a2 2 0 0 1 4 0v4"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'briefcase' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
        'rocket' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/></svg>',
    ];
    return $icons[$name] ?? '';
}

function render_nav_link($link, $current_page) {
    $active = ($current_page === $link['id']) ? ' navbar__link--active' : '';
    $has_dropdown = isset($link['dropdown']);

    if ($has_dropdown) {
        $html = '<div class="navbar__dropdown">';
        $html .= '<a href="' . $link['href'] . '" class="navbar__link' . $active . '">';
        $html .= $link['label'] . ' ' . svg_icon('chevron-down');
        $html .= '</a>';
        $html .= '<div class="navbar__dropdown-menu">';
        foreach ($link['dropdown'] as $item) {
            $html .= '<a href="' . $item['href'] . '" class="navbar__dropdown-item">';
            $html .= '<div class="navbar__dropdown-icon">' . svg_icon($item['icon']) . '</div>';
            $html .= '<div class="navbar__dropdown-text">';
            $html .= '<span class="navbar__dropdown-title">' . $item['title'] . '</span>';
            $html .= '<span class="navbar__dropdown-desc">' . $item['desc'] . '</span>';
            $html .= '</div></a>';
        }
        $html .= '</div></div>';
    } else {
        $html = '<a href="' . $link['href'] . '" class="navbar__link' . $active . '">' . $link['label'] . '</a>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $meta_description ?? 'Stratify Solutions — We Turn Strategy Into Revenue. Driving measurable business growth through partnerships, deal origination, and scalable systems.'; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords ?? 'business strategy, deal origination, CRM automation, lead generation, revenue growth, partnerships, scalable systems, commercial leadership'; ?>">
    <meta name="author" content="Stratify Solutions">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $og_title ?? 'Stratify Solutions'; ?>">
    <meta property="og:description" content="<?php echo $og_description ?? 'We Turn Strategy Into Revenue.'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">

    <title><?php echo $page_title ?? 'Stratify Solutions - We Turn Strategy Into Revenue'; ?></title>

    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <link rel="icon" href="<?php echo SITE_URL; ?>/assets/img/favicon.svg" type="image/svg+xml">

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<!-- Navbar -->
<nav class="navbar" role="navigation" aria-label="Main navigation">
    <div class="navbar__inner">
        <a href="<?php echo SITE_URL; ?>/index.php" class="navbar__logo">
            <div class="navbar__logo-icon">S</div>
            <span class="navbar__logo-text">Stratify</span>
        </a>

        <div class="navbar__menu">
            <?php foreach ($nav_links as $link): ?>
                <?php echo render_nav_link($link, $current_page); ?>
            <?php endforeach; ?>
        </div>

        <div class="navbar__actions">
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="navbar__cta">Get an Appointment</a>
        </div>

        <div class="navbar__toggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<!-- Back to Top -->
<button class="back-to-top" aria-label="Back to top" style="position:fixed;bottom:2rem;right:2rem;width:48px;height:48px;border-radius:50%;background:var(--color-primary);color:var(--color-white);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,102,255,0.3);opacity:0;visibility:hidden;transition:all 0.3s ease;z-index:50;border:none;cursor:pointer;">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>
<style>.back-to-top.visible { opacity:1; visibility:visible; }</style>