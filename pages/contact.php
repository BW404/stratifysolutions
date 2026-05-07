<?php
require_once __DIR__ . '/../php/contact.php';

$page_title = 'Contact Us - Stratify Solutions';
$meta_description = 'Contact Stratify Solutions for Growth & Revenue Strategy, Partnerships & Deal Origination, CRM Automation, and Scalable Systems across Australia.';
$current_page = 'contact';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="page-hero__bg"><div class="page-hero__grid"></div><div class="page-hero__orb page-hero__orb--1"></div><div class="page-hero__orb page-hero__orb--2"></div></div>
    <div class="container">
        <div class="page-hero__content">
            <div class="breadcrumb">
                <span class="breadcrumb__item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></span><span class="breadcrumb__separator">/</span>
                <span class="breadcrumb__current">Contact</span>
            </div>
            <span class="page-hero__label">Get in Touch</span>
            <h1 class="page-hero__title">Let's Turn Strategy <span class="text-gradient">Into Revenue</span></h1>
            <p class="page-hero__description">Ready to grow? Start with a conversation. No commitment, no pressure—just honest strategic insight from 15+ years of commercial leadership.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Info -->
            <div class="contact-info reveal-left">
                <div class="contact-info__item">
                    <div class="contact-info__icon"><?php echo svg_icon('map-pin'); ?></div>
                    <div>
                        <h4 class="contact-info__title">Coverage</h4>
                        <p class="contact-info__text">All Australia<br>Nationwide service delivery</p>
                    </div>
                </div>
                <div class="contact-info__item">
                    <div class="contact-info__icon"><?php echo svg_icon('mail'); ?></div>
                    <div>
                        <h4 class="contact-info__title">Email Us</h4>
                        <p class="contact-info__text">info@stratifysolutions.com.au</p>
                    </div>
                </div>
                <div class="contact-info__item">
                    <div class="contact-info__icon"><?php echo svg_icon('phone'); ?></div>
                    <div>
                        <h4 class="contact-info__title">Call Us</h4>
                        <p class="contact-info__text">+61 490 508 718<br>Mon-Fri, 9am-6pm AEST</p>
                    </div>
                </div>

                <div style="margin-top:var(--space-8);">
                    <h4 style="font-size:var(--text-sm);font-weight:var(--weight-semibold);text-transform:uppercase;letter-spacing:var(--tracking-wider);color:var(--color-gray-400);margin-bottom:var(--space-4);">Follow Us</h4>
                    <div class="footer__social">
                        <a href="#" class="footer__social-link" aria-label="LinkedIn"><?php echo svg_icon('linkedin'); ?></a>
                        <a href="#" class="footer__social-link" aria-label="Twitter"><?php echo svg_icon('twitter'); ?></a>
                        <a href="#" class="footer__social-link" aria-label="Facebook"><?php echo svg_icon('facebook'); ?></a>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="reveal-right">
                <?php if ($message_sent): ?>
                <div class="form-success">
                    Thank you for reaching out! We'll get back to you within 24 hours.
                </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                <div style="padding:var(--space-4) var(--space-6);background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);border-radius:var(--radius-lg);color:var(--color-error);font-size:var(--text-sm);margin-bottom:var(--space-6);">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <form class="contact-form" action="<?php echo SITE_URL; ?>/pages/contact.php" method="POST" data-validate>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="John Smith" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Work Email *</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="john@company.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="company">Company</label>
                            <input type="text" id="company" name="company" class="form-input" placeholder="Company Inc." value="<?php echo htmlspecialchars($_POST['company'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-input" placeholder="+61 400 000 000" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="service">Service of Interest</label>
                        <select id="service" name="service" class="form-select">
                            <option value="">Select a service</option>
                            <option value="Growth & Revenue Strategy" <?php echo (($_POST['service'] ?? '') === 'Growth & Revenue Strategy') ? 'selected' : ''; ?>>Growth & Revenue Strategy</option>
                            <option value="Partnerships & Deal Origination" <?php echo (($_POST['service'] ?? '') === 'Partnerships & Deal Origination') ? 'selected' : ''; ?>>Partnerships & Deal Origination</option>
                            <option value="CRM Automation & Systems" <?php echo (($_POST['service'] ?? '') === 'CRM Automation & Systems') ? 'selected' : ''; ?>>CRM Automation & Systems</option>
                            <option value="Sales Pipeline & Lead Generation" <?php echo (($_POST['service'] ?? '') === 'Sales Pipeline & Lead Generation') ? 'selected' : ''; ?>>Sales Pipeline & Lead Generation</option>
                            <option value="Operational Efficiency" <?php echo (($_POST['service'] ?? '') === 'Operational Efficiency') ? 'selected' : ''; ?>>Operational Efficiency</option>
                            <option value="Market Entry & Expansion" <?php echo (($_POST['service'] ?? '') === 'Market Entry & Expansion') ? 'selected' : ''; ?>>Market Entry & Expansion</option>
                            <option value="General Inquiry" <?php echo (($_POST['service'] ?? '') === 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">How Can We Help? *</label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="Tell us about your challenge, goals, and timeline..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--lg" style="width:100%;">Send Message <?php echo svg_icon('arrow-right'); ?></button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>