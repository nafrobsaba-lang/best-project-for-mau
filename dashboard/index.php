
<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

// Only logged-in users can access the dashboard
require_login();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];

$stats = [];
$recentRequests = [];
$announcements = [];

try {
    // Get dashboard statistics based on user role
    if ($userRole === 'Administrator') {

        $stats['users'] = (int) $pdo->query(
            "SELECT COUNT(*) FROM users"
        )->fetchColumn();

        $stats['requests'] = (int) $pdo->query(
            "SELECT COUNT(*) FROM service_requests"
        )->fetchColumn();

        $stats['announcements'] = (int) $pdo->query(
            "SELECT COUNT(*) FROM announcements WHERE is_published = TRUE"
        )->fetchColumn();

        $stmt = $pdo->query("
            SELECT sr.*, u.full_name,
                   sc.name AS category_name
            FROM service_requests sr
            LEFT JOIN users u ON sr.user_id = u.id
            LEFT JOIN service_categories sc ON sr.category_id = sc.id
            ORDER BY sr.created_at DESC
            LIMIT 5
        ");

    } elseif ($userRole === 'Student') {

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM service_requests
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        $stats['requests'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM service_requests
            WHERE user_id = ? AND status = 'Submitted'
        ");
        $stmt->execute([$userId]);
        $stats['pending'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT sr.*, sc.name AS category_name
            FROM service_requests sr
            LEFT JOIN service_categories sc ON sr.category_id = sc.id
            WHERE sr.user_id = ?
            ORDER BY sr.created_at DESC
            LIMIT 5
        ");
        $stmt->execute([$userId]);

    } elseif ($userRole === 'Staff') {

        $stats['requests'] = (int) $pdo->query(
            "SELECT COUNT(*) FROM service_requests"
        )->fetchColumn();

        $stmt = $pdo->query("
            SELECT sr.*, u.full_name,
                   sc.name AS category_name
            FROM service_requests sr
            LEFT JOIN users u ON sr.user_id = u.id
            LEFT JOIN service_categories sc ON sr.category_id = sc.id
            ORDER BY sr.created_at DESC
            LIMIT 5
        ");

    } else {
        http_response_code(403);
        exit('Access denied.');
    }

    $recentRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get latest published announcements
    $announcementStmt = $pdo->query("
        SELECT title_en, content_en, published_at
        FROM announcements
        WHERE is_published = TRUE
        ORDER BY published_at DESC
        LIMIT 3
    ");

    $announcements = $announcementStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $pageError = 'Unable to load dashboard information.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Mattu Campus Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="../index.php" class="nav-logo">
            <img src="../assets/images/logo.png" alt="Mattu University Logo">
            <span>Digital Campus Hub</span>
        </a>

        <div class="nav-links">
            <span>
                <?= e($userName) ?> (<?= e($userRole) ?>)
            </span>

            <button type="button" id="theme-toggle" class="btn btn-outline">
                🌙 Theme
            </button>

            <a href="../auth/logout.php" class="btn btn-primary">
                Logout
            </a>
        </div>
    </div>
</nav>

<main class="section">

    <h1 class="section-title">
        Welcome, <?= e($userName) ?>!
    </h1>

    <p class="section-subtitle">
        This is your <?= e($userRole) ?> dashboard.
        Manage your campus activities from here.
    </p>

    <?php if (!empty($pageError)): ?>
        <div class="login-error" role="alert">
            <?= e($pageError) ?>
        </div>
    <?php endif; ?>

    <div class="grid-3">

        <?php if ($userRole === 'Administrator'): ?>

            <article class="card">
                <div class="card-icon">👥</div>
                <h3>Total Users</h3>
                <h2><?= $stats['users'] ?? 0 ?></h2>
            </article>

            <article class="card">
                <div class="card-icon">📄</div>
                <h3>Total Requests</h3>
                <h2><?= $stats['requests'] ?? 0 ?></h2>
            </article>

            <article class="card">
                <div class="card-icon">📢</div>
                <h3>Published Announcements</h3>
                <h2><?= $stats['announcements'] ?? 0 ?></h2>
            </article>

        <?php elseif ($userRole === 'Student'): ?>

            <article class="card">
                <div class="card-icon">📄</div>
                <h3>My Requests</h3>
                <h2><?= $stats['requests'] ?? 0 ?></h2>
            </article>

            <article class="card">
                <div class="card-icon">⏳</div>
                <h3>Pending Requests</h3>
                <h2><?= $stats['pending'] ?? 0 ?></h2>
            </article>

        <?php elseif ($userRole === 'Staff'): ?>

            <article class="card">
                <div class="card-icon">📄</div>
                <h3>Total Service Requests</h3>
                <h2><?= $stats['requests'] ?? 0 ?></h2>
            </article>

        <?php endif; ?>

    </div>

    <section class="section">
        <h2 class="section-title">Recent Service Requests</h2>

        <div class="card">
            <?php if (!empty($recentRequests)): ?>

                <?php foreach ($recentRequests as $request): ?>
                    <div style="padding: 15px 0; border-bottom: 1px solid var(--border-light);">
                        <h3><?= e($request['subject']) ?></h3>

                        <p>
                            Reference:
                            <?= e($request['reference_number']) ?>
                        </p>

                        <p>
                            Category:
                            <?= e($request['category_name'] ?? 'N/A') ?>
                        </p>

                        <p>
                            Status:
                            <strong><?= e($request['status']) ?></strong>
                        </p>

                        <?php if ($userRole !== 'Student'): ?>
                            <p>
                                Submitted by:
                                <?= e($request['full_name'] ?? 'Unknown') ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <p>No service requests available yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Latest Announcements</h2>

        <div class="grid-3">
            <?php if (!empty($announcements)): ?>

                <?php foreach ($announcements as $announcement): ?>
                    <article class="card">
                        <div class="card-icon">📢</div>

                        <h3><?= e($announcement['title_en']) ?></h3>

                        <p><?= e($announcement['content_en']) ?></p>

                        <small>
                            <?= e($announcement['published_at']) ?>
                        </small>
                    </article>
                <?php endforeach; ?>

            <?php else: ?>
                <article class="card">
                    <h3>No Announcements Yet</h3>
                    <p>Published campus announcements will appear here.</p>
                </article>
            <?php endif; ?>
        </div>
    </section>

</main>

<footer>
    <div class="footer-bottom">
        &copy; 2026 Mattu University Digital Campus Hub.
        All Rights Reserved.
    </div>
</footer>

<script src="../assets/js/script.js"></script>

</body>
</html>
