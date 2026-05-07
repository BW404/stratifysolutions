<?php
require_once __DIR__ . '/../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $db = Database::getInstance();
            // Check if already subscribed
            $existing = $db->fetch("SELECT id FROM newsletter_subscribers WHERE email = ?", [$email]);
            if (!$existing) {
                $db->insert('newsletter_subscribers', ['email' => $email]);
            }
        } catch (Exception $e) {
            // Silently fail
        }
    }
}

// Redirect back
$referer = $_SERVER['HTTP_REFERER'] ?? SITE_URL . '/index.php';
header('Location: ' . $referer);
exit;