<?php
session_start();
$users = require 'users.php';

$pages = [
    'admin' => 'admin.php',
    'Francine Flores' => 'home3.php',
    'Jerome Taylo' => 'home2.php',
];

if (isset($_SESSION['username'], $_SESSION['role'])) {
    $username = $_SESSION['username'];
    header('Location: ' . ($pages[$username] ?? 'index.php'));
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username]['pass'] === $password) {
        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        header('Location: ' . ($pages[$username] ?? 'index.php'));
        exit;
    }
    $error = 'Wrong username or password. Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-brand" aria-label="Student Portal introduction">
            <div class="login-brand-mark">SP</div>
            <div class="login-brand-copy">
                <p>Student information system</p>
                <h1>Welcome to<br>Student Portal</h1>
            </div>
        </section>

        <section class="login-form-panel">
            <div class="login-form">
                <p class="login-kicker">Account access</p>
                <h2>Sign in</h2>
                <p class="login-description">Enter your credentials to continue.</p>

                <?php if ($error): ?>
                    <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <form method="post">
                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" name="username" placeholder="Enter your username" value="<?= htmlspecialchars($username) ?>" required autofocus>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit">Sign in <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
