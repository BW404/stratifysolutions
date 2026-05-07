<?php
require_once __DIR__ . '/../includes/database.php';

$message_sent = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (empty($message)) $errors[] = 'Message is required.';

    if (empty($errors)) {
        try {
            $db = Database::getInstance();
            $db->insert('contact_messages', [
                'name' => $name,
                'email' => $email,
                'company' => $company ?: null,
                'phone' => $phone ?: null,
                'service' => $service ?: null,
                'message' => $message,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
            $message_sent = true;
        } catch (Exception $e) {
            $errors[] = 'Something went wrong. Please try again later.';
        }
    }
}