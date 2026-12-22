
<?php
require_once '../../includes/functions.php';
require_once '../../config/db.php';
require_once '../../includes/languages.php';

require_login();

$error = '';
$success = '';
$categories = [];
$offices = [];

// Fetch categories and offices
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
    $error = 'Unable to load service information.';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        $error = 'Invalid security token. Please refresh the page.';
    } else {

        $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $office_id = filter_input(INPUT_POST, 'office_id', FILTER_VALIDATE_INT);

        $subject = trim($_POST['subject'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!$category_id || !$office_id || $subject === '' || $description === '') {

            $error = 'Please complete all required fields.';

        } elseif (strlen($subject) > 255) {

            $error = 'Subject must not exceed 255 characters.';

        } else {

            try {
                // Verify selected category and office exist
                $checkCategory = $pdo->prepare("
                    SELECT id FROM service_categories WHERE id = :id
                ");
                $checkCategory->execute([':id' => $category_id]);

                $checkOffice = $pdo->prepare("
                    SELECT id FROM offices WHERE id = :id
                ");
                $checkOffice->execute([':id' => $office_id]);

                if (!$checkCategory->fetch() || !$checkOffice->fetch()) {

                    $error = 'Invalid service category or office selected.';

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
                        INSERT INTO notifications (user_id, message)
                        VALUES (:user_id, :message)
                    ");

                    $notification->execute([
                        ':user_id' => $_SESSION['user_id'],
                        ':message' => 'Your service request has been submitted. Reference: ' . $reference
                    ]);

                    header(
                        'Location: create.php?success=' .
                        urlencode($reference)
                    );
                    exit();
                }

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}

if (isset($_GET['success'])) {
    $success = 'Your request was submitted successfully. Reference Number: ' .
               $_GET['success'];
}

$currentLanguage = get_current_language();
?>

<!DOCTYPE html>
<html lang="<?= e($currentLanguage) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Service Request | Mattu University</title>

    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        .request-container {
            max-width: 750px;
            margin: 50px auto;
            padding: 30px;
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }

        .request-container h1 {
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .request-container .subtitle {
            color: var(--text-muted);
            margin-bottom: 25px;
        }

        .request-form .form-group {
            margin-bottom: 20px;
        }

        .request-form label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-main);
            font-weight: 600;
        }

        .request-form input,
        .request-form select,
        .request-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-white);
            color: var(--text-main);
            font: inherit;
        }

        .request-form textarea {
            min-height: 150px;
            resize: vertical;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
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
            Back to Dashboard
        </a>
    </div>
</nav>

<main class="request-container">

    <h1>Submit Service Request</h1>

    <p class="subtitle">
        Complete the form below to request a university service.
    </p>

    <?php if ($error): ?>
        <div class="message error-message">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success-message">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="request-form">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(generate_csrf_token()) ?>"
        >

        <div class="form-group">
            <label for="category_id">Service Category *</label>

            <select name="category_id" id="category_id" required>
                <option value="">Select a service</option>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= e($category['id']) ?>"
                        <?= (($_POST['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>
                    >
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label for="office_id">Responsible Office *</label>

            <select name="office_id" id="office_id" required>
                <option value="">Select an office</option>

                <?php foreach ($offices as $office): ?>
                    <option
                        value="<?= e($office['id']) ?>"
                        <?= (($_POST['office_id'] ?? '') == $office['id']) ? 'selected' : '' ?>
                    >
                        <?= e($office['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label for="subject">Subject *</label>

            <input
                type="text"
                name="subject"
                id="subject"
                maxlength="255"
                value="<?= e($_POST['subject'] ?? '') ?>"
                placeholder="Enter your request subject"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description *</label>

            <textarea
                name="description"
                id="description"
                placeholder="Explain your request in detail..."
                required
            ><?= e($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                Submit Request
            </button>

            <a href="../index.php" class="btn btn-outline">
                Cancel
            </a>

        </div>

    </form>

</main>

<script src="../../assets/js/script.js"></script>

</body>
</html>
