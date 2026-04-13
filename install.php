<?php
declare(strict_types=1);

/**
 * Run once in browser to create SQLite DB, tables, uploads dir, and default admin.
 * Delete or rename this file after installation.
 */
require_once __DIR__ . '/includes/config.php';

$lockFile = GEL_DATA_DIR . '/.installed';
if (is_file($lockFile) && !isset($_GET['force'])) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Already installed. Remove data/.installed or add ?force=1 to re-run.\n";
    exit;
}

if (!is_dir(GEL_DATA_DIR)) {
    mkdir(GEL_DATA_DIR, 0755, true);
}
if (!is_dir(GEL_UPLOAD_DIR)) {
    mkdir(GEL_UPLOAD_DIR, 0755, true);
}

$pdo = new PDO('sqlite:' . GEL_DB_PATH, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    excerpt TEXT,
    body TEXT NOT NULL,
    image_path TEXT,
    status TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('draft','published')),
    published_at TEXT,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS comments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    post_id INTEGER NOT NULL REFERENCES posts(id) ON DELETE CASCADE,
    author_name TEXT NOT NULL,
    author_email TEXT NOT NULL,
    body TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending','approved','rejected')),
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS queries (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT,
    subject TEXT,
    message TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'new' CHECK (status IN ('new','read','replied')),
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    author_name TEXT NOT NULL,
    rating INTEGER NOT NULL DEFAULT 5 CHECK (rating BETWEEN 1 AND 5),
    body TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'approved' CHECK (status IN ('pending','approved','rejected')),
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_posts_status ON posts(status);
CREATE INDEX IF NOT EXISTS idx_comments_post ON comments(post_id);
CREATE INDEX IF NOT EXISTS idx_comments_status ON comments(status);
CREATE INDEX IF NOT EXISTS idx_queries_status ON queries(status);
CREATE INDEX IF NOT EXISTS idx_reviews_status ON reviews(status);
SQL;

$pdo->exec($sql);

$defaultUser = 'admin';
$defaultPass = 'ChangeMeNow!2026';
$hash = password_hash($defaultPass, PASSWORD_DEFAULT);

$check = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ((int) $check === 0) {
    $ins = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $ins->execute([$defaultUser, $hash]);
}

$sample = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
if ((int) $sample === 0) {
    $ins = $pdo->prepare(
        'INSERT INTO posts (title, slug, excerpt, body, status, published_at) VALUES (?,?,?,?,?,datetime(\'now\'))'
    );
    $ins->execute([
        'Welcome to Globe Express Logistics',
        'welcome-globe-express-logistics',
        'Established in 2005, we deliver seamless logistics across cities with a 95% satisfaction rate on Sulekha.',
        "<p>Globe Express Logistics has facilitated over <strong>10,000</strong> successful experiences. Our dedicated team manages numerous shifts and covers countless locations—we ensure reliability and efficiency in every move.</p><p>From freight forwarding to full truck load (Canter, container, trailer), we are your partner in Lucknow and beyond.</p>",
        'published',
    ]);
}

$revSample = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
if ((int) $revSample === 0) {
    $ins = $pdo->prepare('INSERT INTO reviews (author_name, rating, body) VALUES (?, ?, ?)');
    $ins->execute(['Rahul Sharma', 5, 'Exceptional service! They handled our office move with extreme care and professionalism.']);
    $ins->execute(['Priya Verma', 5, 'Highly recommended for inter-city logistics. Reliable and on-time delivery every single time.']);
    $ins->execute(['Amit Patel', 4, 'Very good experience with their full truck load service. Communication was clear throughout.']);
}

file_put_contents($lockFile, date('c'));

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Installed — Globe Express Logistics</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 40rem; margin: 2rem auto; padding: 0 1rem; }
        code { background: #eee; padding: 0.2em 0.4em; }
    </style>
</head>
<body>
    <h1>Installation complete</h1>
    <p>Database and folders are ready.</p>
    <p><strong>Admin URL:</strong> <a href="admin/login.php">admin/login.php</a></p>
    <p>Default username: <code><?= htmlspecialchars($defaultUser) ?></code><br>
    Default password: <code><?= htmlspecialchars($defaultPass) ?></code></p>
    <p><strong>Important:</strong> Log in and change the password, then delete or protect <code>install.php</code>.</p>
    <p><a href="index.php">View website</a></p>
</body>
</html>
