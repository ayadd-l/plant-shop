<?php
session_start();
require __DIR__ . '/includes/db_pdo.php';
require_once __DIR__ . '/includes/lang.php';

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    die("Error: No order ID provided.");
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Error: Order not found.");
}

// Fetch order items and join with product data
$stmt = $pdo->prepare("
    SELECT oi.*, p.name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/includes/header.php'; ?>

    <div class="container mt-5 mb-5">
        <h1 class="mb-4" style="font-weight: 800; color: var(--text-primary);">
            <i class="fas fa-check-circle me-2" style="color: var(--secondary);"></i> <?php echo t('order_confirmation'); ?>
        </h1>
        <p style="font-size: 1.1rem; color: var(--text-secondary);">
            <?php echo t('thank_you_order'); ?> <strong><?php echo htmlspecialchars($order['name']); ?></strong>!
        </p>

        <div class="card p-4 mb-4">
            <h2 style="font-weight: 700; color: var(--text-primary);"><?php echo t('order_details'); ?></h2>
            <p><strong><?php echo t('order_id'); ?>:</strong> <?php echo $order['order_id']; ?></p>
            <p><strong><?php echo t('order_date'); ?>:</strong> <?php echo $order['order_date']; ?></p>
            <p><strong><?php echo t('payment_method'); ?>:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
            <p><strong><?php echo t('status'); ?>:</strong> 
                <span class="badge bg-info" style="border-radius: var(--radius-pill); padding: 6px 14px;">
                    <?php echo $order['status']; ?>
                </span>
            </p>
        </div>

        <h2 class="mb-3" style="font-weight: 700; color: var(--text-primary);"><?php echo t('order_items'); ?></h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><?php echo t('product'); ?></th>
                        <th><?php echo t('price'); ?> ($)</th>
                        <th><?php echo t('quantity'); ?></th>
                        <th><?php echo t('total'); ?> ($)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $grand_total = 0; ?>
                    <?php foreach ($order_items as $item): ?>
                        <?php 
                        $line_total = $item['price'] * $item['quantity'];
                        $grand_total += $line_total;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($line_total, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end" style="color: var(--text-primary);"><?php echo t('grand_total'); ?></th>
                        <th class="text-price"><?php echo number_format($grand_total, 2); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
