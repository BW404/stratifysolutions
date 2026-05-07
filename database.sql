-- ============================================
-- STRATIFY SOLUTIONS - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS `stratify_solutions`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `stratify_solutions`;

-- Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'editor') DEFAULT 'editor',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog Categories
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog Posts
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(280) NOT NULL UNIQUE,
  `excerpt` TEXT DEFAULT NULL,
  `content` LONGTEXT NOT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `category_id` INT DEFAULT NULL,
  `author_id` INT NOT NULL,
  `status` ENUM('draft', 'published') DEFAULT 'draft',
  `is_featured` TINYINT(1) DEFAULT 0,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT DEFAULT NULL,
  `views` INT DEFAULT 0,
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_status` (`status`),
  INDEX `idx_slug` (`slug`),
  INDEX `idx_category` (`category_id`),
  INDEX `idx_published` (`published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `company` VARCHAR(200) DEFAULT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `service` VARCHAR(100) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_status` (`status`),
  INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Case Studies
CREATE TABLE IF NOT EXISTS `case_studies` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(280) NOT NULL UNIQUE,
  `client_name` VARCHAR(200) DEFAULT NULL,
  `industry` VARCHAR(100) DEFAULT NULL,
  `challenge` TEXT DEFAULT NULL,
  `solution` TEXT DEFAULT NULL,
  `results` TEXT DEFAULT NULL,
  `metrics` JSON DEFAULT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('draft', 'published') DEFAULT 'draft',
  `is_featured` TINYINT(1) DEFAULT 0,
  `sort_order` INT DEFAULT 0,
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_status` (`status`),
  INDEX `idx_slug` (`slug`),
  INDEX `idx_industry` (`industry`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(150) DEFAULT NULL,
  `company` VARCHAR(200) DEFAULT NULL,
  `quote` TEXT NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `rating` TINYINT DEFAULT 5,
  `is_featured` TINYINT(1) DEFAULT 0,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter Subscribers
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `subscribed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('active', 'unsubscribed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Seed Data
-- ============================================

-- Admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin User', 'admin@stratifysolutions.com.au', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Blog Categories
INSERT INTO `blog_categories` (`name`, `slug`, `description`) VALUES
('Growth Strategy', 'growth-strategy', 'Frameworks and insights for driving sustainable revenue growth'),
('Partnerships & Deals', 'partnerships-deals', 'Strategies for originating, structuring, and closing high-value partnerships'),
('CRM & Automation', 'crm-automation', 'Building scalable commercial systems, CRM platforms, and automated workflows'),
('Business Operations', 'business-operations', 'Operational efficiency, process optimisation, and scalable execution');

-- Blog Posts
INSERT INTO `blog_posts` (`title`, `slug`, `excerpt`, `content`, `category_id`, `author_id`, `status`, `is_featured`, `published_at`) VALUES
('Why Most Growth Strategies Fail Before Execution', 'growth-strategies-fail-before-execution',
 'The gap between a growth strategy and actual revenue isn''t ideas—it''s execution. Here''s how to bridge it.',
 '<h2>The Execution Gap</h2><p>Most organisations have no shortage of growth ideas. The problem is turning those ideas into revenue. Our experience across 15+ years of commercial leadership shows that the gap between strategy and results comes down to three things: misaligned incentives, missing systems, and no accountability cadence.</p><p>At Stratify Solutions, we don''t deliver strategies that gather dust. Every growth framework we build comes with execution milestones, ownership maps, and the systems to track progress in real time.</p><h2>What Working Growth Strategy Looks Like</h2><p>A growth strategy that works has clear revenue targets tied to specific market segments, a partnership channel strategy that multiplies reach, and CRM systems that make pipeline visible and predictable. When these three pillars align, revenue compounds instead of stalling.</p><h2>Building for Scale</h2><p>The difference between a strategy that works for one quarter and one that works for five years is systematisation. We embed playbooks, automation, and reporting so that growth doesn''t depend on heroics—it depends on process.</p>',
 1, 1, 'published', 1, NOW()),

('The Art of Strategic Deal Origination: Opening Doors That Matter', 'strategic-deal-origination',
 'Not all partnerships are created equal. Learn how targeted deal origination creates compounding commercial value.',
 '<h2>Why Deal Origination Matters</h2><p>In a crowded market, the best deals don''t come to you—you have to find them. Strategic deal origination is the discipline of identifying, qualifying, and initiating partnerships and transactions before your competitors even know they exist.</p><p>Over 15 years, we''ve seen that companies with structured origination capability close 3x more high-value deals than those relying on inbound interest alone.</p><h2>The Origination Framework</h2><p>Effective deal origination follows a repeatable framework: market mapping to identify high-potential targets, warm introduction pathways through existing networks, value proposition alignment, and structured progression from first meeting to signed deal.</p><h2>From Transactional to Strategic</h2><p>The real power of deal origination isn''t in one-off transactions—it''s in building a portfolio of strategic relationships that generate recurring value. When each partnership reinforces the next, you create a commercial flywheel.</p>',
 2, 1, 'published', 1, NOW()),

('CRM Is Not Software: Building Commercial Systems That Drive Revenue', 'crm-commercial-systems-revenue',
 'Most CRM implementations fail because they''re treated as IT projects. Here''s how to build CRM as a commercial growth engine.',
 '<h2>The CRM Problem</h2><p>Research shows that over 60% of CRM implementations fail to deliver expected value. The reason is almost always the same: CRM is deployed as a technology project rather than a commercial system. It tracks data but doesn''t drive behaviour.</p><p>At Stratify Solutions, we approach CRM differently. It''s not about the platform—it''s about the commercial workflows it enables, the pipeline visibility it creates, and the automation that frees your team to sell instead of administer.</p><h2>Designing for Adoption</h2><p>The number one predictor of CRM success is user adoption. We design systems around how commercial teams actually work—minimising data entry, maximising insight, and automating routine tasks so the CRM works for the user, not the other way around.</p><h2>Automation That Accelerates</h2><p>From automated lead routing and follow-up sequences to pipeline stage progression and reporting, we build automation that removes friction and ensures no opportunity falls through the cracks.</p>',
 3, 1, 'published', 0, NOW()),

('Operational Efficiency: Finding the 20% That Delivers 80% of Impact', 'operational-efficiency-80-20',
 'Stop optimising everything. Start with the bottlenecks that actually constrain your revenue and growth.',
 '<h2>The Efficiency Trap</h2><p>Many organisations fall into the trap of optimising everything at once. The result: scattered effort, change fatigue, and marginal improvements that don''t move the commercial needle. The alternative is to apply the 80/20 principle ruthlessly—find the constraints that limit output and fix those first.</p><p>In our experience, most commercial organisations have three to five critical bottlenecks. Resolving them often delivers more value than a hundred incremental improvements combined.</p><h2>Process Mapping That Reveals Truth</h2><p>We start by mapping actual workflows—not the documented ones, but the real ones. The gap between what''s documented and what actually happens is usually where the biggest inefficiencies hide.</p><h2>Embedding Continuous Improvement</h2><p>Efficiency isn''t a one-time project. We embed review cycles, KPIs, and feedback loops so that improvement becomes part of how your team operates every day—not something that happens once a year in a workshop.</p>',
 4, 1, 'published', 0, NOW());

-- Case Studies
INSERT INTO `case_studies` (`title`, `slug`, `client_name`, `industry`, `challenge`, `solution`, `results`, `metrics`, `status`, `is_featured`, `sort_order`, `published_at`) VALUES
('Revenue Growth Strategy for Energy Infrastructure Provider', 'revenue-growth-energy-infrastructure', 'Voltedge Energy', 'Energy',
 'A mid-tier energy infrastructure company had strong technical capability but lacked a structured commercial growth strategy. Revenue had plateaued for three consecutive years, and the leadership team had no clear framework for prioritising market opportunities.',
 'We developed a growth strategy built on market segmentation, partnership channel design, and a commercial operating model. We identified three high-value market segments, structured two strategic partnerships for market access, and implemented a CRM system to make pipeline visible and predictable.',
 'Within 12 months, revenue grew 42%. Two strategic partnerships delivered 35% of new revenue. The new CRM and pipeline process improved forecast accuracy from 40% to 85%.',
 '{"revenue_growth": "42%", "partner_revenue": "35%", "forecast_accuracy": "85%", "new_segments": "3"}',
 'published', 1, 1, NOW()),

('Deal Origination & Partnerships for Health Services Group', 'deal-origination-health-services', 'Meridian Health Partners', 'Healthcare',
 'A national health services group wanted to expand through strategic partnerships but had no structured deal origination capability. Opportunities were reactive, due diligence was inconsistent, and close rates on partnership discussions were below 20%.',
 'We built a deal origination framework: market mapping to identify high-potential partners, warm introduction pathways, value proposition alignment tools, and a structured evaluation process. We also implemented a CRM workflow to track every deal from first contact to close.',
 'The partnership close rate increased from 18% to 52%. Four new strategic partnerships were established in the first year, contributing $8.5M in incremental revenue. The origination pipeline now contains 3x more qualified opportunities.',
 '{"close_rate": "52%", "new_partnerships": "4", "incremental_revenue": "$8.5M", "pipeline_increase": "3x"}',
 'published', 1, 2, NOW()),

('CRM & Automation Transformation for Real Estate Platform', 'crm-automation-real-estate', 'Apex Property Group', 'Real Estate',
 'A growing real estate platform was managing relationships across spreadsheets, email threads, and three disconnected tools. Pipeline visibility was near zero, follow-ups were inconsistent, and the sales team spent more time on admin than selling.',
 'We implemented a unified CRM platform, automated lead routing and follow-up sequences, and built dashboards that gave leadership real-time pipeline visibility. We also created automated reporting that replaced half a day of manual work per week.',
 'Pipeline visibility went from zero to full real-time. Sales team admin time dropped by 60%, follow-up consistency improved to 95%, and revenue per salesperson increased 28% within two quarters.',
 '{"pipeline_visibility": "Real-time", "admin_time": "-60%", "follow_up_rate": "95%", "revenue_per_rep": "+28%"}',
 'published', 1, 3, NOW()),

('Operational Efficiency Programme for Infrastructure Firm', 'operational-efficiency-infrastructure', 'Bridgeworks Infrastructure', 'Infrastructure',
 'A national infrastructure firm was growing revenue but losing margin. Projects were consistently over budget, approval processes added weeks to timelines, and there was no visibility into which operational changes would have the biggest impact.',
 'We conducted a full process audit, identified five critical bottlenecks, and redesigned the workflows that constrained throughput most. We implemented approval automation, standardised project templates, and built KPI dashboards for project-level performance tracking.',
 'Project delivery timelines shortened by 25%, approval cycles dropped from 14 days to 3, and gross margin improved 8 percentage points. The firm now has continuous improvement embedded in operational cadence.',
 '{"delivery_time": "-25%", "approval_cycle": "3 days", "margin_improvement": "+8pp", "bottlenecks_resolved": "5"}',
 'published', 0, 4, NOW()),

('Market Entry Strategy for Professional Services Firm', 'market-entry-professional-services', 'Blackstone Advisory', 'Professional Services',
 'An established professional services firm in eastern Australia wanted to expand nationally but had no market entry framework. Two previous expansion attempts had stalled due to poor partner selection and no local market understanding.',
 'We conducted market analysis across three target regions, identified and vetted local partnership targets, developed market entry playbooks, and supported the firm through partner negotiations and onboarding. We also built a CRM pipeline to track expansion progress region by region.',
 'Successful market entry in two new regions within 9 months. Three local partnerships established. New region revenue reached $3.2M in the first year. The playbooks and systems now support further expansion without external support.',
 '{"new_regions": "2", "partnerships_established": "3", "first_year_revenue": "$3.2M", "time_to_entry": "9 months"}',
 'published', 0, 5, NOW());

-- Testimonials
INSERT INTO `testimonials` (`name`, `role`, `company`, `quote`, `rating`, `is_featured`, `sort_order`) VALUES
('David Harrington', 'CEO', 'Voltedge Energy', 'Stratify Solutions didn''t just give us a growth strategy—they gave us the partnerships and systems to execute it. Revenue was flat for three years; twelve months later, we''re up 42%. That''s not a slide deck, that''s a result.', 5, 1, 1),
('Dr. Rachel Okonkwo', 'Managing Director', 'Meridian Health Partners', 'The deal origination framework transformed how we approach partnerships. We went from reactive conversations to a structured pipeline that closes at 3x our previous rate. Stratify opened doors we didn''t know existed.', 5, 1, 2),
('Tom Whitfield', 'Head of Sales', 'Apex Property Group', 'Our CRM went from a mess of spreadsheets to a commercial growth engine. Our team now spends time selling, not admining. The automation alone saved us half a day per person per week.', 5, 1, 3),
('Karen Moss', 'COO', 'Bridgeworks Infrastructure', 'Stratify found the bottlenecks we''d been living with for years and fixed them in weeks. Approval cycles went from two weeks to three days. That alone was worth the investment, but the margin improvement sealed it.', 5, 0, 4),
('Michael Tran', 'Founding Partner', 'Blackstone Advisory', 'We tried expanding twice before and stalled both times. Stratify brought the market insight, the partner vetting, and the execution discipline we were missing. Two new regions, $3.2M in year one. Outstanding.', 5, 0, 5);

-- Newsletter subscriber sample
INSERT INTO `newsletter_subscribers` (`email`, `status`) VALUES
('subscriber@example.com', 'active');