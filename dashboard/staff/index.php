
<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';
require_once '../../includes/languages.php';

require_login();
require_role(['Staff', 'staff']);

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Staff';
$language = get_current_language();

$translations = [
    'en' => [
        'title' => 'Staff Dashboard',
        'welcome' => 'Welcome',
        'subtitle' => 'Manage service requests assigned to your office.',
        'total' => 'Total Requests',
        'submitted' => 'Submitted',
        'review' => 'Under Review',
        'completed' => 'Completed',
        'requests' => 'Office Service Requests',
        'reference' => 'Reference',
        'student' => 'Student',
        'category' => 'Category',
        'subject' => 'Subject',
        'date' => 'Date',
        'status' => 'Status',
        'action' => 'Update Request',
        'remarks' => 'Staff Remarks',
        'remarks_hint' => 'Write a response or update for the student...',
        'save' => 'Save Changes',
        'empty' => 'No service requests found for your office.',
        'office' => 'Assigned Office',
        'back' => 'Main Dashboard',
        'success' => 'Request updated successfully.',
        'error' => 'Unable to update request.',
        'select' => 'Select Status',
        'Submitted' => 'Submitted',
        'Under Review' => 'Under Review',
        'Approved' => 'Approved',
        'Rejected' => 'Rejected',
        'Completed' => 'Completed',
        'logout' => 'Logout'
    ],
    'or' => [
        'title' => 'Daashboordii Hojjetaa',
        'welcome' => 'Baga Nagaan Dhuftan',
        'subtitle' => 'Gaaffii tajaajilaa waajjira keessaniif ramadame bulchaa.',
        'total' => 'Gaaffii Waliigalaa',
        'submitted' => 'Kan Ergame',
        'review' => 'Kan Ilaalamaa Jiru',
        'completed' => 'Kan Xumurame',
        'requests' => 'Gaaffii Tajaajilaa Waajjiraa',
        'reference' => 'Lakkoofsa Hordoffii',
        'student' => 'Barataa',
        'category' => 'Gosa Tajaajilaa',
        'subject' => 'Mata Duree',
        'date' => 'Guyyaa',
        'status' => 'Haala',
        'action' => 'Gaaffii Fooyyessi',
        'remarks' => 'Yaada Hojjetaa',
        'remarks_hint' => 'Deebii ykn yaada barataa barreessi...',
        'save' => 'Jijjiirama Olkaa\'i',
        'empty' => 'Gaaffiin tajaajilaa waajjira keessaniif hin jiru.',
        'office' => 'Waajjira Ramadame',
        'back' => 'Daashboordii Guddaa',
        'success' => 'Gaaffiin milkaa\'inaan fooyya\'eera.',
        'error' => 'Gaaffii fooyyessuun hin danda\'amne.',
        'select' => 'Haala Filadhu',
        'Submitted' => 'Kan Ergame',
        'Under Review' => 'Kan Ilaalamaa Jiru',
        'Approved' => 'Kan Eeyyamame',
        'Rejected' => 'Kan Diddame',
        'Completed' => 'Kan Xumurame',
        'logout' => 'Ba\'i'
    ],
    'am' => [
        'title' => 'የሰራተኛ ዳሽቦርድ',
        'welcome' => 'እንኳን ደህና መጡ',
        'subtitle' => 'ለቢሮዎ የተመደቡ የአገልግሎት ጥያቄዎችን ያስተዳድሩ።',
        'total' => 'ጠቅላላ ጥያቄዎች',
        'submitted' => 'የቀረቡ',
        'review' => 'በግምገማ ላይ',
        'completed' => 'የተጠናቀቁ',
        'requests' => 'የቢሮ አገልግሎት ጥያቄዎች',
        'reference' => 'የማጣቀሻ ቁጥር',
        'student' => 'ተማሪ',
        'category' => 'የአገልግሎት አይነት',
        'subject' => 'ርዕስ',
        'date' => 'ቀን',
        'status' => 'ሁኔታ',
        'action' => 'ጥያቄን ያዘምኑ',
        'remarks' => 'የሰራተኛ አስተያየት',
        'remarks_hint' => 'ለተማሪው ምላሽ ይጻፉ...',
        'save' => 'ለውጦችን ያስቀምጡ',
        'empty' => 'ለቢሮዎ የተመደበ ጥያቄ የለም።',
        'office' => 'የተመደበው ቢሮ',
        'back' => 'ዋና ዳሽቦርድ',
        'success' => 'ጥያቄው በተሳካ ሁኔታ ተዘምኗል።',
        'error' => 'ጥያቄውን ማዘመን አልተቻለም።',
        'select' => 'ሁኔታ ይምረጡ',
        'Submitted' => 'የቀረበ',
        'Under Review' => 'በግምገማ ላይ',
        'Approved' => 'የተፈቀደ',
        'Rejected' => 'ውድቅ የተደረገ',
        'Completed' => 'የተጠናቀቀ',
        'logout' => 'ውጣ'
    ],
    'ti' => [
        'title' => 'ዳሽቦርድ ሰራሕተኛ',
        'welcome' => 'እንቋዕ ብደሓን መጻእኩም',
        'subtitle' => 'ንቤት ጽሕፈትኩም ዝተመደቡ ሕቶታት ኣገልግሎት ኣመሓድሩ።',
        'total' => 'ጠቕላላ ሕቶታት',
        'submitted' => 'ዝቐረቡ',
        'review' => 'ኣብ ግምገማ',
        'completed' => 'ዝተዛዘሙ',
        'requests' => 'ሕቶታት ኣገልግሎት ቤት ጽሕፈት',
        'reference' => 'ቁጽሪ መወከሲ',
        'student' => 'ተማሃራይ',
        'category' => 'ዓይነት ኣገልግሎት',
        'subject' => 'ኣርእስቲ',
        'date' => 'ዕለት',
        'status' => 'ኩነታት',
        'action' => 'ሕቶ ኣሐድስ',
        'remarks' => 'ርእይቶ ሰራሕተኛ',
        'remarks_hint' => 'ንተማሃራይ መልሲ ጽሓፉ...',
        'save' => 'ለውጢ ኣቐምጥ',
        'empty' => 'ንቤት ጽሕፈትኩም ዝተመደበ ሕቶ የለን።',
        'office' => 'ዝተመደበ ቤት ጽሕፈት',
        'back' => 'ቀንዲ ዳሽቦርድ',
        'success' => 'ሕቶ ብዓወት ተሓዲሱ።',
        'error' => 'ሕቶ ምሕዳስ ኣይተኻእለን።',
        'select' => 'ኩነታት ምረጽ',
        'Submitted' => 'ዝቐረበ',
        'Under Review' => 'ኣብ ግምገማ',
        'Approved' => 'ዝተፈቐደ',
        'Rejected' => 'ዝተነጽገ',
        'Completed' => 'ዝተዛዘመ',
        'logout' => 'ውጻእ'
    ]
];

$tr = $translations[$language] ?? $translations['en'];

$success = '';
$error = '';

/* Get staff assigned office */
$officeQuery = $pdo->prepare("
    SELECT office_id
    FROM users
    WHERE id = :user_id
");
$officeQuery->execute(['user_id' => $userId]);
$officeId = $officeQuery->fetchColumn();

if (!$officeId) {
    die('Your account has not been assigned to an office. Please contact the administrator.');
}

/* Update request */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $error = 'Invalid security token. Please refresh the page.';
    } else {
        $requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
        $newStatus = $_POST['status'] ?? '';
        $remarks = trim($_POST['remarks'] ?? '');

        $allowedStatuses = [
            'Submitted',
            'Under Review',
            'Approved',
            'Rejected',
            'Completed'
        ];

        if (!$requestId || !in_array($newStatus, $allowedStatuses, true)) {
            $error = $tr['error'];
        } else {
            try {
                $pdo->beginTransaction();

                $check = $pdo->prepare("
                    SELECT id, user_id, status
                    FROM service_requests
                    WHERE id = :request_id
                    AND office_id = :office_id
                    FOR UPDATE
                ");

                $check->execute([
                    'request_id' => $requestId,
                    'office_id' => $officeId
                ]);

                $request = $check->fetch(PDO::FETCH_ASSOC);

                if (!$request) {
                    throw new Exception('Request not found.');
                }

                $oldStatus = $request['status'];

                $update = $pdo->prepare("
                    UPDATE service_requests
                    SET status = :status
                    WHERE id = :request_id
                    AND office_id = :office_id
                ");

                $update->execute([
                    'status' => $newStatus,
                    'request_id' => $requestId,
                    'office_id' => $officeId
                ]);

                if ($oldStatus !== $newStatus || $remarks !== '') {
                    $history = $pdo->prepare("
                        INSERT INTO request_status_history
                        (request_id, old_status, new_status, remarks, updated_by)
                        VALUES
                        (:request_id, :old_status, :new_status, :remarks, :updated_by)
                    ");

                    $history->execute([
                        'request_id' => $requestId,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'remarks' => $remarks,
                        'updated_by' => $userId
                    ]);

                    $message = "Your request status has been updated to: " . $newStatus;

                    if ($remarks !== '') {
                        $message .= ". Staff remarks: " . $remarks;
                    }

                    $notification = $pdo->prepare("
                        INSERT INTO notifications (user_id, message)
                        VALUES (:user_id, :message)
                    ");

                    $notification->execute([
                        'user_id' => $request['user_id'],
                        'message' => $message
                    ]);
                }

                $pdo->commit();
                $success = $tr['success'];

            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $tr['error'];
            }
        }
    }
}

/* Get requests for this staff office */
$requestQuery = $pdo->prepare("
    SELECT
        sr.id,
        sr.user_id,
        sr.subject,
        sr.description,
        sr.status,
        sr.reference_number,
        sr.created_at,
        u.full_name AS student_name,
        c.name AS category_name
    FROM service_requests sr
    JOIN users u ON sr.user_id = u.id
    JOIN service_categories c ON sr.category_id = c.id
    WHERE sr.office_id = :office_id
    ORDER BY sr.created_at DESC
");

$requestQuery->execute(['office_id' => $officeId]);
$requests = $requestQuery->fetchAll(PDO::FETCH_ASSOC);

/* Dashboard statistics */
$totalRequests = count($requests);
$submittedCount = 0;
$reviewCount = 0;
$completedCount = 0;

foreach ($requests as $request) {
    if ($request['status'] === 'Submitted') {
        $submittedCount++;
    }
    if ($request['status'] === 'Under Review') {
        $reviewCount++;
    }
    if ($request['status'] === 'Completed') {
        $completedCount++;
    }
}

/* Office name */
$officeQuery = $pdo->prepare("SELECT name FROM offices WHERE id = :id");
$officeQuery->execute(['id' => $officeId]);
$officeName = $officeQuery->fetchColumn();
?>

<!DOCTYPE html>
<html lang="<?= e($language) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tr['title']) ?> | Mattu University</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f3f6f9;
            color: #172b3a;
            line-height: 1.6;
        }

        /* ===== PROFESSIONAL NAVBAR ===== */

        .navbar {
            width: 100%;
            min-height: 78px;
            background: linear-gradient(110deg, #07172c, #102d43);
            color: #fff;
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 18px rgba(0,0,0,.14);
            position: relative;
            z-index: 10;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 19px;
            font-weight: 750;
            letter-spacing: .3px;
            white-space: nowrap;
            transition: opacity .25s ease;
        }

        .brand:hover {
            opacity: .85;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #00a886, #006847);
            color: white;
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(0,168,134,.25);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .brand-text small {
            font-size: 11px;
            color: #a8c8c1;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .nav-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 650;
            padding: 11px 18px;
            border-radius: 9px;
            transition: all .25s ease;
        }

        .nav-links .dashboard-link {
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.19);
        }

        .nav-links .dashboard-link:hover {
            background: rgba(255,255,255,.19);
            transform: translateY(-2px);
        }

        .nav-links .logout-link {
            background: #008b70;
            border: 1px solid #008b70;
            box-shadow: 0 3px 10px rgba(0,139,112,.2);
        }

        .nav-links .logout-link:hover {
            background: #00a886;
            border-color: #00a886;
            transform: translateY(-2px);
        }

        /* ===== MAIN CONTAINER ===== */

        .container {
            width: 92%;
            max-width: 1250px;
            margin: 35px auto;
        }

        .welcome {
            background: linear-gradient(120deg, #006847, #008b70);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 8px 22px rgba(0,104,71,.12);
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .welcome p {
            opacity: .92;
        }

        .office-label {
            margin-top: 12px;
            font-weight: 600;
        }

        /* ===== STATISTICS ===== */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            border-left: 4px solid #008b70;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,.08);
        }

        .stat-card h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-size: 27px;
            font-weight: 700;
        }

        /* ===== REQUEST SECTION ===== */

        .section {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            margin-bottom: 25px;
        }

        .section h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e8edf1;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #f7faf9;
            color: #334155;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e8f1ff;
            color: #2456a6;
            font-size: 12px;
            font-weight: 600;
        }

        .status.Completed,
        .status.Approved {
            background: #e5f7ed;
            color: #167345;
        }

        .status.Rejected {
            background: #feecec;
            color: #b42318;
        }

        .status.Under-Review {
            background: #fff4df;
            color: #946200;
        }

        .update-form {
            min-width: 230px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        select, textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #d8e0e7;
            border-radius: 7px;
            font: inherit;
            font-size: 12px;
        }

        textarea {
            min-height: 65px;
            resize: vertical;
        }

        button {
            border: none;
            border-radius: 7px;
            padding: 10px 14px;
            background: #006847;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: background .2s ease;
        }

        button:hover {
            background: #004f36;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #e5f7ed;
            color: #167345;
        }

        .error {
            background: #feecec;
            color: #b42318;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .description {
            max-width: 220px;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 13px;
        }

        /* ===== DARK MODE ===== */

        body.dark {
            background: #101b2b;
            color: #e6edf5;
        }

        body.dark .navbar {
            background: linear-gradient(110deg, #050d19, #142438);
        }

        body.dark .section,
        body.dark .stat-card {
            background: #1c2a3b;
            color: #e6edf5;
        }

        body.dark th {
            background: #26384b;
            color: #e6edf5;
        }

        body.dark td {
            border-color: #34465a;
        }

        body.dark .stat-card h3,
        body.dark footer {
            color: #b5c4d4;
        }

        body.dark select,
        body.dark textarea {
            background: #26384b;
            color: white;
            border-color: #42556b;
        }

        body.dark .empty {
            color: #b5c4d4;
        }

        /* ===== RESPONSIVE DESIGN ===== */

        @media (max-width: 850px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                align-items: center;
                padding: 16px 5%;
                gap: 15px;
            }

            .brand {
                font-size: 17px;
            }

            .brand-icon {
                width: 39px;
                height: 39px;
            }

            .nav-links {
                justify-content: center;
                width: 100%;
                gap: 8px;
            }

            .nav-links a {
                text-align: center;
                flex: 1;
                padding: 10px 8px;
                font-size: 12px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .container {
                margin: 20px auto;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <a href="index.php" class="brand">
        <span class="brand-icon">MaU</span>

        <span class="brand-text">
            Mattu University
            <small>Staff Dashboard</small>
        </span>
    </a>

    <div class="nav-links">
        <a href="../index.php" class="dashboard-link">
            <span>⌂</span>
            <?= e($tr['back']) ?>
        </a>

        <a href="../../auth/logout.php" class="logout-link">
            <span>↪</span>
            <?= e($tr['logout']) ?>
        </a>
    </div>

</nav>

<main class="container">

    <section class="welcome">
        <h1><?= e($tr['welcome']) ?>, <?= e($userName) ?>!</h1>
        <p><?= e($tr['subtitle']) ?></p>

        <div class="office-label">
            <?= e($tr['office']) ?>: <?= e($officeName ?: 'Not assigned') ?>
        </div>
    </section>

    <?php if ($success): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="stats">

        <div class="stat-card">
            <h3><?= e($tr['total']) ?></h3>
            <p><?= $totalRequests ?></p>
        </div>

        <div class="stat-card">
            <h3><?= e($tr['submitted']) ?></h3>
            <p><?= $submittedCount ?></p>
        </div>

        <div class="stat-card">
            <h3><?= e($tr['review']) ?></h3>
            <p><?= $reviewCount ?></p>
        </div>

        <div class="stat-card">
            <h3><?= e($tr['completed']) ?></h3>
            <p><?= $completedCount ?></p>
        </div>

    </section>

    <section class="section">

        <h2><?= e($tr['requests']) ?></h2>

        <?php if (count($requests) > 0): ?>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th><?= e($tr['reference']) ?></th>
                        <th><?= e($tr['student']) ?></th>
                        <th><?= e($tr['category']) ?></th>
                        <th><?= e($tr['subject']) ?></th>
                        <th><?= e($tr['date']) ?></th>
                        <th><?= e($tr['status']) ?></th>
                        <th><?= e($tr['action']) ?></th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($requests as $request): ?>

                    <tr>
                        <td><?= e($request['reference_number']) ?></td>

                        <td><?= e($request['student_name']) ?></td>

                        <td><?= e($request['category_name']) ?></td>

                        <td>
                            <strong><?= e($request['subject']) ?></strong>
                            <div class="description">
                                <?= e($request['description']) ?>
                            </div>
                        </td>

                        <td>
                            <?= e(date('d M Y', strtotime($request['created_at']))) ?>
                        </td>

                        <td>
                            <span class="status <?= e(str_replace(' ', '-', $request['status'])) ?>">
                                <?= e($tr[$request['status']] ?? $request['status']) ?>
                            </span>
                        </td>

                        <td>

                            <form method="POST" class="update-form">

                                <input type="hidden" name="csrf_token"
                                       value="<?= e(generate_csrf_token()) ?>">

                                <input type="hidden" name="request_id"
                                       value="<?= (int)$request['id'] ?>">

                                <label><?= e($tr['status']) ?></label>

                                <select name="status" required>
                                    <option value="">
                                        <?= e($tr['select']) ?>
                                    </option>

                                    <?php
                                    $statuses = [
                                        'Submitted',
                                        'Under Review',
                                        'Approved',
                                        'Rejected',
                                        'Completed'
                                    ];
                                    ?>

                                    <?php foreach ($statuses as $status): ?>
                                        <option value="<?= e($status) ?>"
                                            <?= $request['status'] === $status ? 'selected' : '' ?>>
                                            <?= e($tr[$status]) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>

                                <label><?= e($tr['remarks']) ?></label>

                                <textarea name="remarks"
                                    placeholder="<?= e($tr['remarks_hint']) ?>"></textarea>

                                <button type="submit">
                                    <?= e($tr['save']) ?>
                                </button>

                            </form>

                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>

        </div>

        <?php else: ?>

            <div class="empty">
                <?= e($tr['empty']) ?>
            </div>

        <?php endif; ?>

    </section>

</main>

<footer>
    &copy; <?= date('Y') ?> Mattu University Digital Campus Hub
</footer>

<script>
    // Use the same theme preference as the main dashboard.
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
    }
</script>

</body>
</html>
