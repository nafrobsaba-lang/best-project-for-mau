```php
<?php
require_once '../../includes/functions.php';
require_once '../../config/db.php';
require_once '../../includes/languages.php';

require_login();

// Get selected language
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
        'csrf_error' => 'Invalid security token. Please refresh the page.',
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
        'csrf_error' => 'Mallattoon nageenyaa sirrii miti. Fuula haaromsi.',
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
        'csrf_error' => 'የደህንነት ቶከኑ ትክክል አይደለም። እባክዎ ገጹን ያድሱ።',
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
        'csrf_error' => 'ናይ ድሕነት ቶከን ቅኑዕ ኣይኮነን። በጃኻ ነቲ ገጽ ኣሐድሶ።',
        'required_error' => 'በጃኻ ኩሎም ኣድለይቲ ቦታታት ምልኣዮም።',
        'subject_error' => 'ኣርእስቲ ካብ 255 ፊደላት ክበዝሕ የብሉን።',
        'invalid_selection' => 'ቅኑዕ ዘይኮነ ምድብ ኣገልግሎት ወይ ቤት ጽሕፈት መሪጽካ።',
        'general_error' => 'ጸገም ተፈጢሩ። በጃኻ እንደገና ፈትን።',
        'notification' => 'ሕቶ ኣገልግሎትካ ቀሪቡ። ቁጽሪ መወከሲ: '
    ]
];

// Select translations, with English fallback
$rt = $requestTranslations[$currentLanguage]
    ?? $requestTranslations['en'];

// Service category translations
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

// Office translations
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

// Fetch service categories and offices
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        $error = $rt['csrf_error'];

    } else {

        $category_id = filter_input(
            INPUT_POST,
            'category_id',
            FILTER_VALIDATE_INT
        );

        $office_id = filter_input(
            INPUT_POST,
            'office_id',
            FILTER_VALIDATE_INT
        );

        $subject = trim($_POST['subject'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (
            !$category_id ||
            !$office_id ||
            $subject === '' ||
            $description === ''
        ) {
            $error = $rt['required_error'];

        } elseif (strlen($subject) > 255) {
            $error = $rt['subject_error'];

        } else {

            try {
                // Verify selected category
                $checkCategory = $pdo->prepare("
                    SELECT id
                    FROM service_categories
                    WHERE id = :id
                ");

                $checkCategory->execute([
                    ':id' => $category_id
                ]);

                // Verify selected office
                $checkOffice = $pdo->prepare("
                    SELECT id
                    FROM offices
                    WHERE id = :id
                ");

                $checkOffice->execute([
                    ':id' => $office_id
                ]);

                if (
                    !$checkCategory->fetch() ||
                    !$checkOffice->fetch()
                ) {
                    $error = $rt['invalid_selection'];

                } else {

                    $reference = generate_reference();

                    $stmt = $pdo->prepare("
                        INSERT INTO service_requests
                        (
                            user_id,
                            category_id,
                            office_id,
                            subject,
                            description,
                            status,
                            reference_number
                        )
                        VALUES
                        (
                            :user_id,
                            :category_id,
                            :office_id,
                            :subject,
                            :description,
                            'Submitted',
                            :reference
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

                    // Record initial request status
                    $history = $pdo->prepare("
                        INSERT INTO request_status_history
                        (
                            request_id,
                            old_status,
                            new_status,
                            remarks,
                            updated_by
                        )
                        VALUES
                        (
                            :request_id,
                            NULL,
                            'Submitted',
                            'Request submitted by student.',
                            :user_id
                        )
                    ");

                    $history->execute([
                        ':request_id' => $request_id,
                        ':user_id' => $_SESSION['user_id']
                    ]);

                    // Create notification
                    $notification = $pdo->prepare("
                        INSERT INTO notifications
                        (user_id, message)
                        VALUES (:user_id, :message)
                    ");

                    $notification->execute([
                        ':user_id' => $_SESSION['user_id'],
                        ':message' => $rt['notification'] . $reference
                    ]);

                    // Redirect after successful submission
                    header(
                        'Location: create.php?success=' .
                        urlencode($reference)
                    );

                    exit();
                }

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = $rt['general_error'];
            }
        }
    }
}

// Success message
if (isset($_GET['success'])) {
    $success = $rt['success'] . ' ' . $_GET['success'];
}
?>

<!DOCTYPE html>
<html lang="<?= e($currentLanguage) ?>">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?= e($rt['page_title']) ?> | Mattu University</title>

    <link
        rel="stylesheet"
        href="../../assets/css/style.css"
    >

    <style>
        /* SERVICE REQUEST PAGE */

        .request-page {
            width: 100%;
            max-width: 1050px;
            margin: 45px auto;
            padding: 0 20px 50px;
        }

        .request-container {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 38px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }

        /* Header */

        .request-header {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 38px;
        }

        .request-header .request-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: rgba(0, 128, 96, 0.12);
            font-size: 27px;
            margin: 0 auto 18px;
        }

        .request-header h1 {
            color: var(--text-main);
            font-size: clamp(25px, 4vw, 34px);
            font-weight: 750;
            margin: 0 0 10px;
            line-height: 1.3;
            text-align: center;
            width: 100%;
        }

        .request-header .subtitle {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.7;
            margin: 0 auto;
            max-width: 700px;
            text-align: center;
        }

        /* Messages */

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

        /* Form layout */

        .request-form {
            width: 100%;
        }

        .request-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .request-form .form-group {
            min-width: 0;
            margin-bottom: 25px;
        }

        .request-form .full-width {
            grid-column: 1 / -1;
        }

        /* Labels */

        .request-form label {
            display: block;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 650;
            margin-bottom: 10px;
        }

        .request-form label .required {
            color: #ef4444;
        }

        /* Inputs and dropdowns */

        .request-form input,
        .request-form select,
        .request-form textarea {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 15px 16px;
            border: 1px solid var(--border-color);
            border-radius: 11px;
            background: var(--bg-white);
            color: var(--text-main);
            font-family: inherit;
            font-size: 14px;
            line-height: 1.5;
            outline: none;
            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                background 0.25s ease;
        }

        .request-form input,
        .request-form select {
            min-height: 52px;
        }

        /* Modern dropdown */

        .request-form select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            min-height: 56px;
            padding: 15px 48px 15px 17px;
            border-radius: 12px;

            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%23006847' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");

            background-repeat: no-repeat;
            background-position: right 17px center;
            background-size: 18px;
            cursor: pointer;
        }

        .request-form select:hover {
            border-color: #008060;
            background-color: var(--bg-light);
        }

        .request-form select option {
            padding: 12px;
            background: var(--bg-white);
            color: var(--text-main);
        }

        .request-form textarea {
            min-height: 180px;
            resize: vertical;
        }

        .request-form input::placeholder,
        .request-form textarea::placeholder {
            color: var(--text-muted);
            opacity: 0.8;
        }

        /* Focus effect */

        .request-form input:focus,
        .request-form select:focus,
        .request-form textarea:focus {
            border-color: #008060;
            box-shadow: 0 0 0 4px rgba(0, 128, 96, 0.12);
            outline: none;
        }

        /* Form actions */

        .form-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 5px;
            padding-top: 10px;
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
            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .form-actions .btn:hover {
            transform: translateY(-2px);
        }

        .form-actions .btn-primary {
            box-shadow: 0 5px 15px rgba(0, 128, 96, 0.18);
        }

        /* Responsive */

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

            .request-header {
                margin-bottom: 28px;
            }

            .request-header h1 {
                font-size: 25px;
            }

            .request-header .subtitle {
                font-size: 14px;
            }

            .request-form input,
            .request-form select,
            .request-form textarea {
                font-size: 14px;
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

            <img
                src="../../assets/images/logo.png"
                alt="Mattu University Logo"
            >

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

            <div class="request-icon">
                📋
            </div>

            <h1><?= e($rt['page_title']) ?></h1>

            <p class="subtitle">
                <?= e($rt['subtitle']) ?>
            </p>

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

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(generate_csrf_token()) ?>"
            >

            <div class="request-form-grid">

                <!-- Service Category -->

                <div class="form-group">

                    <label for="category_id">
                        <?= e($rt['category']) ?>
                        <span class="required">*</span>
                    </label>

                    <select
                        name="category_id"
                        id="category_id"
                        required
                    >

                        <option value="">
                            <?= e($rt['select_category']) ?>
                        </option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= e($category['id']) ?>"
                                <?= (($_POST['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>
                            >
                                <?= e(
                                    $categoryTranslations[$currentLanguage][$category['name']]
                                    ?? $category['name']
                                ) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Responsible Office -->

                <div class="form-group">

                    <label for="office_id">
                        <?= e($rt['office']) ?>
                        <span class="required">*</span>
                    </label>

                    <select
                        name="office_id"
                        id="office_id"
                        required
                    >

                        <option value="">
                            <?= e($rt['select_office']) ?>
                        </option>

                        <?php foreach ($offices as $office): ?>

                            <option
                                value="<?= e($office['id']) ?>"
                                <?= (($_POST['office_id'] ?? '') == $office['id']) ? 'selected' : '' ?>
                            >
                                <?= e(
                                    $officeTranslations[$currentLanguage][$office['name']]
                                    ?? $office['name']
                                ) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Subject -->

                <div class="form-group full-width">

                    <label for="subject">
                        <?= e($rt['subject']) ?>
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="subject"
                        id="subject"
                        maxlength="255"
                        value="<?= e($_POST['subject'] ?? '') ?>"
                        placeholder="<?= e($rt['subject_placeholder']) ?>"
                        required
                    >

                </div>


                <!-- Description -->

                <div class="form-group full-width">

                    <label for="description">
                        <?= e($rt['description']) ?>
                        <span class="required">*</span>
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        placeholder="<?= e($rt['description_placeholder']) ?>"
                        required
                    ><?= e($_POST['description'] ?? '') ?></textarea>

                </div>

            </div>


            <!-- Buttons -->

            <div class="form-actions">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <?= e($rt['submit']) ?>
                </button>

                <a
                    href="../index.php"
                    class="btn btn-outline"
                >
                    <?= e($rt['cancel']) ?>
                </a>

            </div>

        </form>

    </section>

</main>


<script src="../../assets/js/script.js"></script>

</body>
</html>
```