<?php
/**
 * Order Receipt Page
 * Saveurs du Cameroun
 */

$page_title = 'Order Receipt';
require_once '../includes/header.php';

// Check if order_id is provided
if (!isset($_GET['order_id'])) {
    setAlert('warning', 'No order specified.');
    redirect('index.php');
}

$order_id = (int) $_GET['order_id'];
$order = getOrderById($conn, $order_id);

// Check if order exists
if (!$order) {
    setAlert('danger', 'Order not found.');
    redirect('index.php');
}

// Get order items
$order_items = getOrderItems($conn, $order_id);

// Payment method display
$payment_methods = [
    'delivery' => 'Payment on Delivery',
    'online' => 'Online Payment (Mobile Money)'
];

// Status badge classes
$status_classes = [
    'pending' => 'bg-warning text-dark',
    'confirmed' => 'bg-info',
    'preparing' => 'bg-primary',
    'delivered' => 'bg-success',
    'cancelled' => 'bg-danger'
];
?>

<!-- Page Header -->
<section class="bg-dark text-white py-4">
    <div class="container text-center">
        <h1><i class="bi bi-receipt"></i> Order Receipt</h1>
        <p class="mb-0">Thank you for your order!</p>
    </div>
</section>

<!-- Receipt Content -->
<section class="py-5">
    <div class="container">
        <div class="receipt">
            <!-- Receipt Header -->
            <div class="receipt-header">
                <img src="../assets/images/logo.jpg" alt="Saveurs du Cameroun">
                <h4>Saveurs du Cameroun</h4>
                <p class="text-muted mb-1">Molyko, Buea | +237 680 900 138</p>
                <p class="text-muted mb-0">Restaurant185@gmail.com</p>
            </div>

            <!-- Order Info -->
            <div class="row mb-4">
                <div class="col-6">
                    <p class="mb-1"><strong>Order #:</strong> <?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                    <p class="mb-1"><strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                </div>
                <div class="col-6 text-end">
                    <p class="mb-1">
                        <strong>Status:</strong>
                        <span class="badge <?php echo $status_classes[$order['status']]; ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </p>
                    <p class="mb-1"><strong>Payment:</strong> <?php echo $payment_methods[$order['payment_method']]; ?></p>
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="bg-light p-3 rounded mb-4">
                <h6><i class="bi bi-truck text-warning"></i> Delivery Details</h6>
                <p class="mb-1"><strong>Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                <p class="mb-0"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                <?php if (!empty($order['notes'])): ?>
                    <p class="mb-0 mt-2"><strong>Notes:</strong> <?php echo htmlspecialchars($order['notes']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Order Items -->
            <div class="receipt-items">
                <h6 class="mb-3"><i class="bi bi-basket text-warning"></i> Order Items</h6>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-end"><?php echo formatPrice($item['price']); ?></td>
                            <td class="text-end"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="row">
                <div class="col-6"></div>
                <div class="col-6">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery:</span>
                        <span class="text-success">Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="h5 mb-0">Total:</span>
                        <span class="receipt-total"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-2">
                    <i class="bi bi-heart-fill text-danger"></i>
                    Thank you for choosing Saveurs du Cameroun!
                </p>
                <p class="text-muted small mb-0">
                    For any inquiries, please contact us at +237 680 900 138
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-outline-secondary me-2" id="printReceipt">
                <i class="bi bi-printer"></i> Print Receipt
            </button>
            <a href="menu.php" class="btn btn-warning">
                <i class="bi bi-arrow-repeat"></i> Order Again
            </a>
        </div>
    </div>
</section>

<!-- Print Styles -->
<style>
@media print {
    .navbar, footer, .btn, #backToTop {
        display: none !important;
    }
    .receipt {
        box-shadow: none !important;
        margin: 0 !important;
    }
    body {
        background: white !important;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
