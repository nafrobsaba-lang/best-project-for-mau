<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/languages.php';

require_login();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];

/* =========================
   DASHBOARD TRANSLATIONS
========================= */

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
        'notifications' => 'Notifications',
        'no_notifications' => 'No notifications yet.',
        'reference' => 'Reference',
        'category' => 'Category',
        'status' => 'Status',
        'submitted_by' => 'Submitted by',
        'no_requests' => 'No service requests available yet.',
        'no_announcements' => 'No Announcements Yet',
        'announcements_empty' => 'Published campus announcements will appear here.',
        'logout' => 'Logout',
        'administrator' => 'Administrator',
        'student' => 'Student',
        'staff' => 'Staff',
        'error' => 'Unable to load dashboard information.',
        'access_denied' => 'Access denied.',
        'submitted' => 'Submitted',
        'under review' => 'Under Review',
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
        'submit_service_request' => 'Submit Service Request',
        'request_action_description' => 'Request a university service and track its progress directly from your dashboard.',
        'open_staff_dashboard' => 'Open Staff Dashboard',
        'staff_dashboard_description' => 'View student requests, update their status and respond to students.',
        'announcement_management' => 'Manage Announcements',
        'announcement_management_description' => 'Publish new campus announcements and upload announcement images.'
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
        'notifications' => 'Beeksisa',
        'no_notifications' => 'Ammaaf beeksisni hin jiru.',
        'reference' => 'Lakkoofsa Wabii',
        'category' => 'Ramaddii',
        'status' => 'Haala',
        'submitted_by' => 'Kan Dhiyeesse',
        'no_requests' => 'Ammaaf gaaffiin tajaajilaa hin jiru.',
        'no_announcements' => 'Beeksisni Hin Jiru',
        'announcements_empty' => 'Beeksisawwan mooraa maxxanfaman asitti ni mul’atu.',
        'logout' => 'Ba’i',
        'administrator' => 'Bulchaa',
        'student' => 'Barataa',
        'staff' => 'Hojjetaa',
        'error' => 'Odeeffannoo daashboordii fe’uun hin danda’amne.',
        'access_denied' => 'Hayyamni hin kennamne.',
        'submitted' => 'Dhiyaateera',
        'under review' => 'Qoratamaa Jira',
        'pending' => 'Eegamaa Jira',
        'approved' => 'Mirkanaa’eera',
        'rejected' => 'Kufaa Ta’eera',
        'completed' => 'Xumurameera',
        'submit_service_request' => 'Gaaffii Tajaajilaa Dhiyeessi',
        'request_action_description' => 'Tajaajila yunivarsiitii gaafadhaa; adeemsa gaaffii keessanii daashboordii irraa hordofaa.',
        'open_staff_dashboard' => 'Daashboordii Hojjetaa Bani',
        'staff_dashboard_description' => 'Gaaffii barattootaa ilaali, haala isaanii jijjiiri, deebii kenni.',
        'announcement_management' => 'Beeksisawwan Bulchi',
        'announcement_management_description' => 'Beeksisa haaraa maxxansi, suuraawwan beeksisaas olkaa’i.'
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
        'notifications' => 'ማሳወቂያዎች',
        'no_notifications' => 'እስካሁን ማሳወቂያ የለም።',
        'reference' => 'የማጣቀሻ ቁጥር',
        'category' => 'ምድብ',
        'status' => 'ሁኔታ',
        'submitted_by' => 'ያቀረበው',
        'no_requests' => 'እስካሁን ምንም የአገልግሎት ጥያቄ የለም።',
        'no_announcements' => 'ማስታወቂያ የለም',
        'announcements_empty' => 'የታተሙ የካምፓስ ማስታወቂያዎች እዚህ ይታያሉ።',
        'logout' => 'ውጣ',
        'administrator' => 'አስተዳዳሪ',
        'student' => 'ተማሪ',
        'staff' => 'ሰራተኛ',
        'error' => 'የዳሽቦርድ መረጃን መጫን አልተቻለም።',
        'access_denied' => 'መዳረሻ አልተፈቀደም።',
        'submitted' => 'ቀርቧል',
        'under review' => 'በግምገማ ላይ',
        'pending' => 'በመጠባበቅ ላይ',
        'approved' => 'ጸድቋል',
        'rejected' => 'ውድቅ ተደርጓል',
        'completed' => 'ተጠናቋል',
        'submit_service_request' => 'የአገልግሎት ጥያቄ ያቅርቡ',
        'request_action_description' => 'የዩኒቨርሲቲ አገልግሎት ይጠይቁ፤ የጥያቄዎን ሂደት ከዳሽቦርድዎ ይከታተሉ።',
        'open_staff_dashboard' => 'የሰራተኛ ዳሽቦርድ ክፈት',
        'staff_dashboard_description' => 'የተማሪዎችን ጥያቄዎች ይመልከቱ፣ ሁኔታቸውን ያዘምኑ።',
        'announcement_management' => 'ማስታወቂያዎችን ያስተዳድሩ',
        'announcement_management_description' => 'አዲስ የካምፓስ ማስታወቂያዎችን ያትሙ እና ምስሎችን ይጫኑ።'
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
        'notifications' => 'ምልክታታት',
        'no_notifications' => 'ክሳብ ሕጂ ምልክታታት የለዉን።',
        'reference' => 'ቁጽሪ መወከሲ',
        'category' => 'ምድብ',
        'status' => 'ኩነታት',
        'submitted_by' => 'ዘቕረቦ',
        'no_requests' => 'ክሳብ ሕጂ ሕቶታት ኣገልግሎት የለዉን።',
        'no_announcements' => 'ምልክታታት የለዉን',
        'announcements_empty' => 'ዝተሓትሙ ምልክታታት ካምፓስ ኣብዚ ክርኣዩ እዮም።',
        'logout' => 'ውፃእ',
        'administrator' => 'ኣመሓዳሪ',
        'student' => 'ተማሃራይ',
        'staff' => 'ሰራሕተኛ',
        'error' => 'ሓበሬታ ዳሽቦርድ ምጽዓን ኣይተኻእለን።',
        'access_denied' => 'ፍቓድ የብልኩምን።',
        'submitted' => 'ቀሪቡ',
        'under review' => 'ኣብ ግምገማ',
        'pending' => 'ኣብ ትጽቢት',
        'approved' => 'ጸዲቑ',
        'rejected' => 'ተነጺጉ',
        'completed' => 'ተዛዚሙ',
        'submit_service_request' => 'ሕቶ ኣገልግሎት ኣቕርብ',
        'request_action_description' => 'ኣገልግሎት ዩኒቨርሲቲ ሕተቱ፤ ምዕባለ ሕቶኹም ካብ ዳሽቦርድኩም ተኸታተሉ።',
        'open_staff_dashboard' => 'ዳሽቦርድ ሰራሕተኛ ክፈት',
        'staff_dashboard_description' => 'ሕቶታት ተማሃሮ ርአዩ፣ ኩነታቶም ኣሐድሱ።',
        'announcement_management' => 'ምልክታታት ኣመሓድር',
        'announcement_management_description' => 'ሓደሽቲ ምልክታታት ካምፓስ ኣሕትም፣ ስእልታት እውን ጽዓን።'
    ]
];

/* =========================
   LANGUAGE HANDLING
========================= */

$supportedLanguages = get_supported_languages();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        die('Invalid security token. Please refresh the page.');
    }

    $newLanguage = $_POST['language'];

    if (
        is_string($newLanguage) &&
        array_key_exists($newLanguage, $supportedLanguages)
    ) {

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

$currentLanguage = get_current_language();

$dt = $dashboardTranslations[$currentLanguage]
    ?? $dashboardTranslations['en'];

$userRoleKey = strtolower($userRole);
$translatedRole = $dt[$userRoleKey] ?? $userRole;

/* =========================
   THEME TRANSLATIONS
========================= */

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

/* =========================
   DATA VARIABLES
========================= */

$stats = [];
$recentRequests = [];
$announcements = [];
$notifications = [];
$pageError = '';

/* =========================
   FETCH DASHBOARD DATA
========================= */

try {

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
            WHERE user_id = ?
            AND status IN ('Submitted', 'Under Review')
        ");

        $stmt->execute([$userId]);
        $stats['pending'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT sr.*, sc.name AS category_name
            FROM service_requests sr
            LEFT JOIN service_categories sc
                ON sr.category_id = sc.id
            WHERE sr.user_id = ?
            ORDER BY sr.created_at DESC
            LIMIT 5
        ");

        $stmt->execute([$userId]);

    } elseif ($userRole === 'Staff') {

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

        $stmt = $pdo->prepare("
            SELECT sr.*, u.full_name,
                   sc.name AS category_name
            FROM service_requests sr
            LEFT JOIN users u ON sr.user_id = u.id
            LEFT JOIN service_categories sc
                ON sr.category_id = sc.id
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

    /* =========================
       STUDENT NOTIFICATIONS
    ========================= */

    if ($userRole === 'Student') {

        $notificationStmt = $pdo->prepare("
            SELECT id, message
            FROM notifications
            WHERE user_id = ?
            ORDER BY id DESC
            LIMIT 5
        ");

        $notificationStmt->execute([$userId]);

        $notifications = $notificationStmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================
       ANNOUNCEMENTS + IMAGES
    ========================= */

    $announcementColumns = [
        'en' => ['title_en', 'content_en'],
        'or' => ['title_or', 'content_or'],
        'am' => ['title_am', 'content_am'],
        'ti' => ['title_ti', 'content_ti']
    ];

    [$titleColumn, $contentColumn] =
        $announcementColumns[$currentLanguage]
        ?? $announcementColumns['en'];

    $announcementSql = "
        SELECT
            COALESCE(NULLIF($titleColumn, ''), title_en)
                AS display_title,
            COALESCE(NULLIF($contentColumn, ''), content_en)
                AS display_content,
            image_path,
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

    <style>

        /* =========================
           DASHBOARD CONTENT
        ========================= */

        .dashboard-content {
            max-width: 1250px;
            margin: 0 auto;
            padding: 150px 24px 45px;
        }

        .dashboard-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .dashboard-heading .section-title {
            margin-bottom: 12px;
            color: var(--primary-green) !important;
        }

        /* =========================
           ANNOUNCEMENT MANAGEMENT ACTION
        ========================= */

        .announcement-admin-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px 0;
            padding: 25px;
            background: var(--bg-white);
            border: 1px solid var(--border-light);
            border-left: 5px solid var(--primary-green);
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0,0,0,.05);
        }

        .announcement-admin-content {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            min-width: 220px;
        }

        .announcement-admin-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(0,104,71,.12);
            font-size: 27px;
            flex-shrink: 0;
        }

        .announcement-admin-text h3 {
            margin: 0 0 7px;
            color: var(--text-dark);
        }

        .announcement-admin-text p {
            margin: 0;
            color: var(--text-light);
            line-height: 1.6;
        }

        .announcement-admin-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 10px;
            background: var(--primary-green);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            transition: .25s ease;
            white-space: nowrap;
        }

        .announcement-admin-button:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,104,71,.2);
        }

        /* =========================
           REQUEST CARDS
        ========================= */

        .request-list {
            display: grid;
            gap: 16px;
        }

        .request-item {
            padding: 22px;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            background: var(--bg-white);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .request-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(0,0,0,.08);
        }

        .request-item h3 {
            margin: 0 0 14px;
            color: var(--text-dark);
        }

        .request-details {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 25px;
            color: var(--text-light);
            font-size: 14px;
        }

        .request-details strong {
            color: var(--text-dark);
        }

        .status-label {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(0,168,150,.12);
            color: var(--accent-teal);
        }

        /* =========================
           NOTIFICATIONS
        ========================= */

        .notifications-section {
            margin-top: 45px;
        }

        .notifications-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .notifications-heading .notification-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(0,168,150,.13);
            font-size: 23px;
        }

        .notifications-heading h2 {
            margin: 0;
            color: var(--text-dark);
        }

        .notification-list {
            display: grid;
            gap: 14px;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 22px;
            border: 1px solid var(--border-light);
            border-left: 4px solid var(--accent-teal);
            border-radius: 14px;
            background: var(--bg-white);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .notification-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
        }

        .notification-symbol {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(0,168,150,.13);
            font-size: 20px;
        }

        .notification-message {
            margin: 0;
            line-height: 1.7;
            color: var(--text-dark);
            overflow-wrap: anywhere;
        }

        .empty-notifications {
            text-align: center;
            padding: 35px 20px;
            border: 1px dashed var(--border-light);
            border-radius: 14px;
            background: var(--bg-white);
            color: var(--text-light);
        }

        .empty-notifications .empty-icon {
            display: block;
            font-size: 30px;
            margin-bottom: 10px;
        }

        /* =========================
           ANNOUNCEMENTS
        ========================= */

        .announcement-card {
            height: 100%;
            overflow: hidden;
            min-width: 0;
        }

        .announcement-image-wrapper {
            width: 100%;
            height: 210px;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 18px;
            background: rgba(0,168,150,.08);
        }

        .announcement-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .announcement-card:hover .announcement-image {
            transform: scale(1.04);
        }

        .announcement-card h3 {
            overflow-wrap: anywhere;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .announcement-card p {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.7;
            color: var(--text-light);
        }

        .announcement-date {
            display: block;
            margin-top: 15px;
            color: var(--text-light);
            font-size: 12px;
        }

        /* =========================
           NAVIGATION
        ========================= */

        .navbar .nav-links > span {
            color: var(--primary-green) !important;
            font-weight: 700;
        }

        /* =========================
           RESPONSIVE DESIGN
        ========================= */

        @media (max-width: 768px) {

            .dashboard-content {
                padding: 130px 15px 30px;
            }

            .dashboard-heading {
                margin-bottom: 25px;
            }

            .request-details {
                display: grid;
                gap: 9px;
            }

            .notification-item {
                padding: 16px;
            }

            .announcement-image-wrapper {
                height: 190px;
            }

            .announcement-admin-action {
                align-items: stretch;
            }

            .announcement-admin-button {
                width: 100%;
            }
        }

        @media (max-width: 480px) {

            .dashboard-content {
                padding: 125px 12px 25px;
            }

            .dashboard-heading .section-title {
                font-size: 25px;
            }

            .dashboard-heading .section-subtitle {
                font-size: 14px;
            }

            .announcement-admin-content {
                align-items: flex-start;
            }
        }

    </style>

</head>

<body>

<!-- =========================
     NAVIGATION
========================= -->

<nav class="navbar">

    <div class="nav-container">

        <a href="../index.php" class="nav-logo">

            <img
                src="../assets/images/logo.png"
                alt="Mattu University Logo"
            >

            <span>Digital Campus Hub</span>

        </a>

        <div class="nav-links">

            <span>
                <?= e($userName) ?>
                (<?= e($translatedRole) ?>)
            </span>

            <!-- Language selector -->

            <form
                method="POST"
                action="index.php"
                style="display:inline-flex;align-items:center;"
            >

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
                        padding:10px;
                        border-radius:8px;
                        border:1px solid var(--border-light);
                        background:var(--bg-white);
                        color:var(--text-dark);
                        cursor:pointer;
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

            <!-- Theme button -->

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

<!-- =========================
     MAIN DASHBOARD
========================= -->

<main class="dashboard-content">

    <header class="dashboard-heading">

        <h1 class="section-title">
            <?= e($dt['welcome']) ?>,
            <?= e($userName) ?>!
        </h1>

        <p class="section-subtitle">
            <?= e($dt['dashboard_intro']) ?>
        </p>

    </header>

    <?php if ($pageError !== ''): ?>

        <div class="login-error" role="alert">
            <?= e($pageError) ?>
        </div>

    <?php endif; ?>

    <!-- STATISTICS -->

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

    <!-- ADMIN ANNOUNCEMENT MANAGEMENT ACTION -->

    <?php if ($userRole === 'Administrator'): ?>

        <section
            class="announcement-admin-action"
            aria-labelledby="announcement-admin-title"
        >

            <div class="announcement-admin-content">

                <div class="announcement-admin-icon" aria-hidden="true">
                    📢
                </div>

                <div class="announcement-admin-text">

                    <h3 id="announcement-admin-title">
                        <?= e($dt['announcement_management']) ?>
                    </h3>

                    <p>
                        <?= e($dt['announcement_management_description']) ?>
                    </p>

                </div>

            </div>

            <a
                href="admin/announcements/index.php"
                class="announcement-admin-button"
            >
                <span aria-hidden="true">+</span>

                <?= e($dt['announcement_management']) ?>

                <span aria-hidden="true">→</span>
            </a>

        </section>

    <?php endif; ?>

    <!-- STUDENT REQUEST ACTION -->

    <?php if ($userRole === 'Student'): ?>

        <section
            class="student-request-action"
            aria-labelledby="request-action-title"
        >

            <div class="request-action-content">

                <div class="request-action-icon" aria-hidden="true">
                    📋
                </div>

                <div class="request-action-text">

                    <h3 id="request-action-title">
                        <?= e($dt['submit_service_request']) ?>
                    </h3>

                    <p>
                        <?= e($dt['request_action_description']) ?>
                    </p>

                </div>

            </div>

            <a
                href="requests/create.php"
                class="request-action-button"
            >
                <span aria-hidden="true">+</span>

                <?= e($dt['submit_service_request']) ?>

                <span class="request-action-arrow" aria-hidden="true">
                    →
                </span>
            </a>

        </section>

    <?php endif; ?>

    <!-- STAFF DASHBOARD ACTION -->

    <?php if ($userRole === 'Staff'): ?>

        <section
            class="student-request-action"
            aria-labelledby="staff-action-title"
        >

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

            <a
                href="staff/index.php"
                class="request-action-button"
            >
                <?= e($dt['open_staff_dashboard']) ?>

                <span class="request-action-arrow" aria-hidden="true">
                    →
                </span>
            </a>

        </section>

    <?php endif; ?>

    <!-- RECENT SERVICE REQUESTS -->

    <section class="section">

        <h2 class="section-title">
            <?= e($dt['recent_requests']) ?>
        </h2>

        <div class="request-list">

            <?php if (!empty($recentRequests)): ?>

                <?php foreach ($recentRequests as $request): ?>

                    <article class="request-item">

                        <h3>
                            <?= e($request['subject']) ?>
                        </h3>

                        <div class="request-details">

                            <span>
                                <?= e($dt['reference']) ?>:
                                <strong>
                                    <?= e($request['reference_number']) ?>
                                </strong>
                            </span>

                            <span>
                                <?= e($dt['category']) ?>:
                                <strong>
                                    <?= e($request['category_name'] ?? 'N/A') ?>
                                </strong>
                            </span>

                            <span>
                                <?= e($dt['status']) ?>:

                                <?php
                                $statusKey = strtolower($request['status']);
                                ?>

                                <strong class="status-label">
                                    <?= e($dt[$statusKey] ?? $request['status']) ?>
                                </strong>
                            </span>

                            <?php if ($userRole !== 'Student'): ?>

                                <span>
                                    <?= e($dt['submitted_by']) ?>:
                                    <strong>
                                        <?= e($request['full_name'] ?? 'Unknown') ?>
                                    </strong>
                                </span>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <article class="card">
                    <p><?= e($dt['no_requests']) ?></p>
                </article>

            <?php endif; ?>

        </div>

    </section>

    <!-- STUDENT NOTIFICATIONS -->

    <?php if ($userRole === 'Student'): ?>

        <section class="notifications-section">

            <div class="notifications-heading">

                <div class="notification-icon">
                    🔔
                </div>

                <h2>
                    <?= e($dt['notifications']) ?>
                </h2>

            </div>

            <?php if (!empty($notifications)): ?>

                <div class="notification-list">

                    <?php foreach ($notifications as $notification): ?>

                        <article class="notification-item">

                            <div class="notification-symbol">
                                🔔
                            </div>

                            <div>

                                <p class="notification-message">
                                    <?= e($notification['message']) ?>
                                </p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-notifications">

                    <span class="empty-icon">🔔</span>

                    <p>
                        <?= e($dt['no_notifications']) ?>
                    </p>

                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

    <!-- =========================
         LATEST ANNOUNCEMENTS
         WITH UPLOADED IMAGES
    ========================= -->

    <section class="section">

        <h2 class="section-title">
            <?= e($dt['latest_announcements']) ?>
        </h2>

        <div class="grid-3">

            <?php if (!empty($announcements)): ?>

                <?php foreach ($announcements as $announcement): ?>

                    <article class="card announcement-card">

                        <?php if (!empty($announcement['image_path'])): ?>

                            <?php
                            $imageFile = basename($announcement['image_path']);

                            $imageUrl = '/mattu-campus-hub/uploads/announcements/'
                                . rawurlencode($imageFile);
                            ?>

                            <div class="announcement-image-wrapper">

                                <img
                                    src="<?= e($imageUrl) ?>"
                                    alt="<?= e($announcement['display_title']) ?>"
                                    class="announcement-image"
                                    loading="lazy"
                                >

                            </div>

                        <?php else: ?>

                            <div class="card-icon">
                                📢
                            </div>

                        <?php endif; ?>

                        <h3>
                            <?= e($announcement['display_title']) ?>
                        </h3>

                        <p>
                            <?= e($announcement['display_content']) ?>
                        </p>

                        <?php if (!empty($announcement['published_at'])): ?>

                            <small class="announcement-date">
                                <?= e($announcement['published_at']) ?>
                            </small>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <article class="card">

                    <h3>
                        <?= e($dt['no_announcements']) ?>
                    </h3>

                    <p>
                        <?= e($dt['announcements_empty']) ?>
                    </p>

                </article>

            <?php endif; ?>

        </div>

    </section>

</main>

<!-- FOOTER -->

<footer>

    <div class="footer-bottom">

        &copy; 2026 Mattu University Digital Campus Hub.

        <?= e(t('all_rights_reserved')) ?>

    </div>

</footer>

<script src="../assets/js/script.js"></script>

</body>
</html>