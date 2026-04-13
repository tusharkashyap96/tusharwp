<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    gel_redirect('index.php#contact-details');
}

$csrfToken = $_POST['csrf_token'] ?? null;
// Ensure we have a session token to compare against
if (empty($_SESSION['gel_csrf'])) {
    $_SESSION['gel_flash'] = 'Session expired. Please try again.';
    gel_redirect('index.php#contact-details');
}

if (!gel_csrf_verify($csrfToken)) {
    $_SESSION['gel_flash'] = 'Verification failed. Please refresh the page and try again.';
    gel_redirect('index.php#contact-details');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    die('Please fill in all required fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email address.');
}

try {
    $db = gel_db();
    $stmt = $db->prepare('INSERT INTO queries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $email, $phone, $subject, $message]);
    
    // Redirect with success message
    $_SESSION['gel_flash'] = 'Thank you for your query! We will get back to you soon.';
    gel_redirect('index.php#contact-details');
} catch (Exception $e) {
    die('Could not save your query. Please try again later.');
}
