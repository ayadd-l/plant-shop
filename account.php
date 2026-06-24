<?php
session_start();
require __DIR__ . '/includes/db_pdo.php';
require_once __DIR__ . '/includes/lang.php';

// Redirect to login page if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Auto-migrate users table schema if columns are missing
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'fullname'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN fullname VARCHAR(255) NULL AFTER email");
    }
    
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'phone'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(50) NULL AFTER fullname");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'address'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN address TEXT NULL AFTER phone");
    }
} catch (PDOException $e) {
    // Fail silently
}

// Fetch user details
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Fetch user's orders by user_id
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Profile Update
$success_msg = '';
$error_msg = '';

if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}

if (isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    if (empty($email)) {
        $error_msg = t('enter_email');
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ?, phone = ?, address = ? WHERE user_id = ?");
            $stmt->execute([$fullname, $email, $phone, $address, $user_id]);
            $_SESSION['success_msg'] = t('profile_updated');
            header("Location: " . langUrl('account.php'));
            exit();
        } catch (PDOException $e) {
            $error_msg = $e->getMessage();
        }
    }
}

// Handle Password Change
if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
        $error_msg = t('enter_password');
    } elseif ($new_pass !== $confirm_pass) {
        $error_msg = t('passwords_dont_match');
    } else {
        // Verify current password
        // Support legacy MD5 and new password_hash
        $is_valid = false;
        if (password_verify($current_pass, $user['password'])) {
            $is_valid = true;
        } elseif (md5($current_pass) === $user['password']) {
            $is_valid = true;
        }
        
        if ($is_valid) {
            try {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $stmt->execute([$new_hash, $user_id]);
                $_SESSION['success_msg'] = t('password_updated');
                header("Location: " . langUrl('account.php'));
                exit();
            } catch (PDOException $e) {
                $error_msg = $e->getMessage();
            }
        } else {
            $error_msg = t('current_password_invalid');
        }
    }
}

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Statistics calculations
$total_orders = count($orders);

$stmt = $pdo->prepare("
    SELECT SUM(oi.price * oi.quantity) 
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.order_id
    WHERE o.user_id = ? AND o.status = 'Completed'
");
$stmt->execute([$user_id]);
$total_spent = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM orders 
    WHERE user_id = ? AND status IN ('Pending', 'Processing', 'Shipped')
");
$stmt->execute([$user_id]);
$active_orders_count = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM orders 
    WHERE user_id = ? AND status = 'Completed'
");
$stmt->execute([$user_id]);
$completed_orders_count = $stmt->fetchColumn() ?: 0;

?>

<?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="container mt-5 mb-5">
        <h1 class="mb-4" style="font-weight: 800; color: var(--text-primary);">
            <i class="fas fa-user-circle me-2"></i> <?php echo t('my_account'); ?>
        </h1>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: var(--radius-md);">
                <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($success_msg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: var(--radius-md);">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error_msg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Navigation Sidebar -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card p-3 shadow-sm border-0 bg-card" style="border-radius: var(--radius-lg);">
                    <div class="text-center mb-3">
                        <div class="user-avatar-placeholder mb-2">
                            <i class="fas fa-user-circle fa-4x text-primary"></i>
                        </div>
                        <h5 class="mb-0 text-primary" style="font-weight: 700;">
                            <?php echo htmlspecialchars($user['fullname'] ?: $user['username']); ?>
                        </h5>
                        <small class="text-muted d-block mb-1"><?php echo htmlspecialchars($user['email']); ?></small>
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-1" style="font-size: 0.75rem; border-radius: var(--radius-pill);">
                            <i class="fas fa-shield-alt me-1"></i> <?php echo htmlspecialchars($user['role']); ?>
                        </span>
                    </div>
                    
                    <div class="nav flex-column nav-pills mt-2 gap-1" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start py-2 px-3 align-middle" id="v-pills-dashboard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-dashboard" type="button" role="tab" style="border-radius: var(--radius-md);">
                            <i class="fas fa-tachometer-alt me-2 text-primary"></i> <?php echo t('dashboard'); ?>
                        </button>
                        <button class="nav-link text-start py-2 px-3" id="v-pills-orders-tab" data-bs-toggle="pill" data-bs-target="#v-pills-orders" type="button" role="tab" style="border-radius: var(--radius-md);">
                            <i class="fas fa-box me-2 text-primary"></i> <?php echo t('my_orders'); ?>
                        </button>
                        <button class="nav-link text-start py-2 px-3" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" style="border-radius: var(--radius-md);">
                            <i class="fas fa-user-edit me-2 text-primary"></i> <?php echo t('profile'); ?>
                        </button>
                        <button class="nav-link text-start py-2 px-3" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button" role="tab" style="border-radius: var(--radius-md);">
                            <i class="fas fa-shield-alt me-2 text-primary"></i> <?php echo t('security'); ?>
                        </button>
                    </div>
                    <hr class="my-3 text-muted opacity-25">
                    
                    <div class="d-flex flex-column gap-2">
                        <?php if ($user['role'] === 'admin'): ?>
                            <a href="admin_dashboard.php" class="btn btn-primary w-100 py-2" style="border-radius: var(--radius-md);">
                                <i class="fas fa-tachometer-alt me-1"></i> <?php echo t('nav_admin'); ?>
                            </a>
                        <?php endif; ?>
                        
                        <form method="POST" class="mb-0 w-100">
                            <button type="submit" name="logout" class="btn btn-outline-danger w-100 py-2" style="border-radius: var(--radius-md);">
                                <i class="fas fa-sign-out-alt me-1"></i> <?php echo t('logout'); ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9 col-md-8">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- Dashboard Tab -->
                    <div class="tab-pane fade show active" id="v-pills-dashboard" role="tabpanel">
                        <div class="card p-4 shadow-sm border-0 mb-4 bg-card" style="border-radius: var(--radius-lg); background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.05) 0%, rgba(var(--primary-rgb), 0) 100%);">
                            <h2 style="font-weight: 700; color: var(--text-primary);">
                                <?php echo t('welcome_user'); ?> <?php echo htmlspecialchars($user['fullname'] ?: $user['username']); ?>!
                            </h2>
                            <p class="text-muted mb-0">
                                <i class="far fa-calendar-alt me-2"></i> <?php echo t('member_since'); ?>: <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
                            </p>
                        </div>

                        <!-- Stat Cards Grid -->
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <div class="card p-3 shadow-sm border-0 text-center bg-card h-100" style="border-radius: var(--radius-md); border-bottom: 4px solid var(--primary) !important;">
                                    <div class="mb-2 text-primary">
                                        <i class="fas fa-shopping-bag fa-2x"></i>
                                    </div>
                                    <h6 class="text-muted mb-1"><?php echo t('total_orders'); ?></h6>
                                    <h3 class="mb-0" style="font-weight: 800; color: var(--text-primary);"><?php echo $total_orders; ?></h3>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card p-3 shadow-sm border-0 text-center bg-card h-100" style="border-radius: var(--radius-md); border-bottom: 4px solid #10b981 !important;">
                                    <div class="mb-2" style="color: #10b981;">
                                        <i class="fas fa-hand-holding-usd fa-2x"></i>
                                    </div>
                                    <h6 class="text-muted mb-1"><?php echo t('total_spent'); ?></h6>
                                    <h3 class="mb-0" style="font-weight: 800; color: var(--text-primary);">$<?php echo number_format($total_spent, 2); ?></h3>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card p-3 shadow-sm border-0 text-center bg-card h-100" style="border-radius: var(--radius-md); border-bottom: 4px solid #f59e0b !important;">
                                    <div class="mb-2" style="color: #f59e0b;">
                                        <i class="fas fa-truck fa-2x"></i>
                                    </div>
                                    <h6 class="text-muted mb-1"><?php echo t('active_orders'); ?></h6>
                                    <h3 class="mb-0" style="font-weight: 800; color: var(--text-primary);"><?php echo $active_orders_count; ?></h3>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Overview details -->
                        <div class="card p-4 shadow-sm border-0 bg-card" style="border-radius: var(--radius-lg);">
                            <h5 class="mb-3" style="font-weight: 700; color: var(--text-primary); border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                                <i class="fas fa-info-circle me-2 text-primary"></i> <?php echo t('profile'); ?>
                            </h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <span class="d-block text-muted" style="font-size: 0.85rem;"><?php echo t('username'); ?></span>
                                    <strong style="color: var(--text-primary);"><?php echo htmlspecialchars($user['username']); ?></strong>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <span class="d-block text-muted" style="font-size: 0.85rem;"><?php echo t('email'); ?></span>
                                    <strong style="color: var(--text-primary);"><?php echo htmlspecialchars($user['email']); ?></strong>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <span class="d-block text-muted" style="font-size: 0.85rem;"><?php echo t('phone'); ?></span>
                                    <strong style="color: var(--text-primary);"><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></strong>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <span class="d-block text-muted" style="font-size: 0.85rem;"><?php echo t('address'); ?></span>
                                    <strong style="color: var(--text-primary);"><?php echo htmlspecialchars($user['address'] ?: '-'); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="v-pills-orders" role="tabpanel">
                        <div class="card p-4 shadow-sm border-0 bg-card" style="border-radius: var(--radius-lg);">
                            <h3 class="mb-4" style="font-weight: 700; color: var(--text-primary);">
                                <i class="fas fa-box me-2 text-primary"></i> <?php echo t('my_orders'); ?>
                            </h3>
                            
                            <?php if (empty($orders)): ?>
                                <div class="alert alert-warning border-0" style="border-radius: var(--radius-md);">
                                    <i class="fas fa-info-circle me-2"></i> <?php echo t('no_orders'); ?>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th><?php echo t('order_id'); ?></th>
                                                <th><?php echo t('order_date'); ?></th>
                                                <th><?php echo t('total'); ?></th>
                                                <th><?php echo t('status'); ?></th>
                                                <th><?php echo t('actions'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orders as $order): ?>
                                                <?php
                                                $stmt = $pdo->prepare("SELECT SUM(oi.price * oi.quantity) AS total_price FROM order_items oi WHERE oi.order_id = ?");
                                                $stmt->execute([$order['order_id']]);
                                                $total = $stmt->fetchColumn();
                                                
                                                // Setup status class
                                                $status_class = 'bg-secondary';
                                                $status_lower = strtolower($order['status']);
                                                if ($status_lower === 'pending') $status_class = 'bg-warning text-dark';
                                                elseif ($status_lower === 'processing') $status_class = 'bg-info';
                                                elseif ($status_lower === 'shipped') $status_class = 'bg-primary';
                                                elseif ($status_lower === 'completed') $status_class = 'bg-success';
                                                elseif ($status_lower === 'cancelled') $status_class = 'bg-danger';
                                                ?>
                                                <tr>
                                                    <td><strong>#<?php echo htmlspecialchars($order['order_id']); ?></strong></td>
                                                    <td class="text-muted" style="font-size: 0.9rem;">
                                                        <?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?>
                                                    </td>
                                                    <td class="text-price" style="font-weight: 700;">$<?php echo number_format($total, 2); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo $status_class; ?> px-3 py-2" style="border-radius: var(--radius-pill); font-weight: 600; font-size: 0.8rem;">
                                                            <?php echo t($status_lower); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#orderDetailModal-<?php echo $order['order_id']; ?>" style="border-radius: var(--radius-md);">
                                                                <i class="fas fa-eye me-1"></i> <?php echo t('view'); ?>
                                                            </button>
                                                            <a href="order_confirmation.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>" class="btn btn-outline-secondary btn-sm" style="border-radius: var(--radius-md);">
                                                                <i class="fas fa-print"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Profile Tab -->
                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel">
                        <div class="card p-4 shadow-sm border-0 bg-card" style="border-radius: var(--radius-lg);">
                            <h3 class="mb-4" style="font-weight: 700; color: var(--text-primary);">
                                <i class="fas fa-user-edit me-2 text-primary"></i> <?php echo t('profile'); ?>
                            </h3>
                            
                            <form method="POST" action="" class="needs-validation" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username_display" class="form-label text-muted" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('username'); ?></label>
                                        <input type="text" class="form-control" id="username_display" value="<?php echo htmlspecialchars($user['username']); ?>" disabled style="background-color: var(--bg-secondary); border-color: var(--border-color);">
                                        <small class="form-text text-muted" style="font-size: 0.75rem;">Username cannot be changed.</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="fullname" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('full_name'); ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control border-start-0" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>" placeholder="<?php echo t('full_name'); ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('email'); ?> <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control border-start-0" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required placeholder="<?php echo t('email_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('phone'); ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-phone"></i></span>
                                            <input type="text" class="form-control border-start-0" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+964 770 000 0000">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="address" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('shipping_address'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-map-marker-alt"></i></span>
                                        <textarea class="form-control border-start-0" id="address" name="address" rows="3" placeholder="<?php echo t('shipping_address'); ?>"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <button type="submit" name="update_profile" class="btn btn-primary px-4 py-2" style="border-radius: var(--radius-md);">
                                    <i class="fas fa-save me-1"></i> <?php echo t('save_profile'); ?>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Security Tab -->
                    <div class="tab-pane fade" id="v-pills-security" role="tabpanel">
                        <div class="card p-4 shadow-sm border-0 bg-card" style="border-radius: var(--radius-lg);">
                            <h3 class="mb-4" style="font-weight: 700; color: var(--text-primary);">
                                <i class="fas fa-lock me-2 text-primary"></i> <?php echo t('change_password'); ?>
                            </h3>
                            
                            <form method="POST" action="" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="current_password" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('current_password'); ?> <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-key"></i></span>
                                        <input type="password" class="form-control border-start-0" id="current_password" name="current_password" required placeholder="<?php echo t('current_password'); ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="new_password" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('new_password'); ?> <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                                            <input type="password" class="form-control border-start-0" id="new_password" name="new_password" required placeholder="<?php echo t('new_password'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirm_password" class="form-label text-primary-emphasis" style="font-weight: 600; font-size: 0.9rem;"><?php echo t('confirm_password'); ?> <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fas fa-check-double"></i></span>
                                            <input type="password" class="form-control border-start-0" id="confirm_password" name="confirm_password" required placeholder="<?php echo t('confirm_password'); ?>">
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" name="change_password" class="btn btn-primary px-4 py-2 mt-2" style="border-radius: var(--radius-md);">
                                    <i class="fas fa-shield-alt me-1"></i> <?php echo t('change_password'); ?>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modals (Rendered outside the main table body to avoid DOM rendering bugs) -->
    <?php foreach ($orders as $order): ?>
        <?php
        // Fetch order items for this modal
        $stmt = $pdo->prepare("
            SELECT oi.*, p.name AS product_name, p.image AS product_image 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order['order_id']]);
        $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch total
        $stmt = $pdo->prepare("SELECT SUM(oi.price * oi.quantity) AS total_price FROM order_items oi WHERE oi.order_id = ?");
        $stmt->execute([$order['order_id']]);
        $order_total = $stmt->fetchColumn() ?: 0;
        ?>
        <div class="modal fade" id="orderDetailModal-<?php echo $order['order_id']; ?>" tabindex="-1" aria-labelledby="orderDetailModalLabel-<?php echo $order['order_id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content bg-card border-0 shadow" style="border-radius: var(--radius-lg);">
                    <div class="modal-header border-0 pb-0" style="padding: 24px 24px 10px 24px;">
                        <h4 class="modal-title" id="orderDetailModalLabel-<?php echo $order['order_id']; ?>" style="font-weight: 700; color: var(--text-primary);">
                            <?php echo t('order_details'); ?> #<?php echo htmlspecialchars($order['order_id']); ?>
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 10px 24px 24px 24px;">
                        <!-- Order Status and Date -->
                        <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-secondary-subtle" style="border-radius: var(--radius-md);">
                            <div>
                                <span class="d-block text-muted" style="font-size: 0.8rem;"><?php echo t('order_date'); ?></span>
                                <strong class="text-primary-emphasis"><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></strong>
                            </div>
                            <div class="text-end">
                                <span class="d-block text-muted" style="font-size: 0.8rem;"><?php echo t('status'); ?></span>
                                <span class="badge bg-primary px-3 py-2" style="border-radius: var(--radius-pill); font-weight: 600; font-size: 0.8rem;">
                                    <?php echo t(strtolower($order['status'])); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Customer Details -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h6 class="text-primary-emphasis" style="font-weight: 700;"><?php echo t('shipping_address'); ?></h6>
                                <p class="mb-0 text-muted" style="font-size: 0.9rem; line-height: 1.5;">
                                    <strong><?php echo htmlspecialchars($order['name']); ?></strong><br>
                                    <?php echo nl2br(htmlspecialchars($order['address'])); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary-emphasis" style="font-weight: 700;"><?php echo t('payment_method'); ?></h6>
                                <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                                    <?php echo t(str_replace(' ', '_', strtolower($order['payment_method']))); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Order Items Table -->
                        <h6 class="text-primary-emphasis mb-3" style="font-weight: 700;"><?php echo t('order_items'); ?></h6>
                        <div class="table-responsive mb-3">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="table-light">
                                        <th><?php echo t('product'); ?></th>
                                        <th class="text-center"><?php echo t('price'); ?></th>
                                        <th class="text-center"><?php echo t('quantity'); ?></th>
                                        <th class="text-end"><?php echo t('total'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="<?php echo htmlspecialchars($item['product_image'] ?? 'img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: var(--radius-sm);">
                                                    <span style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                                </div>
                                            </td>
                                            <td class="text-center text-muted">$<?php echo number_format($item['price'], 2); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($item['quantity']); ?></td>
                                            <td class="text-end text-price" style="font-weight: 700;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end" style="font-weight: 700; font-size: 1.1rem; border: none;"><?php echo t('grand_total'); ?>:</td>
                                        <td class="text-end text-price" style="font-weight: 800; font-size: 1.25rem; border: none;">$<?php echo number_format($order_total, 2); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius: var(--radius-md);">
                            <?php echo t('close'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
