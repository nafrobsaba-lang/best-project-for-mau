
<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/languages.php';

$currentLanguage = get_current_language();

$loginTexts = [
    'en' => [
        'welcome' => 'Welcome Back',
        'subtitle' => 'Sign in to your Mattu Campus Hub account',
        'email_placeholder' => 'Enter your university email',
        'password_placeholder' => 'Enter your password',
        'empty_error' => 'Please enter your email and password.',
        'invalid_error' => 'Invalid email or password.',
        'security_error' => 'Invalid security token. Please refresh the page.',
        'back_home' => 'Back to Home',
        'dark_mode' => 'Dark Mode',
        'light_mode' => 'Light Mode',
        'no_account' => "Don't have an account?",
        'register' => 'Create Student Account'
    ],

    'or' => [
        'welcome' => 'Baga Nagaan Deebitan',
        'subtitle' => 'Herrega Buufata Dijitaalaa Yuunivarsiitii Mattuu keessanitti seenaa',
        'email_placeholder' => 'Imeelii yuunivarsiitii keessanii galchaa',
        'password_placeholder' => 'Jecha darbii keessan galchaa',
        'empty_error' => 'Maaloo imeelii fi jecha darbii keessan galchaa.',
        'invalid_error' => 'Imeelii ykn jechi darbii sirrii miti.',
        'security_error' => 'Mallattoon nageenyaa sirrii miti. Fuula haaromsaa.',
        'back_home' => 'Gara Fuula Jalqabaatti Deebi’i',
        'dark_mode' => 'Haala Dukkanaa',
        'light_mode' => 'Haala Ifaa',
        'no_account' => 'Herrega hin qabduu?',
        'register' => 'Herrega Barataa Uumi'
    ],

    'am' => [
        'welcome' => 'እንኳን ደህና መጡ',
        'subtitle' => 'ወደ መቱ ዩኒቨርሲቲ ዲጂታል ካምፓስ መለያዎ ይግቡ',
        'email_placeholder' => 'የዩኒቨርሲቲ ኢሜይልዎን ያስገቡ',
        'password_placeholder' => 'የይለፍ ቃልዎን ያስገቡ',
        'empty_error' => 'እባክዎ ኢሜይልና የይለፍ ቃል ያስገቡ።',
        'invalid_error' => 'የኢሜይል ወይም የይለፍ ቃል ስህተት ነው።',
        'security_error' => 'የደህንነት ምልክቱ ልክ አይደለም። ገጹን ያድሱ።',
        'back_home' => 'ወደ መነሻ ተመለስ',
        'dark_mode' => 'ጨለማ ሁኔታ',
        'light_mode' => 'ብርሃን ሁኔታ',
        'no_account' => 'መለያ የለዎትም?',
        'register' => 'የተማሪ መለያ ይፍጠሩ'
    ],

    'ti' => [
        'welcome' => 'እንቋዕ ብደሓን መፃእኩም',
        'subtitle' => 'ናብ መለያ ዲጂታላዊ ማእከል ካምፓስ ዩኒቨርሲቲ መቱ እቶ',
        'email_placeholder' => 'ኢመይል ዩኒቨርሲቲኻ ኣእቱ',
        'password_placeholder' => 'መሕለፊ ቃልካ ኣእቱ',
        'empty_error' => 'በጃኻ ኢመይልን መሕለፊ ቃልን ኣእቱ።',
        'invalid_error' => 'ኢመይል ወይ መሕለፊ ቃል ትኽክል ኣይኮነን።',
        'security_error' => 'ምልክት ድሕንነት ትኽክል ኣይኮነን። ገጽ ኣሐድስ።',
        'back_home' => 'ናብ መበገሲ ተመለስ',
        'dark_mode' => 'ጸልማት ሁነታ',
        'light_mode' => 'ብርሃን ሁነታ',
        'no_account' => 'መለያ የብልካን?',
        'register' => 'መለያ ተማሃራይ ፍጠር'
    ]
];

$txt = $loginTexts[$currentLanguage] ?? $loginTexts['en'];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        die(e($txt['security_error']));
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {

        $error = $txt['empty_error'];

    } else {

        $stmt = $pdo->prepare("
            SELECT u.*, r.name AS role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = ? AND u.is_active = TRUE
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role_name'];

            $supportedLanguages = get_supported_languages();

            if (
                isset($_SESSION['language']) &&
                array_key_exists($_SESSION['language'], $supportedLanguages)
            ) {
                $selectedLanguage = $_SESSION['language'];

            } elseif (
                isset($user['preferred_language']) &&
                array_key_exists($user['preferred_language'], $supportedLanguages)
            ) {
                $selectedLanguage = $user['preferred_language'];

            } else {
                $selectedLanguage = 'en';
            }

            set_current_language($selectedLanguage);

            $languageStmt = $pdo->prepare("
                UPDATE users
                SET preferred_language = ?
                WHERE id = ?
            ");

            $languageStmt->execute([
                $selectedLanguage,
                $user['id']
            ]);

            $audit = $pdo->prepare("
                INSERT INTO audit_logs (user_id, action, details)
                VALUES (?, ?, ?)
            ");

            $audit->execute([
                $user['id'],
                'Login',
                'User logged in successfully'
            ]);

            header('Location: ../dashboard/index.php');
            exit();

        } else {

            $error = $txt['invalid_error'];

        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= e($currentLanguage) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e(t('login')) ?> | Mattu Campus Hub</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            padding: 11px 18px;
            border: 1px solid var(--border-light);
            border-radius: 30px;
            background: var(--bg-white);
            color: var(--text-dark);
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .theme-toggle:hover {
            border-color: var(--primary-green);
            transform: translateY(-2px);
        }

        .login-page {
            min-height: 100vh;
        }

        .login-card {
            animation: loginAppear 0.6s ease;
        }

        .register-prompt {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: var(--text-dark);
        }

        .register-prompt a {
            display: inline-block;
            margin-top: 8px;
            color: var(--primary-green);
            font-weight: 700;
            text-decoration: none;
        }

        .register-prompt a:hover {
            text-decoration: underline;
        }

        @keyframes loginAppear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-card {
                animation: none;
            }
        }
    </style>
</head>

<body>

    <button
        type="button"
        id="theme-toggle"
        class="theme-toggle"
        aria-label="Switch color theme"
    >
        🌙 <?= e($txt['dark_mode']) ?>
    </button>

    <main class="login-page">

        <div class="login-card">

            <div class="login-heading">

                <img
                    src="../assets/images/logo.png"
                    alt="Mattu University Logo"
                    class="login-logo"
                >

                <h2><?= e($txt['welcome']) ?></h2>

                <p><?= e($txt['subtitle']) ?></p>

            </div>

            <?php if ($error !== ''): ?>
                <div class="login-error" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(generate_csrf_token()) ?>"
                >

                <div class="login-form-group">

                    <label for="email">
                        <?= e(t('email')) ?>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="<?= e($txt['email_placeholder']) ?>"
                        autocomplete="username"
                        required
                    >

                </div>

                <div class="login-form-group">

                    <label for="password">
                        <?= e(t('password')) ?>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="<?= e($txt['password_placeholder']) ?>"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-primary login-submit"
                >
                    <?= e(t('sign_in')) ?>
                </button>

            </form>

            <div class="register-prompt">

                <p><?= e($txt['no_account']) ?></p>

                <a href="register.php">
                    <?= e($txt['register']) ?>
                </a>

            </div>

            <div class="login-back">

                <a href="../index.php">
                    &larr; <?= e($txt['back_home']) ?>
                </a>

            </div>

        </div>

    </main>

    <script src="../assets/js/script.js"></script>

</body>
</html>
