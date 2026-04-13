<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    gel_redirect('index.php#contact-details');
}

$csrfToken = $_POST['csrf_token'] ?? null;
// Ensure we have a session token to compare against
if (empty($_SESSION['gel_csrf'])) {
    // If for some reason the session is lost, we should redirect back instead of dying
    $_SESSION['gel_flash'] = 'Session expired. Please try again.';
    gel_redirect('index.php#contact-details');
}

if (!gel_csrf_verify($csrfToken)) {
    // Log the error or be more descriptive
    $_SESSION['gel_flash'] = 'Verification failed. Please refresh the page and try again.';
    gel_redirect('index.php#contact-details');
}

$author_name = trim($_POST['author_name'] ?? '');
$rating = (int) ($_POST['rating'] ?? 5);
$body = trim($_POST['body'] ?? '');

if ($author_name === '' || $body === '') {
    die('Please fill in all required fields.');
}

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}

try {
    $db = gel_db();
    $stmt = $db->prepare('INSERT INTO reviews (author_name, rating, body, status) VALUES (?, ?, ?, ?)');
    // Set to 'pending' for admin moderation
    $stmt->execute([$author_name, $rating, $body, 'pending']);
    
    $_SESSION['gel_flash'] = 'Thank you for your review! It will be visible after admin approval.';
    gel_redirect('index.php#contact-details');
} catch (Exception $e) {
    die('Could not save your review. Please try again later.');
}
