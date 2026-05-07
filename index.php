<?php
$page_title = 'Stratify Solutions - We Turn Strategy Into Revenue';
$meta_description = 'Stratify Solutions drives measurable business growth through high-value partnerships, deal origination, and scalable systems — backed by 15+ years of commercial leadership.';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ========== HERO ========== -->
<section class="hero">
    <div class="hero__bg">
        <div class="hero__grid"></div>
        <div class="hero__orb hero__orb--1"></div>
        <div class="hero__orb hero__orb--2"></div>
        <div class="hero__orb hero__orb--3"></div>
    </div>

    <div class="container">
        <div class="hero__content">
            <div class="hero__label animate-fade-in-up">
                <span class="hero__label-dot"></span>
                Strategy · Deal Origination · Scalable Systems
            </div>

            <h1 class="hero__title animate-fade-in-up delay-200">
                We Turn Strategy<br>
                Into <span class="hero__title-highlight">Revenue.</span>
            </h1>

            <p class="hero__description animate-fade-in-up delay-300">
                Driving measurable business growth through high-value partnerships, deal origination, and scalable systems — backed by over 15 years of commercial leadership across energy, infrastructure, health, real estate, and service sectors.
            </p>

            <div class="hero__actions animate-fade-in-up delay-400">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn--primary btn--lg">
                    Get an Appointment
                    <?php echo svg_icon('arrow-right'); ?>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/services.php" class="btn btn--secondary btn--lg">
                    Our Services
                </a>
            </div>

            <div class="hero__stats animate-fade-in-up delay-500">
                <div class="hero__stat">
                    <div class="hero__stat-value"><span data-counter="15">0</span><span class="counter-suffix">+</span></div>
                    <div class="hero__stat-label">Years Experience</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-value">$<span data-counter="200">0</span><span class="counter-suffix">M+</span></div>
                    <div class="hero__stat-label">Revenue Generated</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-value"><span data-counter="50">0</span><span class="counter-suffix">+</span></div>
                    <div class="hero__stat-label">Partnerships Secured</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-value"><span data-counter="98">0</span><span class="counter-suffix">%</span></div>
                    <div class="hero__stat-label">Client Retention</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Visual -->
        <div class="hero__visual">
            <div class="hero__dashboard">
                <div class="hero__dashboard-header">
                    <span class="hero__dashboard-dot hero__dashboard-dot--red"></span>
                    <span class="hero__dashboard-dot hero__dashboard-dot--yellow"></span>
                    <span class="hero__dashboard-dot hero__dashboard-dot--green"></span>
                </div>
                <div class="hero__dashboard-metrics">
                    <div class="hero__metric">
                        <div class="hero__metric-label">Lead Conversion</div>
                        <div class="hero__metric-value">64.2%</div>
                        <div class="hero__metric-change hero__metric-change--up">+12.4%</div>
                    </div>
                    <div class="hero__metric">
                        <div class="hero__metric-label">Revenue Impact</div>
                        <div class="hero__metric-value">$4.8M</div>
                        <div class="hero__metric-change hero__metric-change--up">+28.6%</div>
                    </div>
                    <div class="hero__metric">
                        <div class="hero__metric-label">Pipeline Value</div>
                        <div class="hero__metric-value">$12.3M</div>
                        <div class="hero__metric-change hero__metric-change--up">+43.2%</div>
                    </div>
                    <div class="hero__metric">
                        <div class="hero__metric-label">Data Quality</div>
                        <div class="hero__metric-value">99.7%</div>
                        <div class="hero__metric-change hero__metric-change--up">+4.1%</div>
                    </div>
                </div>
                <div class="hero__chart">
                    <div class="hero__chart-line-inner"></div>
                    <div class="hero__chart-line"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SERVICES OVERVIEW ========== -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Services</span>
            <h2 class="section-title">Practical Solutions That <span class="text-gradient">Drive Results</span></h2>
            <p class="section-description">We deliver practical, results-driven solutions to help businesses grow, scale, and operate efficiently.</p>
        </div>

        <div class="services-grid stagger-children reveal">
            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('trending-up'); ?></div>
                <h3 class="service-card__title">Growth & Revenue Strategy</h3>
                <p class="service-card__description">We identify opportunities, refine your business model, and build clear strategies to accelerate revenue and long-term growth.</p>
                <a href="<?php echo SITE_URL; ?>/pages/service-growth-strategy.php" class="service-card__link">Learn More <?php echo svg_icon('arrow-right'); ?></a>
            </div>

            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('handshake'); ?></div>
                <h3 class="service-card__title">Partnerships & Deal Origination</h3>
                <p class="service-card__description">We create and manage strategic partnerships, build sales pipelines, and support you in closing high-value commercial deals.</p>
                <a href="<?php echo SITE_URL; ?>/pages/service-partnerships.php" class="service-card__link">Learn More <?php echo svg_icon('arrow-right'); ?></a>
            </div>

            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('settings'); ?></div>
                <h3 class="service-card__title">CRM, Automation & Systems</h3>
                <p class="service-card__description">We design and implement CRM systems and automation to streamline operations, improve conversions, and scale efficiently.</p>
                <a href="<?php echo SITE_URL; ?>/pages/service-crm-automation.php" class="service-card__link">Learn More <?php echo svg_icon('arrow-right'); ?></a>
            </div>

            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('target'); ?></div>
                <h3 class="service-card__title">Sales Pipeline & Lead Generation</h3>
                <p class="service-card__description">We build structured pipelines, generate qualified leads, and implement processes that consistently convert opportunities into revenue.</p>
                <a href="<?php echo SITE_URL; ?>/pages/service-sales-pipeline.php" class="service-card__link">Learn More <?php echo svg_icon('arrow-right'); ?></a>
            </div>

            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('zap'); ?></div>
                <h3 class="service-card__title">Operational Efficiency</h3>
                <p class="service-card__description">We improve internal workflows, reduce inefficiencies, and create systems that support scalable business operations.</p>
                <a href="<?php echo SITE_URL; ?>/pages/service-operational-efficiency.php" class="service-card__link">Learn More <?php echo svg_icon('arrow-right'); ?></a>
            </div>

            <div class="service-card">
                <div class="service-card__icon"><?php echo svg_icon('globe'); ?></div>
                <h3 class="service-card__title">Market Entry & Expansion</h3>
                <p class="service-card__description">We help businesses enter new markets, establish presence, and build the right partnerships for sustainable expansion.</p>
                <a href="<?php echo SITE_URL; ?>/pages/service-market-entry.php" class="service-card__link">Learn More <?php echo svg_icon('arrow-right'); ?></a>
            </div>
        </div>
    </div>
</section>

<!-- ========== WHY CHOOSE US ========== -->
<section class="section section--gray" id="why-us">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Why Stratify</span>
            <h2 class="section-title">Built on Experience. <span class="text-gradient">Focused on Results.</span></h2>
            <p class="section-description">We don't just advise — we work alongside you to deliver outcomes that matter. Strategic thinking combined with hands-on execution.</p>
        </div>

        <div class="why-grid stagger-children reveal">
            <div class="why-card">
                <div class="why-card__number">01</div>
                <div>
                    <h3 class="why-card__title">Revenue Growth & Deal Origination</h3>
                    <p class="why-card__description">We identify and secure revenue opportunities that directly impact your bottom line. Not theory — real, measurable deals and partnerships.</p>
                </div>
            </div>

            <div class="why-card">
                <div class="why-card__number">02</div>
                <div>
                    <h3 class="why-card__title">Strategic Partnerships</h3>
                    <p class="why-card__description">We create and manage partnerships that open doors, expand reach, and generate sustainable commercial value for your business.</p>
                </div>
            </div>

            <div class="why-card">
                <div class="why-card__number">03</div>
                <div>
                    <h3 class="why-card__title">CRM & Automation Systems</h3>
                    <p class="why-card__description">We implement the systems and automation your business needs to operate efficiently, convert more leads, and scale without breaking.</p>
                </div>
            </div>

            <div class="why-card">
                <div class="why-card__number">04</div>
                <div>
                    <h3 class="why-card__title">Operational Efficiency</h3>
                    <p class="why-card__description">We eliminate bottlenecks, streamline processes, and build operational foundations that support growth rather than hold it back.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== STATS ========== -->
<section class="section stats-section" id="stats">
    <div class="container">
        <div class="stats-grid stagger-children reveal">
            <div class="stat-item">
                <div class="stat-item__value"><span data-counter="15">0</span><span class="counter-suffix">+</span></div>
                <div class="stat-item__label">Years Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-item__value">$<span data-counter="200">0</span><span class="counter-suffix">M+</span></div>
                <div class="stat-item__label">Revenue Generated</div>
            </div>
            <div class="stat-item">
                <div class="stat-item__value"><span data-counter="50">0</span><span class="counter-suffix">+</span></div>
                <div class="stat-item__label">Partnerships Secured</div>
            </div>
            <div class="stat-item">
                <div class="stat-item__value"><span data-counter="5">0</span><span class="counter-suffix">+</span></div>
                <div class="stat-item__label">Industries Served</div>
            </div>
        </div>
    </div>
</section>

<!-- ========== INDUSTRIES ========== -->
<section class="section" id="industries">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Industries</span>
            <h2 class="section-title">Deep Expertise Across <span class="text-gradient">Key Sectors</span></h2>
            <p class="section-description">Over 15 years of commercial leadership across the sectors where strategic partnerships and deal origination create the most value.</p>
        </div>

        <div class="industries-grid stagger-children reveal">
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('zap'); ?></div>
                <h4 class="industry-card__title">Energy</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('briefcase'); ?></div>
                <h4 class="industry-card__title">Infrastructure</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('database'); ?></div>
                <h4 class="industry-card__title">Health</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('bar-chart'); ?></div>
                <h4 class="industry-card__title">Real Estate</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('users'); ?></div>
                <h4 class="industry-card__title">Professional Services</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('rocket'); ?></div>
                <h4 class="industry-card__title">Startups & Scale-ups</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('globe'); ?></div>
                <h4 class="industry-card__title">Technology</h4>
            </div>
            <div class="industry-card">
                <div class="industry-card__icon"><?php echo svg_icon('handshake'); ?></div>
                <h4 class="industry-card__title">Government & Public Sector</h4>
            </div>
        </div>
    </div>
</section>

<!-- ========== FEATURED CASE STUDIES ========== -->
<section class="section section--gray" id="case-studies">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Results</span>
            <h2 class="section-title">Partnerships That <span class="text-gradient">Deliver Outcomes</span></h2>
            <p class="section-description">Real results from real businesses. Every outcome is measurable, every partnership is strategic.</p>
        </div>

        <div class="case-grid stagger-children reveal">
            <div class="case-card">
                <div class="case-card__image">
                    <div class="case-card__image-overlay"></div>
                    <span class="case-card__badge">Energy</span>
                </div>
                <div class="case-card__content">
                    <h3 class="case-card__title">Revenue Pipeline for Energy Infrastructure Firm</h3>
                    <p class="case-card__description">Built a deal origination pipeline that generated $12M+ in new commercial partnerships within 8 months for a mid-market energy company.</p>
                    <div class="case-card__metrics">
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">$12M+</span>
                            <span class="case-card__metric-label">Pipeline Value</span>
                        </div>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">23</span>
                            <span class="case-card__metric-label">New Partnerships</span>
                        </div>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">340%</span>
                            <span class="case-card__metric-label">ROI</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="case-card">
                <div class="case-card__image">
                    <div class="case-card__image-overlay" style="background: linear-gradient(135deg, rgba(0,212,170,0.15) 0%, rgba(0,102,255,0.1) 100%);"></div>
                    <span class="case-card__badge">Health</span>
                </div>
                <div class="case-card__content">
                    <h3 class="case-card__title">CRM & Automation Overhaul for Healthcare Network</h3>
                    <p class="case-card__description">Implemented GoHighLevel CRM and automation for a multi-site healthcare provider, reducing admin overhead by 60% and improving lead conversion by 45%.</p>
                    <div class="case-card__metrics">
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">60%</span>
                            <span class="case-card__metric-label">Less Admin</span>
                        </div>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">45%</span>
                            <span class="case-card__metric-label">More Conversions</span>
                        </div>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">3x</span>
                            <span class="case-card__metric-label">Lead Volume</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="case-card">
                <div class="case-card__image">
                    <div class="case-card__image-overlay" style="background: linear-gradient(135deg, rgba(0,102,255,0.1) 0%, rgba(0,212,170,0.15) 100%);"></div>
                    <span class="case-card__badge">Real Estate</span>
                </div>
                <div class="case-card__content">
                    <h3 class="case-card__title">Market Entry Strategy for Property Developer</h3>
                    <p class="case-card__description">Guided a property developer's expansion into a new Australian market, securing 5 strategic partnerships and generating $8M in pipeline within 6 months.</p>
                    <div class="case-card__metrics">
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">$8M</span>
                            <span class="case-card__metric-label">Pipeline</span>
                        </div>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">5</span>
                            <span class="case-card__metric-label">Partnerships</span>
                        </div>
                        <div class="case-card__metric">
                            <span class="case-card__metric-value">6mo</span>
                            <span class="case-card__metric-label">Time to Results</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12 reveal">
            <a href="<?php echo SITE_URL; ?>/pages/case-studies.php" class="btn btn--outline">View All Case Studies <?php echo svg_icon('arrow-right'); ?></a>
        </div>
    </div>
</section>

<!-- ========== TESTIMONIALS ========== -->
<section class="section" id="testimonials">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Testimonials</span>
            <h2 class="section-title">Trusted by <span class="text-gradient">Business Leaders</span></h2>
        </div>

        <div class="testimonials-wrapper reveal">
            <div class="testimonials-track">
                <div class="testimonial-card">
                    <div class="testimonial-card__stars"><?php for ($i = 0; $i < 5; $i++) echo svg_icon('star'); ?></div>
                    <p class="testimonial-card__quote">"Stratify didn't just give us a strategy — they got in the trenches with us and secured partnerships we couldn't have accessed on our own. The revenue impact was immediate and measurable."</p>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">JM</div>
                        <div>
                            <div class="testimonial-card__name">James Mitchell</div>
                            <div class="testimonial-card__role">CEO, Infrastructure Partners Group</div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-card__stars"><?php for ($i = 0; $i < 5; $i++) echo svg_icon('star'); ?></div>
                    <p class="testimonial-card__quote">"Their CRM and automation implementation transformed how we manage leads. We went from spreadsheets to a fully automated pipeline in weeks. Conversions are up 45%."</p>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">DR</div>
                        <div>
                            <div class="testimonial-card__name">Dr. Rebecca Tan</div>
                            <div class="testimonial-card__role">Director, MedSync Health</div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-card__stars"><?php for ($i = 0; $i < 5; $i++) echo svg_icon('star'); ?></div>
                    <p class="testimonial-card__quote">"We needed to enter a new market fast. Stratify identified the right partnerships, built the strategy, and had us operational in under 6 months. Exceptional execution."</p>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">AP</div>
                        <div>
                            <div class="testimonial-card__name">Andrew Park</div>
                            <div class="testimonial-card__role">Managing Director, Apex Properties</div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-card__stars"><?php for ($i = 0; $i < 5; $i++) echo svg_icon('star'); ?></div>
                    <p class="testimonial-card__quote">"The deal origination capability Stratify brought was exactly what we needed. They opened doors we didn't know existed and helped us close partnerships worth millions."</p>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">SK</div>
                        <div>
                            <div class="testimonial-card__name">Sarah Kim</div>
                            <div class="testimonial-card__role">VP Commercial, NovaTech Energy</div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-card__stars"><?php for ($i = 0; $i < 5; $i++) echo svg_icon('star'); ?></div>
                    <p class="testimonial-card__quote">"Our operational processes were holding us back. Stratify streamlined everything — from lead capture to client onboarding — and we're now scaling without the growing pains."</p>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">MC</div>
                        <div>
                            <div class="testimonial-card__name">Michael Chen</div>
                            <div class="testimonial-card__role">COO, Velocity Services</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== PROCESS ========== -->
<section class="section section--gray" id="process">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Process</span>
            <h2 class="section-title">Super Simple <span class="text-gradient">3-Step Process</span></h2>
            <p class="section-description">A straightforward approach that gets you from conversation to results — fast.</p>
        </div>

        <div class="process-steps stagger-children reveal">
            <div class="process-step">
                <div class="process-step__number">01</div>
                <h4 class="process-step__title">Discover</h4>
                <p class="process-step__description">We understand your business, goals, and growth opportunities. No cookie-cutter solutions — every engagement starts with a deep dive into your unique situation.</p>
            </div>

            <div class="process-step">
                <div class="process-step__number">02</div>
                <h4 class="process-step__title">Build</h4>
                <p class="process-step__description">We create strategy, partnerships, and systems tailored to your needs. From CRM setup to deal origination, we build what moves the needle.</p>
            </div>

            <div class="process-step">
                <div class="process-step__number">03</div>
                <h4 class="process-step__title">Scale</h4>
                <p class="process-step__description">We optimise performance and scale what works. Continuous refinement ensures the results compound over time, not plateau.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA ========== -->
<section class="section cta-section">
    <div class="hero__bg">
        <div class="hero__grid"></div>
        <div class="hero__orb hero__orb--1"></div>
    </div>
    <div class="container">
        <div class="cta-section__inner reveal">
            <h2 class="cta-section__title">Ready to Turn Strategy <span class="text-gradient">Into Revenue?</span></h2>
            <p class="cta-section__description">Join businesses across Australia that are growing faster, closing more deals, and operating smarter with Stratify Solutions.</p>
            <div class="cta-section__actions">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn--primary btn--lg">Get an Appointment <?php echo svg_icon('arrow-right'); ?></a>
                <a href="tel:+61490508718" class="btn btn--secondary btn--lg">Call +61 490 508 718</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>