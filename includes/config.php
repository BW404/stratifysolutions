<?php
/* ============================================
   STRATIFY SOLUTIONS - Configuration
   ============================================ */

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'stratify_solutions');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site
define('SITE_URL', 'http://localhost/stratifysolutions');
define('SITE_NAME', 'Stratify Solutions');
define('SITE_TAGLINE', 'We Turn Strategy Into Revenue');
define('SITE_EMAIL', 'info@stratifysolutions.com.au');
define('SITE_PHONE', '+61 490 508 718');
define('SITE_LOCATION', 'All Australia');

// Uploads
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Session
define('SESSION_LIFETIME', 3600); // 1 hour

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);