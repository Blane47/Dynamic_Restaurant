<?php
/**
 * Checkout Page
 * Saveurs du Cameroun
 */

$page_title = 'Checkout';
require_once '../includes/header.php';

// Require login for checkout
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    setAlert('warning', 'Please login to continue with checkout.');
    redirect('login.php');
}

// Check if cart is empty
$cart_items = getCartItems($conn);
if (empty($cart_items)) {
    setAlert('warning', 'Your cart is empty. Add some items first!');
    redirect('menu.php');
}

$cart_total = getCartTotal($conn);
$user = getCurrentUser($conn);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = sanitize($_POST['payment_method']);
    $delivery_address = sanitize($_POST['delivery_address']);
    $phone = sanitize($_POST['phone']);
    $notes = sanitize($_POST['notes']);

    $errors = [];

    // Validation
    if (empty($payment_method) || !in_array($payment_method, ['online', 'delivery'])) {
        $errors[] = "Please select a payment method";
    }

    if (empty($delivery_address)) {
        $errors[] = "Delivery address is required";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }

    // Create order if no errors
    if (empty($errors)) {
        $order_id = createOrder($conn, $user['id'], $payment_method, $delivery_address, $phone, $notes);

        if ($order_id) {
            setAlert('success', 'Order placed successfully!');
            redirect('receipt.php?order_id=' . $order_id);
        } else {
            $errors[] = "Failed to create order. Please try again.";
        }
    }
}
?>

<!-- Page Header -->
<section class="bg-dark text-white py-4">
    <div class="container text-center">
        <h1><i class="bi bi-credit-card"></i> Checkout</h1>
        <p class="mb-0">Complete your order</p>
    </div>
</section>

<!-- Checkout Content -->
<section class="py-5">
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Checkout Form -->
            <div class="col-lg-8 mb-4">
                <form method="POST" action="" class="needs-validation" novalidate>
                    <!-- Delivery Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-truck text-warning"></i> Delivery Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="full_name"
                                       value="<?php echo htmlspecialchars($user['full_name']); ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone"
                                       placeholder="+237 6XX XXX XXX"
                                       value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="delivery_address" class="form-label">Delivery Address *</label>
                                <textarea class="form-control" id="delivery_address" name="delivery_address"
                                          rows="3" placeholder="Enter your full delivery address in Buea"
                                          required><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>

                            <div class="mb-0">
                                <label for="notes" class="form-label">Order Notes (Optional)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="2"
                                          placeholder="Any special instructions for your order?"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-wallet2 text-warning"></i> Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="payment-option" onclick="selectPayment('delivery')">
                                        <input type="radio" name="payment_method" id="payment_delivery"
                                               value="delivery" class="d-none" checked>
                                        <i class="bi bi-cash-coin d-block"></i>
                                        <h5>Pay on Delivery</h5>
                                        <p class="text-muted small mb-0">Pay cash when your order arrives</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="payment-option" onclick="selectPayment('online')">
                                        <input type="radio" name="payment_method" id="payment_online"
                                               value="online" class="d-none">
                                        <i class="bi bi-phone d-block"></i>
                                        <h5>Online Payment</h5>
                                        <p class="text-muted small mb-0">Mobile Money (MTN/Orange)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-warning btn-lg w-100">
                        <i class="bi bi-check-circle"></i> Place Order - <?php echo formatPrice($cart_total); ?>
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5 class="mb-4">Order Summary</h5>

                    <?php foreach ($cart_items as $item): ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <img src="../assets/images/meals/<?php echo htmlspecialchars($item['image']); ?>"
                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                 class="me-2">
                            <div>
                                <small class="d-block"><?php echo htmlspecialchars($item['name']); ?></small>
                                <small class="text-muted">x<?php echo $item['quantity']; ?></small>
                            </div>
                        </div>
                        <span><?php echo formatPrice($item['subtotal']); ?></span>
                    </div>
                    <?php endforeach; ?>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($cart_total); ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery</span>
                        <span class="text-success">Free</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="h5">Total</span>
                        <span class="total"><?php echo formatPrice($cart_total); ?></span>
                    </div>
                </div>

                <div class="card mt-3 border-0 bg-light">
                    <div class="card-body">
                        <p class="small text-muted mb-0">
                            <i class="bi bi-info-circle text-warning"></i>
                            By placing your order, you agree to our terms and conditions.
                            Delivery is available within Buea only.
                        </p>
                    </div>
                </div>

                <a href="cart.php" class="btn btn-outline-secondary w-100 mt-3">
                    <i class="bi bi-arrow-left"></i> Back to Cart
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function selectPayment(method) {
    // Remove selected class from all options
    document.querySelectorAll('.payment-option').forEach(function(el) {
        el.classList.remove('selected');
    });

    // Add selected class to clicked option
    event.currentTarget.classList.add('selected');

    // Check the radio button
    document.getElementById('payment_' + method).checked = true;
}

// Initialize first option as selected
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.payment-option').classList.add('selected');
});
</script>

<?php require_once '../includes/footer.php'; ?>
