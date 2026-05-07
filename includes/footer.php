<?php
/* ============================================
   STRATIFY SOLUTIONS - Footer Include
   ============================================ */
?>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__brand">
                <div class="footer__logo">
                    <div class="footer__logo-icon">S</div>
                    <span class="footer__logo-text">Stratify Solutions</span>
                </div>
                <p class="footer__description">We Turn Strategy Into Revenue. Driving measurable business growth through high-value partnerships, deal origination, and scalable systems — backed by over 15 years of commercial leadership.</p>
                <div class="footer__social">
                    <a href="#" class="footer__social-link" aria-label="LinkedIn"><?php echo svg_icon('linkedin'); ?></a>
                    <a href="#" class="footer__social-link" aria-label="Twitter"><?php echo svg_icon('twitter'); ?></a>
                    <a href="#" class="footer__social-link" aria-label="Facebook"><?php echo svg_icon('facebook'); ?></a>
                </div>
            </div>

            <div>
                <h4 class="footer__heading">Services</h4>
                <div class="footer__links">
                    <a href="<?php echo SITE_URL; ?>/pages/service-growth-strategy.php" class="footer__link">Growth & Revenue Strategy</a>
                    <a href="<?php echo SITE_URL; ?>/pages/service-partnerships.php" class="footer__link">Partnerships & Deal Origination</a>
                    <a href="<?php echo SITE_URL; ?>/pages/service-crm-automation.php" class="footer__link">CRM, Automation & Systems</a>
                    <a href="<?php echo SITE_URL; ?>/pages/service-sales-pipeline.php" class="footer__link">Sales Pipeline & Lead Generation</a>
                    <a href="<?php echo SITE_URL; ?>/pages/service-operational-efficiency.php" class="footer__link">Operational Efficiency</a>
                    <a href="<?php echo SITE_URL; ?>/pages/service-market-entry.php" class="footer__link">Market Entry & Expansion</a>
                </div>
            </div>

            <div>
                <h4 class="footer__heading">Company</h4>
                <div class="footer__links">
                    <a href="<?php echo SITE_URL; ?>/pages/about.php" class="footer__link">About Us</a>
                    <a href="<?php echo SITE_URL; ?>/pages/case-studies.php" class="footer__link">Case Studies</a>
                    <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="footer__link">Blog</a>
                    <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="footer__link">Contact</a>
                </div>
            </div>

            <div>
                <h4 class="footer__heading">Contact</h4>
                <div class="footer__links">
                    <span class="footer__link" style="cursor:default;"><?php echo svg_icon('map-pin'); ?> All Australia</span>
                    <a href="tel:+61490508718" class="footer__link"><?php echo svg_icon('phone'); ?> +61 490 508 718</a>
                    <a href="mailto:info@stratifysolutions.com.au" class="footer__link"><?php echo svg_icon('mail'); ?> info@stratifysolutions.com.au</a>
                </div>
            </div>

            <div>
                <h4 class="footer__heading">Newsletter</h4>
                <p class="footer__newsletter-text">Get insights on growth strategy, partnerships, and scalable systems delivered to your inbox.</p>
                <form class="footer__newsletter-form" action="<?php echo SITE_URL; ?>/php/newsletter.php" method="POST">
                    <input type="email" name="email" class="footer__newsletter-input" placeholder="Enter your email" required>
                    <button type="submit" class="footer__newsletter-btn">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer__bottom">
            <p class="footer__copyright">&copy; <?php echo date('Y'); ?> Stratify Solutions. All rights reserved.</p>
            <div class="footer__bottom-links">
                <a href="#" class="footer__bottom-link">Privacy Policy</a>
                <a href="#" class="footer__bottom-link">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<script src="<?php echo SITE_URL; ?>/js/main.js"></script>
</body>
</html>