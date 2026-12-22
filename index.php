
<?php
require_once 'includes/functions.php';
require_once 'config/db.php';
require_once 'includes/languages.php';

// Handle language selection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {

    $selected_language = $_POST['language'];
    $supported_languages = get_supported_languages();

    if (array_key_exists($selected_language, $supported_languages)) {

        set_current_language($selected_language);

        // Save selected language in browser for one year
        setcookie(
            'preferred_language',
            $selected_language,
            [
                'expires' => time() + (365 * 24 * 60 * 60),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) &&
                            $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );

        // Save language preference for logged-in users
        if (isset($_SESSION['user_id'])) {
            try {
                $language_stmt = $pdo->prepare("
                    UPDATE users
                    SET preferred_language = :language
                    WHERE id = :user_id
                ");

                $language_stmt->execute([
                    ':language' => $selected_language,
                    ':user_id' => $_SESSION['user_id']
                ]);

            } catch (PDOException $e) {
                error_log($e->getMessage());
            }
        }
    }

    header("Location: index.php");
    exit();
}

// Restore language from browser cookie
if (
    !isset($_SESSION['language']) &&
    !isset($_SESSION['user_lang']) &&
    isset($_COOKIE['preferred_language'])
) {
    set_current_language($_COOKIE['preferred_language']);
}

$current_language = get_current_language();

// Language-specific announcement columns
$title_column = [
    'en' => 'title_en',
    'or' => 'title_or',
    'am' => 'title_am',
    'ti' => 'title_ti'
];

$content_column = [
    'en' => 'content_en',
    'or' => 'content_or',
    'am' => 'content_am',
    'ti' => 'content_ti'
];

$title_field = $title_column[$current_language] ?? 'title_en';
$content_field = $content_column[$current_language] ?? 'content_en';

// Fetch latest published announcements
$announcements = [];

try {
    $stmt = $pdo->query("
        SELECT *
        FROM announcements
        WHERE is_published = TRUE
        ORDER BY published_at DESC
        LIMIT 3
    ");

    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
}

// Helper for announcement translation fallback
function announcement_text($announcement, $field) {

    if (!empty($announcement[$field])) {
        return $announcement[$field];
    }

    $english_field = str_replace(
        [
            'title_or',
            'title_am',
            'title_ti',
            'content_or',
            'content_am',
            'content_ti'
        ],
        [
            'title_en',
            'title_en',
            'title_en',
            'content_en',
            'content_en',
            'content_en'
        ],
        $field
    );

    return $announcement[$english_field] ?? '';
}
?>

<!DOCTYPE html>
<html lang="<?= e($current_language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mattu University | Digital Campus Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVIGATION -->
<nav class="navbar">

    <div class="nav-container">

        <a href="index.php" class="nav-logo">
            <img src="assets/images/logo.png" alt="Mattu University Logo">
            <span>Digital Campus Hub</span>
        </a>

        <div class="nav-links">

            <a href="#home"><?= e(t('home')) ?></a>

            <a href="#announcements">
                <?= e(t('announcements')) ?>
            </a>

            <a href="#services">
                <?= e(t('services')) ?>
            </a>

            <a href="#about">
                <?= e(t('about')) ?>
            </a>

            <!-- LANGUAGE SELECTOR -->
            <form method="POST" action="index.php" class="language-form">

                <select
                    name="language"
                    aria-label="Select language"
                    onchange="this.form.submit()"
                >

                    <?php foreach (get_supported_languages() as $code => $name): ?>

                        <option
                            value="<?= e($code) ?>"
                            <?= $current_language === $code ? 'selected' : '' ?>
                        >
                            <?= e($name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </form>

            <button
                id="theme-toggle"
                class="btn btn-outline"
                type="button"
            >
                🌙 Theme
            </button>

            <a href="auth/login.php" class="btn btn-primary">
                <?= e(t('login')) ?>
            </a>

        </div>

        <button
            class="mobile-menu-toggle"
            id="mobile-menu-toggle"
            aria-label="Open navigation menu"
            aria-expanded="false"
        >
            ☰
        </button>

    </div>

</nav>


<!-- HERO SECTION -->
<section id="home" class="hero">

    <div class="hero-content reveal">

        <h1>
            <?= e(t('welcome')) ?>
        </h1>

        <p>
            <?= e(t('hero_description')) ?>
        </p>

        <div>

            <a href="auth/login.php" class="btn btn-primary">
                <?= e(t('login')) ?>
            </a>

            <a href="#announcements" class="btn btn-outline">
                <?= e(t('announcements')) ?>
            </a>

        </div>

    </div>

</section>


<!-- ANNOUNCEMENTS SECTION -->
<section id="announcements" class="section">

    <h2 class="section-title reveal">
        <?= e(t('latest_announcements')) ?>
    </h2>

    <p class="section-subtitle reveal">
        <?= e(t('announcement_description')) ?>
    </p>

    <div class="grid-3">

        <?php if (!empty($announcements)): ?>

            <?php foreach ($announcements as $announcement): ?>

                <article class="card reveal">

                    <div class="card-icon">📢</div>

                    <h3>
                        <?= e(announcement_text($announcement, $title_field)) ?>
                    </h3>

                    <p>
                        <?= e(announcement_text($announcement, $content_field)) ?>
                    </p>

                    <small>
                        <?= e($announcement['published_at'] ?? '') ?>
                    </small>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="card reveal">

                <div class="card-icon">📢</div>

                <h3>
                    <?= e(t('welcome')) ?>
                </h3>

                <p>
                    <?= e(t('no_announcements')) ?>
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- CAMPUS SERVICES -->
<section id="services" class="section">

    <h2 class="section-title reveal">
        <?= e(t('campus_services')) ?>
    </h2>

    <p class="section-subtitle reveal">
        <?= e(t('services_description')) ?>
    </p>

    <div class="grid-3">

        <article class="card reveal stagger-1">

            <div class="card-icon">📄</div>

            <h3>
                <?= e(t('service_requests')) ?>
            </h3>

            <p>
                <?= e(t('service_requests_description')) ?>
            </p>

        </article>

        <article class="card reveal stagger-2">

            <div class="card-icon">📢</div>

            <h3>
                <?= e(t('announcements')) ?>
            </h3>

            <p>
                <?= e(t('announcements_description')) ?>
            </p>

        </article>

        <article class="card reveal stagger-3">

            <div class="card-icon">🏢</div>

            <h3>
                <?= e(t('office_directory')) ?>
            </h3>

            <p>
                <?= e(t('office_directory_description')) ?>
            </p>

        </article>

    </div>

</section>


<!-- ABOUT SECTION -->
<section
    id="about"
    class="section"
    style="background: var(--bg-white);
           border-radius: var(--radius-lg);
           margin: 2rem auto;"
>

    <h2 class="section-title reveal">
        <?= e(t('about_hub')) ?>
    </h2>

    <p class="section-subtitle reveal">
        <?= e(t('about_description')) ?>
    </p>

    <h2 class="section-title reveal">
        <?= e(t('how_it_works')) ?>
    </h2>

    <div class="grid-3" style="margin-top: 3rem;">

        <div class="reveal stagger-1" style="text-align: center;">

            <h3 style="color: var(--primary-green);
                       font-size: 3rem;">1</h3>

            <h4><?= e(t('submit_request')) ?></h4>

            <p style="color: var(--text-muted);">
                <?= e(t('submit_request_description')) ?>
            </p>

        </div>

        <div class="reveal stagger-2" style="text-align: center;">

            <h3 style="color: var(--primary-green);
                       font-size: 3rem;">2</h3>

            <h4><?= e(t('track_progress')) ?></h4>

            <p style="color: var(--text-muted);">
                <?= e(t('track_progress_description')) ?>
            </p>

        </div>

        <div class="reveal stagger-3" style="text-align: center;">

            <h3 style="color: var(--primary-green);
                       font-size: 3rem;">3</h3>

            <h4><?= e(t('receive_updates')) ?></h4>

            <p style="color: var(--text-muted);">
                <?= e(t('receive_updates_description')) ?>
            </p>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer>

    <div class="footer-content">

        <div>

            <h3 style="color: white; margin-bottom: 1rem;">
                Mattu University
            </h3>

            <p style="color: rgba(255,255,255,0.7);">
                <?= e(t('footer_description')) ?>
            </p>

        </div>

        <div>

            <h4 style="color: white; margin-bottom: 1rem;">
                <?= e(t('quick_links')) ?>
            </h4>

            <ul style="list-style: none;
                       color: rgba(255,255,255,0.7);">

                <li>
                    <a href="#home"><?= e(t('home')) ?></a>
                </li>

                <li>
                    <a href="#announcements">
                        <?= e(t('announcements')) ?>
                    </a>
                </li>

                <li>
                    <a href="#services">
                        <?= e(t('services')) ?>
                    </a>
                </li>

                <li>
                    <a href="auth/login.php">
                        <?= e(t('login')) ?>
                    </a>
                </li>

            </ul>

        </div>

        <div>

            <h4 style="color: white; margin-bottom: 1rem;">
                <?= e(t('contact')) ?>
            </h4>

            <p style="color: rgba(255,255,255,0.7);">
                Department of Computer Science<br>
                Mattu, Ethiopia
            </p>

        </div>

    </div>

    <div class="footer-bottom">

        &copy; 2026 Mattu University Digital Campus Hub.

        <?= e(t('all_rights_reserved')) ?>

    </div>

</footer>


<script src="assets/js/script.js"></script>

</body>
</html>
