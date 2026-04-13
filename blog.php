<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = gel_db();
$posts = $pdo->query(
    "SELECT id, title, slug, excerpt, image_path, published_at FROM posts WHERE status = 'published' ORDER BY datetime(published_at) DESC, id DESC"
)->fetchAll();

$pageTitle = 'Blog';
require_once __DIR__ . '/includes/layout_public_header.php';
?>

<section class="gel-page-head glass-panel">
    <div class="gel-section-inner">
        <h1>Blog &amp; updates</h1>
        <p class="gel-muted">News and insights from <?= gel_h(SITE_NAME) ?>.</p>
    </div>
</section>

<section class="gel-section">
    <div class="gel-section-inner gel-blog-grid">
        <?php if (!$posts): ?>
            <p>No posts yet. Check back soon.</p>
        <?php else: ?>
            <?php foreach ($posts as $p): ?>
                <article class="gel-blog-card glass-panel">
                    <?php if (!empty($p['image_path'])): ?>
                        <a href="post.php?slug=<?= gel_h($p['slug']) ?>" class="gel-blog-thumb">
                            <img src="<?= gel_h($p['image_path']) ?>" alt="" loading="lazy" width="640" height="360">
                        </a>
                    <?php endif; ?>
                    <div class="gel-blog-card-body">
                        <time class="gel-muted" datetime="<?= gel_h($p['published_at'] ?? '') ?>"><?= gel_h($p['published_at'] ?? '') ?></time>
                        <h2><a href="post.php?slug=<?= gel_h($p['slug']) ?>"><?= gel_h($p['title']) ?></a></h2>
                        <?php if ($p['excerpt']): ?>
                            <p><?= gel_h($p['excerpt']) ?></p>
                        <?php endif; ?>
                        <a href="post.php?slug=<?= gel_h($p['slug']) ?>" class="gel-readmore">Read post</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/layout_public_footer.php'; ?>
