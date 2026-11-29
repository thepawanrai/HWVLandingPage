<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!empty($_SESSION['hwv_admin_auth'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$isAdminConfigured = (ADMIN_PASSWORD_HASH !== '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isAdminConfigured) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Security session expired. Please refresh.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (hash_equals(ADMIN_USERNAME, $username) && password_verify($password, ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['hwv_admin_auth'] = true;
            $_SESSION['hwv_admin_user'] = $username;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid administrator username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title>Admin Login | Health Wealth Vaastu</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .admin-login-card { width: 100%; max-width: 420px; background: #fff; border: 1px solid var(--border-hairline); border-radius: 12px; padding: 36px 32px; box-shadow: var(--shadow-card); }
  </style>
</head>
<body>
  <div class="admin-login-wrap">
    <div class="admin-login-card">
      <p class="section-kicker">Health Wealth Vaastu</p>
      <h1 style="font-size: 1.5rem; margin-bottom: 20px;">Admin Sign In</h1>

      <?php if (!$isAdminConfigured): ?>
        <div class="form-alert form-alert-error">
          Administrator password hash is not configured yet. Set <code>ADMIN_PASSWORD_HASH</code> in <code>includes/config.php</code> using PHP <code>password_hash()</code>.
        </div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="form-alert form-alert-error"><?php echo e($error); ?></div>
      <?php endif; ?>

      <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?php echo e(getCsrfToken()); ?>">
        <div class="form-group" style="margin-bottom: 16px;">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" class="form-control" required autocomplete="username">
        </div>
        <div class="form-group" style="margin-bottom: 22px;">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary btn-full" <?php echo $isAdminConfigured ? '' : 'disabled'; ?>>
          Sign In to Dashboard
        </button>
      </form>
    </div>
  </div>
</body>
</html>
