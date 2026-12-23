
<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/languages.php';

$currentLanguage = get_current_language();

$texts = [
    'en' => [
        'title' => 'Create Student Account',
        'subtitle' => 'Register to access Mattu University Digital Campus Hub',
        'name' => 'Full Name',
        'email' => 'University Email',
        'password' => 'Password',
        'confirm' => 'Confirm Password',
        'button' => 'Create Account',
        'login' => 'Already have an account? Login',
        'back' => 'Back to Home',
        'empty' => 'Please fill in all fields.',
        'password_mismatch' => 'Passwords do not match.',
        'weak_password' => 'Password must contain at least 8 characters.',
        'exists' => 'This email is already registered.',
        'success' => 'Your account has been created successfully. You can now log in.',
        'error' => 'Registration failed. Please try again.',
        'security' => 'Invalid security token. Please refresh the page.'
    ],

    'or' => [
        'title' => 'Herrega Barataa Uumuu',
        'subtitle' => 'Buufata Dijitaalaa Yuunivarsiitii Mattuu fayyadamuuf galmaa\'aa',
        'name' => 'Maqaa Guutuu',
        'email' => 'Imeelii Yuunivarsiitii',
        'password' => 'Jecha Darbii',
        'confirm' => 'Jecha Darbii Mirkaneessi',
        'button' => 'Herrega Uumi',
        'login' => 'Herrega qabduu? Seeni',
        'back' => 'Gara Fuula Jalqabaatti',
        'empty' => 'Maaloo bakka hundaa guuti.',
        'password_mismatch' => 'Jechoonni darbii wal hin siman.',
        'weak_password' => 'Jechi darbii yoo xiqqaate qubee 8 qabaachuu qaba.',
        'exists' => 'Imeeliin kun duraan galmaa\'eera.',
        'success' => 'Herregni kee milkaa\'inaan uumameera. Amma seenuu dandeessa.',
        'error' => 'Galmeen hin milkoofne. Irra deebi\'ii yaali.',
        'security' => 'Mallattoon nageenyaa sirrii miti. Fuula haaromsi.'
    ],

    'am' => [
        'title' => 'የተማሪ መለያ ይፍጠሩ',
        'subtitle' => 'የመቱ ዩኒቨርሲቲ ዲጂታል ካምፓስ ለመጠቀም ይመዝገቡ',
        'name' => 'ሙሉ ስም',
        'email' => 'የዩኒቨርሲቲ ኢሜይል',
        'password' => 'የይለፍ ቃል',
        'confirm' => 'የይለፍ ቃል ያረጋግጡ',
        'button' => 'መለያ ይፍጠሩ',
        'login' => 'መለያ አለዎት? ይግቡ',
        'back' => 'ወደ መነሻ ተመለስ',
        'empty' => 'እባክዎ ሁሉንም ቦታዎች ይሙሉ።',
        'password_mismatch' => 'የይለፍ ቃሎች አይዛመዱም።',
        'weak_password' => 'የይለፍ ቃሉ ቢያንስ 8 ቁምፊዎች ሊኖሩት ይገባል።',
        'exists' => 'ይህ ኢሜይል አስቀድሞ ተመዝግቧል።',
        'success' => 'መለያዎ በተሳካ ሁኔታ ተፈጥሯል። አሁን መግባት ይችላሉ።',
        'error' => 'ምዝገባው አልተሳካም። እንደገና ይሞክሩ።',
        'security' => 'የደህንነት ምልክቱ ልክ አይደለም። ገጹን ያድሱ።'
    ],

    'ti' => [
        'title' => 'መለያ ተማሃራይ ፍጠር',
        'subtitle' => 'ንማእከል ዲጂታላዊ ካምፓስ መቱ ዩኒቨርሲቲ ንምጥቃም ተመዝገብ',
        'name' => 'ምሉእ ስም',
        'email' => 'ኢመይል ዩኒቨርሲቲ',
        'password' => 'መሕለፊ ቃል',
        'confirm' => 'መሕለፊ ቃል ኣረጋግጽ',
        'button' => 'መለያ ፍጠር',
        'login' => 'መለያ ኣለካ? እቶ',
        'back' => 'ናብ መበገሲ ተመለስ',
        'empty' => 'በጃኻ ኩሉ ቦታታት ምላእ።',
        'password_mismatch' => 'መሕለፊ ቃላት ኣይሰማምዑን።',
        'weak_password' => 'መሕለፊ ቃል ብውሑዱ 8 ፊደላት ክህልዎ ኣለዎ።',
        'exists' => 'እዚ ኢመይል ቀዲሙ ተመዝጊቡ ኣሎ።',
        'success' => 'መለያኻ ብዓወት ተፈጢሩ። ሕጂ ክትኣቱ ትኽእል።',
        'error' => 'ምዝገባ ኣይተዓወተን። እንደገና ፈትን።',
        'security' => 'ምልክት ድሕንነት ትኽክል ኣይኮነን። ገጽ ኣሐድስ።'
    ]
];

$txt = $texts[$currentLanguage] ?? $texts['en'];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        $error = $txt['security'];

    } else {

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (
            $fullName === '' ||
            $email === '' ||
            $password === '' ||
            $confirmPassword === ''
        ) {
            $error = $txt['empty'];

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = $txt['empty'];

        } elseif ($password !== $confirmPassword) {
            $error = $txt['password_mismatch'];

        } elseif (strlen($password) < 8) {
            $error = $txt['weak_password'];

        } else {

            try {
                $check = $pdo->prepare(
                    "SELECT id FROM users WHERE email = ? LIMIT 1"
                );
                $check->execute([$email]);

                if ($check->fetch()) {
                    $error = $txt['exists'];

                } else {

                    // Public registration creates Student accounts only.
                    $roleStmt = $pdo->prepare(
                        "SELECT id FROM roles WHERE name = ? LIMIT 1"
                    );
                    $roleStmt->execute(['Student']);

                    $studentRole = $roleStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$studentRole) {
                        $error = $txt['error'];

                    } else {

                        $passwordHash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $insert = $pdo->prepare("
                            INSERT INTO users
                            (
                                role_id,
                                full_name,
                                email,
                                password_hash,
                                preferred_language
                            )
                            VALUES (?, ?, ?, ?, ?)
                        ");

                        $insert->execute([
                            $studentRole['id'],
                            $fullName,
                            $email,
                            $passwordHash,
                            $currentLanguage
                        ]);

                        $success = $txt['success'];
                    }
                }

            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $error = $txt['error'];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= e($currentLanguage) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($txt['title']) ?> | Mattu Campus Hub</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<main class="login-page">

    <div class="login-card">

        <div class="login-heading">

            <img
                src="../assets/images/logo.png"
                alt="Mattu University Logo"
                class="login-logo"
            >

            <h2><?= e($txt['title']) ?></h2>

            <p><?= e($txt['subtitle']) ?></p>

        </div>

        <?php if ($error !== ''): ?>

            <div class="login-error" role="alert">
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <?php if ($success !== ''): ?>

            <div class="login-success" role="status">

                <?= e($success) ?>

                <p>
                    <a href="login.php">
                        <?= e($txt['login']) ?>
                    </a>
                </p>

            </div>

        <?php else: ?>

            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(generate_csrf_token()) ?>"
                >

                <div class="login-form-group">

                    <label for="full_name">
                        <?= e($txt['name']) ?>
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >

                </div>


                <div class="login-form-group">

                    <label for="email">
                        <?= e($txt['email']) ?>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        autocomplete="email"
                        required
                    >

                </div>


                <div class="login-form-group">

                    <label for="password">
                        <?= e($txt['password']) ?>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                </div>


                <div class="login-form-group">

                    <label for="confirm_password">
                        <?= e($txt['confirm']) ?>
                    </label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-primary login-submit"
                >
                    <?= e($txt['button']) ?>
                </button>

            </form>

        <?php endif; ?>


        <div class="login-back">

            <p>
                <a href="login.php">
                    <?= e($txt['login']) ?>
                </a>
            </p>

            <a href="../index.php">
                &larr; <?= e($txt['back']) ?>
            </a>

        </div>

    </div>

</main>

<script src="../assets/js/script.js"></script>

</body>
</html>
