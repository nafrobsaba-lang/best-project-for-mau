
<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !verify_csrf_token($_POST['csrf_token'])
    ) {
        die('Invalid security token. Please refresh the page.');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {

        $stmt = $pdo->prepare("
            SELECT u.*, r.name AS role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = ? AND u.is_active = TRUE
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role_name'];
            $_SESSION['user_lang'] = $user['preferred_language'];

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
            $error = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Mattu Campus Hub</title>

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

<!-- Theme Toggle -->
<button
    type="button"
    id="theme-toggle"
    class="theme-toggle"
    aria-label="Switch color theme"
>
    🌙 Dark Mode
</button>

<main class="login-page">

    <div class="login-card">

        <div class="login-heading">

            <img
                src="../assets/images/logo.png"
                alt="Mattu University Logo"
                class="login-logo"
            >

            <h2>Welcome Back</h2>

            <p>Sign in to your Mattu Campus Hub account</p>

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

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your university email"
                    autocomplete="username"
                    required
                >

            </div>

            <div class="login-form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button
                type="submit"
                class="btn btn-primary login-submit"
            >
                Sign In
            </button>

        </form>

        <div class="login-back">
            <a href="../index.php">
                &larr; Back to Home
            </a>
        </div>

    </div>

</main>

<script src="../assets/js/script.js"></script>


</body>
</html>
