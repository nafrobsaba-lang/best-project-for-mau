
<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/languages.php';

// Only logged-in users can access the dashboard
require_login();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];

// Dashboard translations
$dashboardTranslations = [

    'en' => [
        'welcome' => 'Welcome',
        'dashboard_intro' => 'This is your dashboard. Manage your campus activities from here.',
        'total_users' => 'Total Users',
        'total_requests' => 'Total Requests',
        'published_announcements' => 'Published Announcements',
        'my_requests' => 'My Requests',
        'pending_requests' => 'Pending Requests',
        'total_service_requests' => 'Total Service Requests',
        'recent_requests' => 'Recent Service Requests',
        'latest_announcements' => 'Latest Announcements',
        'reference' => 'Reference',
        'category' => 'Category',
        'status' => 'Status',
        'submitted_by' => 'Submitted by',
        'no_requests' => 'No service requests available yet.',
        'no_announcements' => 'No Announcements Yet',
        'announcements_empty' => 'Published campus announcements will appear here.',
        'theme' => 'Theme',
        'logout' => 'Logout',
        'home' => 'Home',
        'administrator' => 'Administrator',
        'student' => 'Student',
        'staff' => 'Staff',
        'error' => 'Unable to load dashboard information.',
        'access_denied' => 'Access denied.',
        'submitted' => 'Submitted',
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
        'submit_service_request' => 'Submit Service Request',
        'request_action_description' => 'Request a university service and track its progress directly from your dashboard.',
        'open_staff_dashboard' => 'Open Staff Dashboard',
        'staff_dashboard_description' => 'View student requests, update their status and respond to students.'
    ],

    'or' => [
        'welcome' => 'Baga Nagaan Dhuftan',
        'dashboard_intro' => 'Kun daashboordii keessan. Hojiiwwan mooraa keessan as irraa bulchaa.',
        'total_users' => 'Baay’ina Fayyadamtootaa',
        'total_requests' => 'Baay’ina Gaaffiiwwanii',
        'published_announcements' => 'Beeksisawwan Maxxanfaman',
        'my_requests' => 'Gaaffiiwwan Koo',
        'pending_requests' => 'Gaaffiiwwan Eegamaa Jiran',
        'total_service_requests' => 'Gaaffiiwwan Tajaajilaa Waliigalaa',
        'recent_requests' => 'Gaaffiiwwan Tajaajilaa Dhiheenya',
        'latest_announcements' => 'Beeksisawwan Haaraa',
        'reference' => 'Lakkoofsa Wabii',
        'category' => 'Ramaddii',
        'status' => 'Haala',
        'submitted_by' => 'Kan Dhiyeesse',
        'no_requests' => 'Ammaaf gaaffiin tajaajilaa hin jiru.',
        'no_announcements' => 'Beeksisni Hin Jiru',
        'announcements_empty' => 'Beeksisawwan mooraa maxxanfaman asitti ni mul’atu.',
        'theme' => 'Bifa',
        'logout' => 'Ba’i',
        'home' => 'Mana',
        'administrator' => 'Bulchaa',
        'student' => 'Barataa',
        'staff' => 'Hojjetaa',
        'error' => 'Odeeffannoo daashboordii fe’uun hin danda’amne.',
        'access_denied' => 'Hayyamni hin kennamne.',
        'submitted' => 'Dhiyaateera',
        'pending' => 'Eegamaa Jira',
        'approved' => 'Mirkanaa’eera',
        'rejected' => 'Kufaa Ta’eera',
        'completed' => 'Xumurameera',
        'submit_service_request' => 'Gaaffii Tajaajilaa Dhiyeessi',
        'request_action_description' => 'Tajaajila yunivarsiitii gaafadhaa; adeemsa gaaffii keessanii daashboordii irraa hordofaa.',
        'open_staff_dashboard' => 'Daashboordii Hojjetaa Bani',
        'staff_dashboard_description' => 'Gaaffii barattootaa ilaali, haala isaanii jijjiiri, deebii kenni.'
    ],

    'am' => [
        'welcome' => 'እንኳን ደህና መጡ',
        'dashboard_intro' => 'ይህ ዳሽቦርድዎ ነው። የካምፓስ እንቅስቃሴዎችዎን ከዚህ ያስተዳድሩ።',
        'total_users' => 'ጠቅላላ ተጠቃሚዎች',
        'total_requests' => 'ጠቅላላ ጥያቄዎች',
        'published_announcements' => 'የታተሙ ማስታወቂያዎች',
        'my_requests' => 'የእኔ ጥያቄዎች',
        'pending_requests' => 'በመጠባበቅ ላይ ያሉ ጥያቄዎች',
        'total_service_requests' => 'ጠቅላላ የአገልግሎት ጥያቄዎች',
        'recent_requests' => 'የቅርብ ጊዜ የአገልግሎት ጥያቄዎች',
        'latest_announcements' => 'የቅርብ ጊዜ ማስታወቂያዎች',
        'reference' => 'የማጣቀሻ ቁጥር',
        'category' => 'ምድብ',
        'status' => 'ሁኔታ',
        'submitted_by' => 'ያቀረበው',
        'no_requests' => 'እስካሁን ምንም የአገልግሎት ጥያቄ የለም።',
        'no_announcements' => 'ማስታወቂያ የለም',
        'announcements_empty' => 'የታተሙ የካምፓስ ማስታወቂያዎች እዚህ ይታያሉ።',
        'theme' => 'ገጽታ',
        'logout' => 'ውጣ',
        'home' => 'መነሻ',
        'administrator' => 'አስተዳዳሪ',
        'student' => 'ተማሪ',
        'staff' => 'ሰራተኛ',
        'error' => 'የዳሽቦርድ መረጃን መጫን አልተቻለም።',
        'access_denied' => 'መዳረሻ አልተፈቀደም።',
        'submitted' => 'ቀርቧል',
        'pending' => 'በመጠባበቅ ላይ',
        'approved' => 'ጸድቋል',
        'rejected' => 'ውድቅ ተደርጓል',
        'completed' => 'ተጠናቋል',
        'submit_service_request' => 'የአገልግሎት ጥያቄ ያቅርቡ',
        'request_action_description' => 'የዩኒቨርሲቲ አገልግሎት ይጠይቁ፤ የጥያቄዎን ሂደት ከዳሽቦርድዎ ይከታተሉ።',
        'open_staff_dashboard' => 'የሰራተኛ ዳሽቦርድ ክፈት',
        'staff_dashboard_description' => 'የተማሪዎችን ጥያቄዎች ይመልከቱ፣ ሁኔታቸውን ያዘምኑ።'
    ],

    'ti' => [
        'welcome' => 'እንቋዕ ብደሓን መፃእኩም',
        'dashboard_intro' => 'እዚ ዳሽቦርድኩም እዩ። ንንጥፈታት ካምፓስኩም ካብዚ ኣመሓድሩ።',
        'total_users' => 'ጠቕላላ ተጠቀምቲ',
        'total_requests' => 'ጠቕላላ ሕቶታት',
        'published_announcements' => 'ዝተሓትሙ ምልክታታት',
        'my_requests' => 'ሕቶታተይ',
        'pending_requests' => 'ኣብ ትጽቢት ዘለዉ ሕቶታት',
        'total_service_requests' => 'ጠቕላላ ሕቶታት ኣገልግሎት',
        'recent_requests' => 'ናይ ቀረባ ግዜ ሕቶታት ኣገልግሎት',
        'latest_announcements' => 'ሓደሽቲ ምልክታታት',
        'reference' => 'ቁጽሪ መወከሲ',
        'category' => 'ምድብ',
        'status' => 'ኩነታት',
        'submitted_by' => 'ዘቕረቦ',
        'no_requests' => 'ክሳብ ሕጂ ሕቶታት ኣገልግሎት የለዉን።',
        'no_announcements' => 'ምልክታታት የለዉን',
        'announcements_empty' => 'ዝተሓትሙ ምልክታታት ካምፓስ ኣብዚ ክርኣዩ እዮም።',
        'theme' => 'ቅርጺ',
        'logout' => 'ውፃእ',
        'home' => 'መበገሲ',
        'administrator' => 'ኣመሓዳሪ',
        'student' => 'ተማሃራይ',
        'staff' => 'ሰራሕተኛ',
        'error' => 'ሓበሬታ ዳሽቦርድ ምጽዓን ኣይተኻእለን።',
        'access_denied' => 'ፍቓድ የብልኩምን።',
        'submitted' => 'ቀሪቡ',
        'pending' => 'ኣብ ትጽቢት',
        'approved' => 'ጸዲቑ',
        'rejected' => 'ተነጺጉ',
        'completed' => 'ተዛዚሙ',
        'submit_service_request' => 'ሕቶ ኣገልግሎት ኣቕርብ',
        'request_action_description' => 'ኣገልግሎት ዩኒቨርሲቲ ሕተቱ፤ ምዕባለ ሕቶኹም ካብ ዳሽቦርድኩም ተኸታተሉ።',
        'open_staff_dashboard' => 'ዳሽቦርድ ሰራሕተኛ ክፈት',
        'staff_dashboard_description' => 'ሕቶታት ተማሃሮ ርአዩ፣ ኩነታቶም ኣሐድሱ።'
    ]
];

// Handle language change
$supportedLanguages = get_supported_languages();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        die('Invalid security token. Please refresh the page.');
    }

    $newLanguage = $_POST['language'];

    if (array_key_exists($newLanguage, $supportedLanguages)) {

        set_current_language($newLanguage);

        $updateLanguage = $pdo->prepare("
            UPDATE users
            SET preferred_language = ?
            WHERE id = ?
        ");

        $updateLanguage->execute([$newLanguage, $userId]);
    }

    header('Location: index.php');
    exit();
}

// Get selected language
$currentLanguage = get_current_language();
$dt = $dashboardTranslations[$currentLanguage] ?? $dashboardTranslations['en'];

$userRoleKey = strtolower($userRole);
$translatedRole = $dt[$userRoleKey] ?? $userRole;

// Theme button translations
$themeButtonTranslations = [
    'en' => [
        'dark' => '🌙 Dark Mode',
        'light' => '☀️ Light Mode'
    ],
    'or' => [
        'dark' => '🌙 Haala Dukkanaa',
        'light' => '☀️ Haala Ifaa'
    ],
    'am' => [
        'dark' => '🌙 ጨለማ ሁኔታ',
        'light' => '☀️ ብርሃን ሁኔታ'
    ],
    'ti' => [
        'dark' => '🌙 ጸልማት ሁነታ',
        'light' => '☀️ ብርሃን ሁነታ'
    ]
];

$themeTexts = $themeButtonTranslations[$currentLanguage]
    ?? $themeButtonTranslations['en'];

$stats = [];
$recentRequests = [];
$announcements = [];
$pageError = '';

try {

    // Dashboard statistics based on user role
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

        // Count requests assigned to this staff member's office
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM service_requests
            WHERE office_id = (
                SELECT office_id
                FROM users
                WHERE id = ?
            )
        ");
        $stmt->execute([$userId]);

        $stats['requests'] = (int) $stmt->fetchColumn();

        // Get recent requests from the assigned office only
        $stmt = $pdo->prepare("
            SELECT sr.*, u.full_name,
                   sc.name AS category_name
            FROM service_requests sr
            LEFT JOIN users u ON sr.user_id = u.id
            LEFT JOIN service_categories sc ON sr.category_id = sc.id
            WHERE sr.office_id = (
                SELECT office_id
                FROM users
                WHERE id = ?
            )
            ORDER BY sr.created_at DESC
            LIMIT 5
        ");

        $stmt->execute([$userId]);

    } else {
        http_response_code(403);
        exit(e($dt['access_denied']));
    }

    $recentRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Select announcement language using a safe column mapping
    $announcementColumns = [
        'en' => ['title_en', 'content_en'],
        'or' => ['title_or', 'content_or'],
        'am' => ['title_am', 'content_am'],
        'ti' => ['title_ti', 'content_ti']
    ];

    [$titleColumn, $contentColumn] =
        $announcementColumns[$currentLanguage] ?? $announcementColumns['en'];

    $announcementSql = "
        SELECT
            COALESCE(NULLIF($titleColumn, ''), title_en) AS display_title,
            COALESCE(NULLIF($contentColumn, ''), content_en) AS display_content,
            published_at
        FROM announcements
        WHERE is_published = TRUE
        ORDER BY published_at DESC
        LIMIT 3
    ";

    $announcementStmt = $pdo->query($announcementSql);
    $announcements = $announcementStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $pageError = $dt['error'];
}
?>

<!DOCTYPE html>
<html lang="<?= e($currentLanguage) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e(t('dashboard')) ?> | Mattu Campus Hub</title>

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
                <?= e($userName) ?> (<?= e($translatedRole) ?>)
            </span>

            <!-- Language selector -->
            <form method="POST" action="index.php" style="display:inline-flex; align-items:center;">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(generate_csrf_token()) ?>"
                >

                <select
                    name="language"
                    aria-label="Select language"
                    onchange="this.form.submit()"
                    style="
                        padding: 10px;
                        border-radius: 8px;
                        border: 1px solid var(--border-light);
                        background: var(--bg-white);
                        color: var(--text-dark);
                        cursor: pointer;
                    "
                >
                    <?php foreach ($supportedLanguages as $code => $languageName): ?>
                        <option
                            value="<?= e($code) ?>"
                            <?= $currentLanguage === $code ? 'selected' : '' ?>
                        >
                            <?= e($languageName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            </form>

            <!-- Translated theme button -->
            <button
                type="button"
                id="theme-toggle"
                class="btn btn-outline"
                data-dark-text="<?= e($themeTexts['dark']) ?>"
                data-light-text="<?= e($themeTexts['light']) ?>"
            >
                <?= e($themeTexts['dark']) ?>
            </button>

            <a href="../auth/logout.php" class="btn btn-primary">
                <?= e($dt['logout']) ?>
            </a>

        </div>
    </div>
</nav>

<main class="section">

    <h1 class="section-title">
        <?= e($dt['welcome']) ?>, <?= e($userName) ?>!
    </h1>

    <p class="section-subtitle">
        <?= e($dt['dashboard_intro']) ?>
    </p>

    <?php if ($pageError !== ''): ?>
        <div class="login-error" role="alert">
            <?= e($pageError) ?>
        </div>
    <?php endif; ?>

    <div class="grid-3">

        <?php if ($userRole === 'Administrator'): ?>

            <article class="card">
                <div class="card-icon">👥</div>
                <h3><?= e($dt['total_users']) ?></h3>
                <h2><?= $stats['users'] ?? 0 ?></h2>
            </article>

            <article class="card">
                <div class="card-icon">📄</div>
                <h3><?= e($dt['total_requests']) ?></h3>
                <h2><?= $stats['requests'] ?? 0 ?></h2>
            </article>

            <article class="card">
                <div class="card-icon">📢</div>
                <h3><?= e($dt['published_announcements']) ?></h3>
                <h2><?= $stats['announcements'] ?? 0 ?></h2>
            </article>

        <?php elseif ($userRole === 'Student'): ?>

            <article class="card">
                <div class="card-icon">📄</div>
                <h3><?= e($dt['my_requests']) ?></h3>
                <h2><?= $stats['requests'] ?? 0 ?></h2>
            </article>

            <article class="card">
                <div class="card-icon">⏳</div>
                <h3><?= e($dt['pending_requests']) ?></h3>
                <h2><?= $stats['pending'] ?? 0 ?></h2>
            </article>

        <?php elseif ($userRole === 'Staff'): ?>

            <article class="card">
                <div class="card-icon">📄</div>
                <h3><?= e($dt['total_service_requests']) ?></h3>
                <h2><?= $stats['requests'] ?? 0 ?></h2>
            </article>

        <?php endif; ?>

    </div>

    <!-- Modern Student Service Request Action -->
    <?php if ($userRole === 'Student'): ?>

        <section class="student-request-action" aria-labelledby="request-action-title">

            <div class="request-action-content">

                <div class="request-action-icon" aria-hidden="true">📋</div>

                <div class="request-action-text">
                    <h3 id="request-action-title">
                        <?= e($dt['submit_service_request']) ?>
                    </h3>

                    <p>
                        <?= e($dt['request_action_description']) ?>
                    </p>
                </div>

            </div>

            <a href="requests/create.php" class="request-action-button">
                <span aria-hidden="true">+</span>
                <?= e($dt['submit_service_request']) ?>
                <span class="request-action-arrow" aria-hidden="true">→</span>
            </a>

        </section>

    <?php endif; ?>

    <!-- Staff Dashboard Action -->
    <?php if ($userRole === 'Staff'): ?>

        <section class="student-request-action"
                 aria-labelledby="staff-action-title">

            <div class="request-action-content">

                <div class="request-action-icon" aria-hidden="true">
                    🏢
                </div>

                <div class="request-action-text">

                    <h3 id="staff-action-title">
                        <?= e($dt['open_staff_dashboard']) ?>
                    </h3>

                    <p>
                        <?= e($dt['staff_dashboard_description']) ?>
                    </p>

                </div>

            </div>

            <a href="staff/index.php" class="request-action-button">

                <?= e($dt['open_staff_dashboard']) ?>

                <span class="request-action-arrow" aria-hidden="true">
                    →
                </span>

            </a>

        </section>

    <?php endif; ?>

    <section class="section">

        <h2 class="section-title">
            <?= e($dt['recent_requests']) ?>
        </h2>

        <div class="card">

            <?php if (!empty($recentRequests)): ?>

                <?php foreach ($recentRequests as $request): ?>

                    <div style="padding: 15px 0; border-bottom: 1px solid var(--border-light);">

                        <h3><?= e($request['subject']) ?></h3>

                        <p>
                            <?= e($dt['reference']) ?>:
                            <?= e($request['reference_number']) ?>
                        </p>

                        <p>
                            <?= e($dt['category']) ?>:
                            <?= e($request['category_name'] ?? 'N/A') ?>
                        </p>

                        <p>
                            <?= e($dt['status']) ?>:
                            <strong>
                                <?= e($dt[strtolower($request['status'])] ?? $request['status']) ?>
                            </strong>
                        </p>

                        <?php if ($userRole !== 'Student'): ?>

                            <p>
                                <?= e($dt['submitted_by']) ?>:
                                <?= e($request['full_name'] ?? 'Unknown') ?>
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p><?= e($dt['no_requests']) ?></p>

            <?php endif; ?>

        </div>

    </section>

    <section class="section">

        <h2 class="section-title">
            <?= e($dt['latest_announcements']) ?>
        </h2>

        <div class="grid-3">

            <?php if (!empty($announcements)): ?>

                <?php foreach ($announcements as $announcement): ?>

                    <article class="card">

                        <div class="card-icon">📢</div>

                        <h3><?= e($announcement['display_title']) ?></h3>

                        <p><?= e($announcement['display_content']) ?></p>

                        <small>
                            <?= e($announcement['published_at']) ?>
                        </small>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <article class="card">
                    <h3><?= e($dt['no_announcements']) ?></h3>
                    <p><?= e($dt['announcements_empty']) ?></p>
                </article>

            <?php endif; ?>

        </div>

    </section>

</main>

<footer>
    <div class="footer-bottom">
        &copy; 2026 Mattu University Digital Campus Hub.
        <?= e(t('all_rights_reserved')) ?>
    </div>
</footer>

<script src="../assets/js/script.js"></script>

</body>
</html>
