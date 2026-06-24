<?php
session_start();
require __DIR__ . '/includes/db_pdo.php';
require_once __DIR__ . '/includes/lang.php';

$error = '';
$success = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Fetch user from database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Check password: support both new password_hash and legacy MD5
        $valid = false;
        if (password_verify($password, $user['password'])) {
            $valid = true;
        } elseif ($user['password'] === md5($password)) {
            // Legacy MD5 password — upgrade it
            $valid = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $updateStmt->execute([$newHash, $user['user_id']]);
        }

        if ($valid) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            header("Location: account.php");
            exit();
        } else {
            $error = t('invalid_credentials');
        }
    } else {
        $error = t('invalid_credentials');
    }
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['reg_username']);
    $password = $_POST['reg_password'];
    $email = trim($_POST['reg_email']);

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $error = t('username_exists');
    } else {
        // Hash the password securely
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
        if ($stmt->execute([$username, $hashed, $email])) {
            $success = t('account_created');
        } else {
            $error = t('account_failed');
        }
    }
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Brand Hero Section -->
    <div class="brand-hero" style="background: var(--bg-header-gradient);">
        <h1><?php echo t('site_name'); ?></h1>
        <p><?php echo t('welcome_back'); ?></p>
    </div>

    <div class="container auth-section">
        <?php if ($error): ?>
            <div class="alert alert-danger text-center mx-auto mb-4" style="max-width: 600px;">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success text-center mx-auto mb-4" style="max-width: 600px;">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center g-5">
            
            <!-- Login Card -->
            <div class="col-md-5">
                <div class="auth-card fade-in-up delay-1">
                    <h2><i class="fas fa-sign-in-alt me-2"></i> <?php echo t('sign_in'); ?></h2>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label"><?php echo t('username'); ?></label>
                            <input type="text" class="form-control" id="username" name="username" required placeholder="<?php echo t('enter_username'); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label"><?php echo t('password'); ?></label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="<?php echo t('enter_password'); ?>">
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 py-2 mt-3">
                            <i class="fas fa-sign-in-alt me-2"></i> <?php echo t('login'); ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Register Card -->
            <div class="col-md-5">
                <div class="auth-card fade-in-up delay-2">
                    <h2><i class="fas fa-user-plus me-2"></i> <?php echo t('create_account'); ?></h2>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="reg_username" class="form-label"><?php echo t('username'); ?></label>
                            <input type="text" class="form-control" id="reg_username" name="reg_username" required placeholder="<?php echo t('choose_username'); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="reg_email" class="form-label"><?php echo t('email'); ?></label>
                            <input type="email" class="form-control" id="reg_email" name="reg_email" required placeholder="<?php echo t('email_placeholder'); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="reg_password" class="form-label"><?php echo t('password'); ?></label>
                            <input type="password" class="form-control" id="reg_password" name="reg_password" required placeholder="<?php echo t('create_strong_password'); ?>">
                        </div>
                        <button type="submit" name="register" class="btn btn-success w-100 py-2 mt-3">
                            <i class="fas fa-user-plus me-2"></i> <?php echo t('register'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
