<?php
require_once '../../includes/functions.php';
require_once '../../config/db.php';
require_once '../../includes/languages.php';

require_login();

$currentLanguage = get_current_language();

$requestTranslations = [
    'en' => [
        'page_title' => 'Submit Service Request',
        'subtitle' => 'Complete the form below to request a university service. Our team will review your request.',
        'category' => 'Service Category',
        'select_category' => 'Select a service',
        'office' => 'Responsible Office',
        'select_office' => 'Select an office',
        'subject' => 'Subject',
        'subject_placeholder' => 'Enter your request subject',
        'description' => 'Description',
        'description_placeholder' => 'Explain your request in detail...',
        'submit' => 'Submit Request',
        'cancel' => 'Cancel',
        'back' => 'Back to Dashboard',
        'success' => 'Your request was submitted successfully. Reference Number:',
        'load_error' => 'Unable to load service information.',
        'csrf_error' => 'Invalid form token. Please refresh the page.',
        'required_error' => 'Please complete all required fields.',
        'subject_error' => 'Subject must not exceed 255 characters.',
        'invalid_selection' => 'Invalid service category or office selected.',
        'general_error' => 'Something went wrong. Please try again.',
        'notification' => 'Your service request has been submitted. Reference: '
    ],
    'or' => [
        'page_title' => 'Gaaffii Tajaajilaa Dhiyeessi',
        'subtitle' => 'Tajaajila yunivarsiitii gaafachuuf unka armaan gadii guuti. Gareen keenya gaaffii kee ni ilaala.',
        'category' => 'Ramaddii Tajaajilaa',
        'select_category' => 'Tajaajila filadhu',
        'office' => 'Waajjira Itti Gaafatamaa',
        'select_office' => 'Waajjira filadhu',
        'subject' => 'Mata Duree',
        'subject_placeholder' => 'Mata duree gaaffii kee galchi',
        'description' => 'Ibsa',
        'description_placeholder' => 'Gaaffii kee bal’inaan ibsi...',
        'submit' => 'Gaaffii Dhiyeessi',
        'cancel' => 'Haqi',
        'back' => 'Gara Daashboordii Deebi’i',
        'success' => 'Gaaffiin kee milkaa’inaan dhiyaateera. Lakkoofsa Wabii:',
        'load_error' => 'Odeeffannoo tajaajilaa fe’uun hin danda’amne.',
        'csrf_error' => 'Mallattoon unkaa sirrii miti. Fuula haaromsi.',
        'required_error' => 'Maaloo dirreewwan barbaachisoo hunda guuti.',
        'subject_error' => 'Mata dureen qubee 255 caaluu hin qabu.',
        'invalid_selection' => 'Ramaddii tajaajilaa ykn waajjira sirrii hin taane filatte.',
        'general_error' => 'Rakkoon uumameera. Maaloo irra deebi’ii yaali.',
        'notification' => 'Gaaffiin tajaajilaa kee dhiyaateera. Lakkoofsa wabii: '
    ],
    'am' => [
        'page_title' => 'የአገልግሎት ጥያቄ ያቅርቡ',
        'subtitle' => 'የዩኒቨርሲቲ አገልግሎት ለመጠየቅ ከታች ያለውን ቅጽ ይሙሉ። ቡድናችን ጥያቄዎን ይመለከታል።',
        'category' => 'የአገልግሎት ምድብ',
        'select_category' => 'አገልግሎት ይምረጡ',
        'office' => 'ኃላፊነት ያለው ቢሮ',
        'select_office' => 'ቢሮ ይምረጡ',
        'subject' => 'ርዕስ',
        'subject_placeholder' => 'የጥያቄዎን ርዕስ ያስገቡ',
        'description' => 'መግለጫ',
        'description_placeholder' => 'ጥያቄዎን በዝርዝር ያብራሩ...',
        'submit' => 'ጥያቄ ያቅርቡ',
        'cancel' => 'ይቅር',
        'back' => 'ወደ ዳሽቦርድ ተመለስ',
        'success' => 'ጥያቄዎ በተሳካ ሁኔታ ቀርቧል። የማጣቀሻ ቁጥር:',
        'load_error' => 'የአገልግሎት መረጃን መጫን አልተቻለም።',
        'csrf_error' => 'የቅጹ ቶከን ትክክል አይደለም። ገጹን ያድሱ።',
        'required_error' => 'እባክዎ ሁሉንም አስፈላጊ መስኮች ይሙሉ።',
        'subject_error' => 'ርዕሱ ከ255 ቁምፊዎች መብለጥ የለበትም።',
        'invalid_selection' => 'ትክክል ያልሆነ የአገልግሎት ምድብ ወይም ቢሮ መርጠዋል።',
        'general_error' => 'ችግር ተፈጥሯል። እባክዎ እንደገና ይሞክሩ።',
        'notification' => 'የአገልግሎት ጥያቄዎ ቀርቧል። የማጣቀሻ ቁጥር: '
    ],
    'ti' => [
        'page_title' => 'ሕቶ ኣገልግሎት ኣቕርብ',
        'subtitle' => 'ኣገልግሎት ዩኒቨርሲቲ ንምሕታት እዚ ቅጥዒ ኣብ ታሕቲ ምልኣዮ። ጉጅለና ንሕቶኻ ክምርምሮ እዩ።',
        'category' => 'ምድብ ኣገልግሎት',
        'select_category' => 'ኣገልግሎት ምረጽ',
        'office' => 'ሓላፍነት ዘለዎ ቤት ጽሕፈት',
        'select_office' => 'ቤት ጽሕፈት ምረጽ',
        'subject' => 'ኣርእስቲ',
        'subject_placeholder' => 'ኣርእስቲ ሕቶኻ ኣእቱ',
        'description' => 'መግለጺ',
        'description_placeholder' => 'ንሕቶኻ ብዝርዝር ግለጾ...',
        'submit' => 'ሕቶ ኣቕርብ',
        'cancel' => 'ሰርዝ',
        'back' => 'ናብ ዳሽቦርድ ተመለስ',
        'success' => 'ሕቶኻ ብዓወት ቀሪቡ። ቁጽሪ መወከሲ:',
        'load_error' => 'ሓበሬታ ኣገልግሎት ምጽዓን ኣይተኻእለን።',
        'csrf_error' => 'ናይ ቅጥዒ ቶከን ቅኑዕ ኣይኮነን። ገጹ ኣሐድሶ።',
        'required_error' => 'በጃኻ ኩሎም ኣድለይቲ ቦታታት ምልኣዮም።',
        'subject_error' => 'ኣርእስቲ ካብ 255 ፊደላት ክበዝሕ የብሉን።',
        'invalid_selection' => 'ቅኑዕ ዘይኮነ ምድብ ኣገልግሎት ወይ ቤት ጽሕፈት መሪጽካ።',
        'general_error' => 'ጸገም ተፈጢሩ። በጃኻ እንደገና ፈትን።',
        'notification' => 'ሕቶ ኣገልግሎትካ ቀሪቡ። ቁጽሪ መወከሲ: '
    ]
];

$rt = $requestTranslations[$currentLanguage]
    ?? $requestTranslations['en'];

$categoryTranslations = [
    'or' => [
        'ID Assistance' => 'Gargaarsa Kaardii Eenyummaa',
        'Document Request' => 'Gaaffii Sanadaa',
        'Dormitory Issues' => 'Rakkoo Mana Ciisichaa'
    ],
    'am' => [
        'ID Assistance' => 'የመታወቂያ እርዳታ',
        'Document Request' => 'የሰነድ ጥያቄ',
        'Dormitory Issues' => 'የመኝታ ቤት ችግሮች'
    ],
    'ti' => [
        'ID Assistance' => 'ሓገዝ መንነት መለለዪ',
        'Document Request' => 'ሕቶ ሰነድ',
        'Dormitory Issues' => 'ጸገማት መደቀሲ ክፍሊ'
    ]
];

$officeTranslations = [
    'or' => [
        'Registrar Office' => 'Waajjira Galmee',
        'Student Affairs' => 'Waajjira Dhimma Barattootaa'
    ],
    'am' => [
        'Registrar Office' => 'ሬጅስትራር ቢሮ',
        'Student Affairs' => 'የተማሪዎች ጉዳይ ቢሮ'
    ],
    'ti' => [
        'Registrar Office' => 'ቤት ጽሕፈት ሬጅስትራር',
        'Student Affairs' => 'ቤት ጽሕፈት ጉዳይ ተማሃሮ'
    ]
];

$error = '';
$success = '';
$categories = [];
$offices = [];

$category_id = 0;
$office_id = 0;
$subject = '';
$description = '';

try {
    $categories = $pdo->query("
        SELECT id, name, description
        FROM service_categories
        ORDER BY name
    ")->fetchAll(PDO::FETCH_ASSOC);

    $offices = $pdo->query("
        SELECT id, name, location
        FROM offices
        ORDER BY name
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = $rt['load_error'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    $token = $_POST['csrf_token'] ?? '';
    $category_id = filter_input(
        INPUT_POST, 'category_id', FILTER_VALIDATE_INT
    );
    $office_id = filter_input(
        INPUT_POST, 'office_id', FILTER_VALIDATE_INT
    );

    $subject = is_string($_POST['subject'] ?? null)
        ? trim($_POST['subject']) : '';
    $description = is_string($_POST['description'] ?? null)
        ? trim($_POST['description']) : '';

    if (!is_string($token) || $token === '' ||
        !verify_csrf_token($token)) {
        $error = $rt['csrf_error'];

    } elseif (!$category_id || !$office_id ||
              $subject === '' || $description === '') {
        $error = $rt['required_error'];

    } elseif (mb_strlen($subject, 'UTF-8') > 255) {
        $error = $rt['subject_error'];

    } else {
        try {
            $checkCategory = $pdo->prepare("
                SELECT id FROM service_categories WHERE id = :id
            ");
            $checkCategory->execute([':id' => $category_id]);

            $checkOffice = $pdo->prepare("
                SELECT id FROM offices WHERE id = :id
            ");
            $checkOffice->execute([':id' => $office_id]);

            if (!$checkCategory->fetchColumn() ||
                !$checkOffice->fetchColumn()) {
                $error = $rt['invalid_selection'];
            } else {
                $reference = generate_reference();

                $pdo->beginTransaction();

                $stmt = $pdo->prepare("
                    INSERT INTO service_requests
                    (
                        user_id, category_id, office_id,
                        subject, description, status, reference_number
                    )
                    VALUES
                    (
                        :user_id, :category_id, :office_id,
                        :subject, :description, 'Submitted', :reference
                    )
                    RETURNING id
                ");

                $stmt->execute([
                    ':user_id' => $_SESSION['user_id'],
                    ':category_id' => $category_id,
                    ':office_id' => $office_id,
                    ':subject' => $subject,
                    ':description' => $description,
                    ':reference' => $reference
                ]);

                $request_id = $stmt->fetchColumn();

                $history = $pdo->prepare("
                    INSERT INTO request_status_history
                    (
                        request_id, old_status, new_status,
                        remarks, updated_by
                    )
                    VALUES
                    (
                        :request_id, NULL, 'Submitted',
                        :remarks, :user_id
                    )
                ");

                $history->execute([
                    ':request_id' => $request_id,
                    ':remarks' => $rt['page_title'],
                    ':user_id' => $_SESSION['user_id']
                ]);

                $notification = $pdo->prepare("
                    INSERT INTO notifications (user_id, message)
                    VALUES (:user_id, :message)
                ");

                $notification->execute([
                    ':user_id' => $_SESSION['user_id'],
                    ':message' => $rt['notification'] . $reference
                ]);

                $pdo->commit();

                $_SESSION['request_success_reference'] = $reference;
                header('Location: create.php');
                exit();
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($e->getMessage());
            $error = $rt['general_error'];
        }
    }
}

if (isset($_SESSION['request_success_reference'])) {
    $success = $rt['success'] . ' ' .
        $_SESSION['request_success_reference'];
    unset($_SESSION['request_success_reference']);
}
?>

<!DOCTYPE html>
<html lang="<?= e($currentLanguage) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($rt['page_title']) ?> | Mattu University</title>
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        .request-page {
            width: 100%;
            max-width: 1050px;
            margin: 45px auto;
            padding: 0 20px 50px;
        }

        .request-container {
            background: var(--bg-white);
            border: 1px solid var(--border-light, #d1d5db);
            border-radius: 20px;
            padding: 38px;
            box-shadow: var(--shadow-md);
        }

        .request-header {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 38px;
        }

        .request-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: rgba(0, 128, 96, 0.12);
            font-size: 27px;
            margin-bottom: 18px;
        }

        .request-header h1 {
            color: var(--text-dark);
            font-size: clamp(25px, 4vw, 34px);
            margin: 0 0 10px;
            line-height: 1.3;
        }

        .request-header .subtitle {
            color: var(--text-light);
            font-size: 15px;
            line-height: 1.7;
            margin: 0 auto;
            max-width: 700px;
        }

        .request-message {
            padding: 15px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.6;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .request-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .request-form .form-group {
            min-width: 0;
            margin-bottom: 20px;
        }

        .request-form .full-width {
            grid-column: 1 / -1;
        }

        .request-form label {
            display: block;
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 650;
            margin-bottom: 10px;
        }

        .request-form .required {
            color: #ef4444;
        }

        .request-form input:not([type="hidden"]),
        .request-form select,
        .request-form textarea {
            display: block;
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            padding: 15px 16px;
            border: 1px solid var(--border-light, #d1d5db);
            border-radius: 11px;
            background-color: var(--bg-white);
            color: var(--text-dark);
            font-family: inherit;
            font-size: 14px;
            line-height: 1.5;
        }

        .request-form select {
            min-height: 52px;
            cursor: pointer;
        }

        .request-form select option {
            background: var(--bg-white);
            color: var(--text-dark);
        }

        .request-form textarea {
            min-height: 180px;
            resize: vertical;
        }

        .request-form input::placeholder,
        .request-form textarea::placeholder {
            color: var(--text-light);
        }

        .request-form input:focus,
        .request-form select:focus,
        .request-form textarea:focus {
            outline: 2px solid var(--primary-green);
            outline-offset: 2px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        .form-actions .btn {
            min-height: 50px;
            padding: 13px 28px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 650;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }

        @media (max-width: 650px) {
            .request-page {
                margin: 25px auto;
                padding: 0 13px 35px;
            }

            .request-container {
                padding: 24px 19px;
                border-radius: 15px;
            }

            .request-form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .request-form .full-width {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<nav class="navbar">
    <div class="nav-container">
        <a href="../index.php" class="nav-logo">
            <img src="../../assets/images/logo.png"
                 alt="Mattu University Logo">
            <span>Digital Campus Hub</span>
        </a>

        <a href="../index.php" class="btn btn-outline">
            <?= e($rt['back']) ?>
        </a>
    </div>
</nav>

<main class="request-page">
    <section class="request-container">
        <div class="request-header">
            <div class="request-icon">📋</div>
            <h1><?= e($rt['page_title']) ?></h1>
            <p class="subtitle"><?= e($rt['subtitle']) ?></p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="request-message error-message" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="request-message success-message" role="status">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="request-form">
            <input type="hidden" name="csrf_token"
                   value="<?= e(generate_csrf_token()) ?>">

            <div class="request-form-grid">
                <div class="form-group">
                    <label for="category_id">
                        <?= e($rt['category']) ?>
                        <span class="required">*</span>
                    </label>

                    <select name="category_id" id="category_id" required>
                        <option value=""><?= e($rt['select_category']) ?></option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['id']) ?>"
                                <?= (string)$category_id === (string)$category['id'] ? 'selected' : '' ?>>
                                <?= e(
                                    $categoryTranslations[$currentLanguage][$category['name']]
                                    ?? $category['name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="office_id">
                        <?= e($rt['office']) ?>
                        <span class="required">*</span>
                    </label>

                    <select name="office_id" id="office_id" required>
                        <option value=""><?= e($rt['select_office']) ?></option>

                        <?php foreach ($offices as $office): ?>
                            <option value="<?= e($office['id']) ?>"
                                <?= (string)$office_id === (string)$office['id'] ? 'selected' : '' ?>>
                                <?= e(
                                    $officeTranslations[$currentLanguage][$office['name']]
                                    ?? $office['name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="subject">
                        <?= e($rt['subject']) ?>
                        <span class="required">*</span>
                    </label>

                    <input type="text" name="subject" id="subject"
                           maxlength="255" value="<?= e($subject) ?>"
                           placeholder="<?= e($rt['subject_placeholder']) ?>"
                           required>
                </div>

                <div class="form-group full-width">
                    <label for="description">
                        <?= e($rt['description']) ?>
                        <span class="required">*</span>
                    </label>

                    <textarea name="description" id="description"
                              placeholder="<?= e($rt['description_placeholder']) ?>"
                              required><?= e($description) ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= e($rt['submit']) ?>
                </button>

                <a href="../index.php" class="btn btn-outline">
                    <?= e($rt['cancel']) ?>
                </a>
            </div>
        </form>
    </section>
</main>

<script src="../../assets/js/script.js"></script>
</body>
</html>