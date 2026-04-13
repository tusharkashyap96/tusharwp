<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
if ($slug === '') {
    header('HTTP/1.1 404 Not Found');
    echo 'Not found';
    exit;
}

$pdo = gel_db();
$st = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published' LIMIT 1");
$st->execute([$slug]);
$post = $st->fetch();
if (!$post) {
    header('HTTP/1.1 404 Not Found');
    echo 'Not found';
    exit;
}

$msg = '';
if (!empty($_GET['comment'])) {
    $msg = $_GET['comment'] === 'sent' ? 'Thank you. Your comment is awaiting moderation.' : '';
}

$cst = $pdo->prepare(
    "SELECT author_name, body, created_at FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY datetime(created_at) ASC"
);
$cst->execute([(int) $post['id']]);
$comments = $cst->fetchAll();

$pageTitle = $post['title'];
require_once __DIR__ . '/includes/layout_public_header.php';
?>

<article class="gel-post">
    <header class="gel-post-head glass-panel">
        <div class="gel-section-inner gel-post-head-inner">
            <p class="gel-muted"><a href="blog.php">Blog</a> · <time datetime="<?= gel_h($post['published_at'] ?? '') ?>"><?= gel_h($post['published_at'] ?? '') ?></time></p>
            <h1><?= gel_h($post['title']) ?></h1>
            <?php if (!empty($post['excerpt'])): ?>
                <p class="gel-lead"><?= gel_h($post['excerpt']) ?></p>
            <?php endif; ?>
        </div>
    </header>
    <div class="gel-section-inner gel-post-body">
        <?php if (!empty($post['image_path'])): ?>
            <figure class="gel-post-feature">
                <img src="<?= gel_h($post['image_path']) ?>" alt="" width="1200" height="675" loading="eager">
            </figure>
        <?php endif; ?>
        <div class="gel-post-content glass-panel">
            <?= $post['body'] /* trusted admin HTML */ ?>
        </div>
    </div>
</article>

<section class="gel-section" id="comments">
    <div class="gel-section-inner">
        <h2>Comments</h2>
        <?php if ($msg): ?>
            <p class="gel-notice"><?= gel_h($msg) ?></p>
        <?php endif; ?>

        <?php if (!$comments): ?>
            <p class="gel-muted">No approved comments yet. Be the first to share your thoughts.</p>
        <?php else: ?>
            <ul class="gel-comment-list">
                <?php foreach ($comments as $c): ?>
                    <li class="gel-comment glass-panel">
                        <strong><?= gel_h($c['author_name']) ?></strong>
                        <time class="gel-muted" datetime="<?= gel_h($c['created_at']) ?>"><?= gel_h($c['created_at']) ?></time>
                        <p><?= nl2br(gel_h($c['body'])) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div class="gel-comment-form-wrap glass-panel">
            <h3>Leave a comment</h3>
            <form method="post" action="comment_submit.php" class="gel-form">
                <input type="hidden" name="csrf" value="<?= gel_h(gel_csrf_token()) ?>">
                <input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
                <input type="hidden" name="slug" value="<?= gel_h($post['slug']) ?>">
                <label>Name <input name="author_name" required maxlength="120" autocomplete="name"></label>
                <label>Email <input type="email" name="author_email" required maxlength="200" autocomplete="email"></label>
                <label>Comment <textarea name="body" required rows="5" maxlength="4000"></textarea></label>
                <button type="submit" class="gel-btn gel-btn-primary">Submit</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/layout_public_footer.php'; ?>
