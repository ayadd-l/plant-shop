<?php
session_start();
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/db_pdo.php';
require_once __DIR__ . '/includes/lang.php';

// Helper function to handle secure image upload
function handleImageUpload($fileField, $existingImage = 'img/placeholder.png', &$errorMsg = '') {
    if (isset($_FILES[$fileField]) && $_FILES[$fileField]['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES[$fileField]['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES[$fileField]['tmp_name'];
            $fileName = $_FILES[$fileField]['name'];
            $fileSize = $_FILES[$fileField]['size'];
            
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            
            // Allowed extensions
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($fileExtension, $allowedExtensions)) {
                $errorMsg = t('invalid_file_type');
                return false;
            }
            
            // Check file size (limit to 5MB)
            if ($fileSize > 5242880) {
                $errorMsg = t('file_too_large');
                return false;
            }
            
            // Directory where uploaded images will be saved
            $uploadFileDir = __DIR__ . '/img/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            // Sanitize file name
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                return 'img/' . $newFileName;
            } else {
                $errorMsg = t('upload_failed');
                return false;
            }
        } else {
            $errorMsg = t('upload_failed');
            return false;
        }
    }
    return $existingImage;
}

// Ensure user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Determine active tab
$activeTab = $_GET['tab'] ?? 'statistics';

// Fetch total number of products
$productQuery = "SELECT COUNT(*) AS total_products FROM products";
$productResult = $conn->query($productQuery);
$totalProducts = $productResult->fetch_assoc()['total_products'];

// Fetch total number of users
$userQuery = "SELECT COUNT(*) AS total_users FROM users";
$userResult = $conn->query($userQuery);
$totalUsers = $userResult->fetch_assoc()['total_users'];

// Fetch total number of orders
$orderQuery = "SELECT COUNT(*) AS total_orders FROM orders";
$orderResult = $conn->query($orderQuery);
$totalOrders = $orderResult->fetch_assoc()['total_orders'];

// Total Revenue
$revenueQuery = "SELECT SUM(quantity * price) AS total_revenue FROM order_items";
$revenueResult = $conn->query($revenueQuery);
$totalRevenue = $revenueResult->fetch_assoc()['total_revenue'] ?? 0;

// Average Order Value
$aovQuery = "SELECT SUM(quantity * price) / COUNT(DISTINCT order_id) AS avg_order_value FROM order_items";
$aovResult = $conn->query($aovQuery);
$aov = $aovResult->fetch_assoc()['avg_order_value'] ?? 0;

// Fetch new users in the last 30 days
$newUsersQuery = "SELECT COUNT(*) AS new_users FROM users WHERE created_at >= NOW() - INTERVAL 30 DAY";
$newUsersResult = $conn->query($newUsersQuery);
$newUsers = $newUsersResult->fetch_assoc()['new_users'] ?? 0;

// Fetch pending orders
$pendingOrdersQuery = "SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'pending'";
$pendingOrdersResult = $conn->query($pendingOrdersQuery);
$pendingOrders = $pendingOrdersResult->fetch_assoc()['pending_orders'] ?? 0;

// Fetch products out of stock
$outOfStockQuery = "SELECT COUNT(*) AS out_of_stock FROM products WHERE stock_quantity = 0";
$outOfStockResult = $conn->query($outOfStockQuery);
$outOfStock = $outOfStockResult->fetch_assoc()['out_of_stock'] ?? 0;

// Handle POST actions
// 1. Handle changing order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_order_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    if ($stmt->execute([$new_status, $order_id])) {
        $success = t('order_status_updated');
    } else {
        $error = t('failed_update_order');
    }
}

// 2. Handle deleting a user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id = (int)$_POST['user_id'];
    if ($user_id === (int)$_SESSION['user_id']) {
        $error = t('cannot_delete_self');
    } else {
        // Check if the user is an admin
        $stmt = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $u_to_delete = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($u_to_delete && $u_to_delete['role'] === 'admin') {
            // Check count of admins
            $adminCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
            if ($adminCount <= 1) {
                $error = t('cannot_delete_last_admin');
            } else {
                $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
                if ($stmt->execute([$user_id])) {
                    $success = t('user_deleted');
                } else {
                    $error = t('failed_delete_user');
                }
            }
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
            if ($stmt->execute([$user_id])) {
                $success = t('user_deleted');
            } else {
                $error = t('failed_delete_user');
            }
        }
    }
}

// 3. Handle editing a user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $user_id = (int)$_POST['user_id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    
    // Check if user is changing their own role, or the last admin's role
    $stmt = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $u_to_edit = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $allowed = true;
    if ($u_to_edit && $u_to_edit['role'] === 'admin' && $role !== 'admin') {
        $adminCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
        if ($adminCount <= 1) {
            $error = t('cannot_delete_last_admin');
            $allowed = false;
        }
    }
    
    if ($allowed) {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?");
        if ($stmt->execute([$username, $email, $role, $user_id])) {
            if ($user_id === (int)$_SESSION['user_id']) {
                $_SESSION['role'] = $role;
            }
            $success = t('user_updated');
        } else {
            $error = t('failed_update_user');
        }
    }
}

// 4. Handle deleting a product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $product_id = (int)$_POST['product_id'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    if ($stmt->execute([$product_id])) {
        $success = t('product_deleted');
    } else {
        $error = t('failed_delete_product');
    }
}

// 5. Handle editing a product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $product_id = (int)$_POST['product_id'];
    $product_name = trim($_POST['product_name']);
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    
    // Fetch existing product image
    $stmt = $pdo->prepare("SELECT image FROM products WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    $existingImage = $existing ? $existing['image'] : 'img/placeholder.png';
    
    $upload_error = '';
    $image = handleImageUpload('image', $existingImage, $upload_error);
    
    if ($image === false) {
        $error = $upload_error;
    } else {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, image = ? WHERE product_id = ?");
        if ($stmt->execute([$product_name, $price, $description, $image, $product_id])) {
            $success = t('product_updated');
        } else {
            $error = t('failed_update_product');
        }
    }
}

// 6. Handle adding a new product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $product_name = trim($_POST['new_product_name']);
    $price = (float)$_POST['new_price'];
    $description = trim($_POST['new_description']);
    
    $upload_error = '';
    $image = handleImageUpload('new_image', 'img/placeholder.png', $upload_error);
    
    if ($image === false) {
        $error = $upload_error;
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$product_name, $price, $description, $image])) {
            $success = t('product_added');
        } else {
            $error = t('failed_add_product');
        }
    }
}

// Fetch data based on active tab
if ($activeTab === 'orders') {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($activeTab === 'users') {
    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($activeTab === 'products') {
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($activeTab === 'messages') {
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php // header.php is already included by the include at the top — but we need to include it ?>
<?php include __DIR__ . '/includes/header.php'; ?>

    <div class="dashboard-header">
        <h1><i class="fas fa-tachometer-alt me-2"></i> <?php echo t('admin_dashboard'); ?></h1>
        <p><?php echo t('manage_subtitle'); ?></p>
    </div>

    <div class="container mt-4 mb-5">
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo ($activeTab === 'statistics') ? 'active' : ''; ?>" href="?tab=statistics&lang=<?php echo getLang(); ?>">
                    <i class="fas fa-chart-bar me-1"></i> <?php echo t('statistics'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($activeTab === 'orders') ? 'active' : ''; ?>" href="?tab=orders&lang=<?php echo getLang(); ?>">
                    <i class="fas fa-box me-1"></i> <?php echo t('orders'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($activeTab === 'users') ? 'active' : ''; ?>" href="?tab=users&lang=<?php echo getLang(); ?>">
                    <i class="fas fa-users me-1"></i> <?php echo t('users'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($activeTab === 'products') ? 'active' : ''; ?>" href="?tab=products&lang=<?php echo getLang(); ?>">
                    <i class="fas fa-store me-1"></i> <?php echo t('products'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($activeTab === 'messages') ? 'active' : ''; ?>" href="?tab=messages&lang=<?php echo getLang(); ?>">
                    <i class="fas fa-envelope me-1"></i> <?php echo t('messages'); ?>
                </a>
            </li>
        </ul>

        <!-- Statistics Section -->
        <?php if ($activeTab === 'statistics'): ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-box fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0"><?php echo $totalProducts; ?></h4>
                            <p class="mb-0"><?php echo t('total_products'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-users fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0"><?php echo $totalUsers; ?></h4>
                            <p class="mb-0"><?php echo t('total_users'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-shopping-cart fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0"><?php echo $totalOrders; ?></h4>
                            <p class="mb-0"><?php echo t('total_orders'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-dollar-sign fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">$<?php echo number_format($totalRevenue, 2); ?></h4>
                            <p class="mb-0"><?php echo t('total_revenue'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-chart-line fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">$<?php echo number_format($aov, 2); ?></h4>
                            <p class="mb-0"><?php echo t('avg_order_value'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-user-plus fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0"><?php echo $newUsers; ?></h4>
                            <p class="mb-0"><?php echo t('new_users_30'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-clock fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0"><?php echo $pendingOrders; ?></h4>
                            <p class="mb-0"><?php echo t('pending_orders'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <i class="fas fa-box-open fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0"><?php echo $outOfStock; ?></h4>
                            <p class="mb-0"><?php echo t('out_of_stock'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Orders Section -->
        <?php if ($activeTab === 'orders'): ?>
            <div class="card p-4 mb-5">
                <h2 class="mb-4" style="font-weight: 700; color: var(--text-primary);"><?php echo t('all_orders'); ?></h2>
                <?php if (empty($orders)): ?>
                    <div class="alert alert-warning"><?php echo t('no_orders_found'); ?></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo t('order_id'); ?></th>
                                    <th><?php echo t('user_id'); ?></th>
                                    <th><?php echo t('order_date'); ?></th>
                                    <th><?php echo t('payment_method'); ?></th>
                                    <th><?php echo t('status'); ?></th>
                                    <th><?php echo t('actions'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                        <td><?php echo htmlspecialchars($order['user_id']); ?></td>
                                        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                                        <td><?php echo htmlspecialchars($order['status']); ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="order_id" value="<?php echo (int)$order['order_id']; ?>">
                                                <select name="status" class="form-select form-select-sm d-inline-block w-auto">
                                                    <option value="Pending" <?php echo ($order['status'] === 'Pending') ? 'selected' : ''; ?>><?php echo t('pending'); ?></option>
                                                    <option value="Processing" <?php echo ($order['status'] === 'Processing') ? 'selected' : ''; ?>><?php echo t('processing'); ?></option>
                                                    <option value="Shipped" <?php echo ($order['status'] === 'Shipped') ? 'selected' : ''; ?>><?php echo t('shipped'); ?></option>
                                                    <option value="Completed" <?php echo ($order['status'] === 'Completed') ? 'selected' : ''; ?>><?php echo t('completed'); ?></option>
                                                    <option value="Cancelled" <?php echo ($order['status'] === 'Cancelled') ? 'selected' : ''; ?>><?php echo t('cancelled'); ?></option>
                                                </select>
                                                <button type="submit" name="change_order_status" class="btn btn-primary btn-sm"><?php echo t('update'); ?></button>
                                            </form>
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewOrderModal-<?php echo $order['order_id']; ?>">
                                                <i class="fas fa-eye"></i> <?php echo t('view'); ?>
                                            </button>
                                        </td>
                                    </tr>
                                 <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Users Section -->
        <?php if ($activeTab === 'users'): ?>
            <div class="card p-4 mb-5">
                <h2 class="mb-4" style="font-weight: 700; color: var(--text-primary);"><?php echo t('users_list'); ?></h2>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><?php echo t('user_id'); ?></th>
                                <th><?php echo t('username'); ?></th>
                                <th><?php echo t('email'); ?></th>
                                <th><?php echo t('role'); ?></th>
                                <th><?php echo t('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($u['user_id']); ?></td>
                                    <td><?php echo htmlspecialchars($u['username']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><?php echo htmlspecialchars($u['role']); ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editUserModal-<?php echo $u['user_id']; ?>">
                                            <i class="fas fa-edit"></i> <?php echo t('edit'); ?>
                                        </button>
                                        <?php if ((int)$u['user_id'] === (int)$_SESSION['user_id']): ?>
                                            <button type="button" class="btn btn-danger btn-sm" disabled title="You cannot delete yourself">
                                                <i class="fas fa-trash"></i> <?php echo t('delete'); ?>
                                            </button>
                                        <?php else: ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">
                                                <button type="submit" name="delete_user" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo t('confirm_delete_user'); ?>')">
                                                    <i class="fas fa-trash"></i> <?php echo t('delete'); ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Edit User Modals moved to bottom of page -->
            </div>
        <?php endif; ?>

        <!-- Products Section -->
        <?php if ($activeTab === 'products'): ?>
            <div class="card p-4">
                <h2 class="mb-4" style="font-weight: 700; color: var(--text-primary);"><?php echo t('products_list'); ?></h2>
                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus me-1"></i> <?php echo t('add_new_product'); ?>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><?php echo t('id'); ?></th>
                                <th><?php echo t('name'); ?></th>
                                <th><?php echo t('price'); ?></th>
                                <th><?php echo t('image'); ?></th>
                                <th><?php echo t('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($p['product_id']); ?></td>
                                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                                    <td class="text-price"><?php echo number_format($p['price'], 2); ?> $</td>
                                    <td><img src="<?php echo htmlspecialchars($p['image']); ?>" alt="Product Image" style="width: 60px; border-radius: 6px;"></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editProductModal-<?php echo $p['product_id']; ?>">
                                            <i class="fas fa-edit"></i> <?php echo t('edit'); ?>
                                        </button>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                                            <button type="submit" name="delete_product" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo t('confirm_delete_product'); ?>')">
                                                <i class="fas fa-trash"></i> <?php echo t('delete'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Edit Product Modals moved to bottom of page -->
            </div>

            <!-- Add Product Modal moved to bottom of page -->
        <?php endif; ?>

        <!-- Messages Section -->
        <?php if ($activeTab === 'messages'): ?>
            <div class="card p-4">
                <h2 class="mb-4" style="font-weight: 700; color: var(--text-primary);"><?php echo t('contact_messages'); ?></h2>
                <?php if (empty($messages)): ?>
                    <div class="alert alert-info"><?php echo t('no_messages'); ?></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo t('id'); ?></th>
                                    <th><?php echo t('name'); ?></th>
                                    <th><?php echo t('email'); ?></th>
                                    <th><?php echo t('message'); ?></th>
                                    <th><?php echo t('received_on'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $m): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($m['id']); ?></td>
                                        <td><?php echo htmlspecialchars($m['name']); ?></td>
                                        <td><?php echo htmlspecialchars($m['email']); ?></td>
                                        <td style="max-width: 300px; word-wrap: break-word; white-space: normal; overflow-wrap: anywhere;">
                                            <?php echo nl2br(htmlspecialchars($m['message'], ENT_QUOTES, 'UTF-8')); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($m['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <!-- Order View Modals -->
    <?php if (isset($orders) && is_array($orders)): ?>
        <?php foreach ($orders as $order): ?>
            <div class="modal fade" id="viewOrderModal-<?php echo $order['order_id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content bg-card border-0 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title" style="font-weight: 700; color: var(--text-primary);"><?php echo t('order_details'); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo t('close'); ?>"></button>
                        </div>
                        <div class="modal-body">
                            <h6 style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('order_id'); ?>:</strong> #<?php echo htmlspecialchars($order['order_id']); ?></h6>
                            <h6 style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('user_id'); ?>:</strong> <?php echo htmlspecialchars($order['user_id']); ?></h6>
                            <h6 style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('order_date'); ?>:</strong> <?php echo htmlspecialchars($order['order_date']); ?></h6>
                            <h6 style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('payment_method'); ?>:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></h6>
                            <h6 style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('status'); ?>:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($order['status']); ?></span></h6>
                            <h6 class="mt-3" style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('shipping_address'); ?>:</strong></h6>
                            <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($order['address'])); ?></p>

                            <h6 class="mt-4" style="color: var(--text-primary);"><strong class="text-primary-emphasis"><?php echo t('order_items'); ?>:</strong></h6>
                            <?php
                            $stmt = $pdo->prepare("
                                SELECT oi.*, p.name 
                                FROM order_items oi
                                JOIN products p ON oi.product_id = p.product_id
                                WHERE oi.order_id = ?
                            ");
                            $stmt->execute([$order['order_id']]);
                            $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            if (!empty($order_items)): ?>
                                <ul class="mb-0 text-muted">
                                    <?php foreach ($order_items as $item): ?>
                                        <li>
                                            <span style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></span> 
                                            - <?php echo t('quantity'); ?>: <?php echo (int)$item['quantity']; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted"><?php echo t('no_orders_found'); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: var(--radius-md);"><?php echo t('close'); ?></button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Edit User Modals -->
    <?php if (isset($users) && is_array($users)): ?>
        <?php foreach ($users as $u): ?>
            <div class="modal fade" id="editUserModal-<?php echo $u['user_id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content bg-card border-0 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title" style="font-weight: 700; color: var(--text-primary);"><?php echo t('edit_user'); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo t('close'); ?>"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('username'); ?></label>
                                    <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($u['username']); ?>" required style="border-radius: var(--radius-md);">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('email'); ?></label>
                                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($u['email']); ?>" required style="border-radius: var(--radius-md);">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('role'); ?></label>
                                    <select class="form-select" name="role" required style="border-radius: var(--radius-md);">
                                        <option value="user" <?php echo $u['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                                        <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </div>
                                <div class="modal-footer border-0 px-0 pb-0 pt-3">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: var(--radius-md);"><?php echo t('close'); ?></button>
                                    <button type="submit" name="edit_user" class="btn btn-primary" style="border-radius: var(--radius-md);"><?php echo t('save_changes'); ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Edit Product Modals -->
    <?php if (isset($products) && is_array($products)): ?>
        <?php foreach ($products as $p): ?>
            <div class="modal fade" id="editProductModal-<?php echo $p['product_id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content bg-card border-0 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title" style="font-weight: 700; color: var(--text-primary);"><?php echo t('edit_product'); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo t('close'); ?>"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('product_name'); ?></label>
                                    <input type="text" class="form-control" name="product_name" value="<?php echo htmlspecialchars($p['name']); ?>" required style="border-radius: var(--radius-md);">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('price'); ?> ($)</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $p['price']; ?>" required style="border-radius: var(--radius-md);">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('description'); ?></label>
                                    <textarea class="form-control" name="description" rows="5" required style="border-radius: var(--radius-md);"><?php echo htmlspecialchars($p['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block text-primary-emphasis" style="font-weight: 600;"><?php echo t('current_image'); ?></label>
                                    <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="Current Product Image" class="img-thumbnail mb-2" style="max-height: 120px; border-radius: var(--radius-md);">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('image_file'); ?></label>
                                    <input type="file" class="form-control" name="image" accept="image/*" style="border-radius: var(--radius-md);">
                                    <small class="text-muted d-block mt-1"><?php echo t('image_info_edit'); ?></small>
                                </div>
                                <div class="modal-footer border-0 px-0 pb-0 pt-3">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: var(--radius-md);"><?php echo t('close'); ?></button>
                                    <button type="submit" name="edit_product" class="btn btn-primary" style="border-radius: var(--radius-md);"><?php echo t('save_changes'); ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Add Product Modal -->
    <?php if ($activeTab === 'products'): ?>
        <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content bg-card border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title" style="font-weight: 700; color: var(--text-primary);"><?php echo t('add_new_product'); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo t('close'); ?>"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('product_name'); ?></label>
                                <input type="text" class="form-control" name="new_product_name" required style="border-radius: var(--radius-md);">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('price'); ?> ($)</label>
                                <input type="number" step="0.01" class="form-control" name="new_price" required style="border-radius: var(--radius-md);">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('description'); ?></label>
                                <textarea class="form-control" name="new_description" rows="5" required style="border-radius: var(--radius-md);"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-primary-emphasis" style="font-weight: 600;"><?php echo t('image_file'); ?></label>
                                <input type="file" class="form-control" name="new_image" accept="image/*" style="border-radius: var(--radius-md);">
                                <small class="text-muted d-block mt-1"><?php echo t('image_info_add'); ?></small>
                            </div>
                            <div class="modal-footer border-0 px-0 pb-0 pt-3">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: var(--radius-md);"><?php echo t('close'); ?></button>
                                <button type="submit" name="add_product" class="btn btn-success" style="border-radius: var(--radius-md);"><?php echo t('add_new_product'); ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
