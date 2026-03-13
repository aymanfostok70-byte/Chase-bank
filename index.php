<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chase - Personal Banking</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="chase-logo">
                <svg viewBox="0 0 40 40" width="60" height="60">
                    <rect x="5" y="5" width="12" height="12" fill="#117DBA"/>
                    <rect x="23" y="5" width="12" height="12" fill="#117DBA"/>
                    <rect x="5" y="23" width="12" height="12" fill="#117DBA"/>
                    <rect x="23" y="23" width="12" height="12" fill="#117DBA"/>
                </svg>
                <h1>Chase</h1>
            </div>

            <form method="POST" action="api/login.php" class="login-form">
                <h2>Sign in to your account</h2>

                <?php if (isset($_GET['error'])): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="email">Username or Email</label>
                    <input type="text" id="email" name="email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn-primary">Sign In</button>

                <div class="demo-accounts">
                    <p><strong>Demo Accounts:</strong></p>
                    <p>Email: john@chase.demo | Password: demo123</p>
                    <p>Email: jane@chase.demo | Password: demo123</p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
