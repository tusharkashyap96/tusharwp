<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}

if (!gel_csrf_verify($_POST['csrf'] ?? null)) {
    header('Location: blog.php');
    exit;
}

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$slug = isset($_POST['slug']) ? trim((string) $_POST['slug']) : '';
$name = isset($_POST['author_name']) ? trim((string) $_POST['author_name']) : '';
$email = isset($_POST['author_email']) ? trim((string) $_POST['author_email']) : '';
$body = isset($_POST['body']) ? trim((string) $_POST['body']) : '';

if ($postId < 1 || $slug === '' || $name === '' || $email === '' || $body === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: blog.php');
    exit;
}

$pdo = gel_db();
$st = $pdo->prepare("SELECT id FROM posts WHERE id = ? AND slug = ? AND status = 'published' LIMIT 1");
$st->execute([$postId, $slug]);
if (!$st->fetch()) {
    header('Location: blog.php');
    exit;
}

$ins = $pdo->prepare(
    'INSERT INTO comments (post_id, author_name, author_email, body, status) VALUES (?,?,?,?,?)'
);
$ins->execute([$postId, $name, $email, $body, 'pending']);

header('Location: post.php?slug=' . rawurlencode($slug) . '&comment=sent#comments');
exit;
