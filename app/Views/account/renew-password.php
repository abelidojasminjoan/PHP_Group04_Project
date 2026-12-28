<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $initialStaffPassword */
/** @var mixed $error */
/** @var mixed $policy */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renew Password | PureVia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
</head>
<body class="auth-page">
<main class="auth-shell">
    <section class="auth-visual" aria-label="PureVia skincare">
        <a class="auth-brand" href="<?= BASE_URL ?>/index.php" aria-label="PureVia home">
            <img src="<?= BASE_URL ?>/assets/images/logo/purevia_logo_1.png" alt="PureVia" width="168" height="168">
        </a>
        <h2 class="auth-visual-title">Skincare,<br>made simple.</h2>
    </section>
    <section class="auth-content">
        <div class="auth-form-area">
            <div class="auth-heading">
                <p class="auth-eyebrow">ACCOUNT SECURITY</p>
                <h1><?= $initialStaffPassword ? 'Change your initial password' : 'Renew your password' ?></h1>
                <p class="auth-subtitle"><?= $initialStaffPassword ? 'Enter your current staff password, then create a unique password that only you know.' : 'Your password has expired. Choose a new password to continue.' ?></p>
            </div>
            <p class="auth-form-error" role="alert" <?= $error === '' ? 'hidden' : '' ?>><?= pvHtml($error) ?></p>
            <form method="POST" action="<?= BASE_URL ?>/account/renew-password.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= pvHtml(csrfToken()) ?>">
                <div class="auth-field">
                    <label for="renewCurrentPassword">Current Password</label>
                    <input type="password" id="renewCurrentPassword" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="auth-field">
                    <label for="renewNewPassword">New Password</label>
                    <input type="password" id="renewNewPassword" name="new_password" autocomplete="new-password" minlength="<?= (int) $policy['password_min_length'] ?>" aria-describedby="renewRequirements" required>
                </div>
                <ul id="renewRequirements" class="auth-subtitle">
                    <?php foreach (securityPasswordRequirements($policy) as $requirement): ?>
                        <li><?= pvHtml($requirement) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="auth-field">
                    <label for="renewConfirmPassword">Confirm New Password</label>
                    <input type="password" id="renewConfirmPassword" name="confirm_password" autocomplete="new-password" required>
                </div>
                <button type="submit" class="auth-submit">Update Password</button>
            </form>
            <p class="auth-switch-text"><a href="<?= BASE_URL ?>/actions/auth/logout.php">Sign out</a></p>
        </div>
    </section>
</main>
</body>
</html>
