<?php
/**
 * Shopping Cart Page
 * Saveurs du Cameroun
 */

$page_title = 'Cart';
require_once '../includes/header.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    switch ($action) {
        case 'add':
            $meal_id = (int) $_POST['meal_id'];
            $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
            addToCart($meal_id, $quantity);
            setAlert('success', 'Item added to cart!');
            break;

        case 'update':
            $meal_id = (int) $_POST['meal_id'];
            $quantity = (int) $_POST['quantity'];
            updateCartQuantity($meal_id, $quantity);
            setAlert('success', 'Cart updated!');
            break;

        case 'remove':
            $meal_id = (int) $_POST['meal_id'];
            removeFromCart($meal_id);
            setAlert('success', 'Item removed from cart!');
            break;

        case 'clear':
            clearCart();
            setAlert('success', 'Cart cleared!');
            break;
    }

    // Redirect to prevent form resubmission
    redirect('cart.php');
}

// Get cart items
$cart_items = getCartItems($conn);
$cart_total = getCartTotal($conn);
?>

<!-- Page Header -->
<section class="bg-dark text-white py-4">
    <div class="container text-center">
        <h1><i class="bi bi-cart3"></i> Shopping Cart</h1>
        <p class="mb-0">Review your order before checkout</p>
    </div>
</section>

<!-- Cart Content -->
<section class="py-5">
    <div class="container">
        <?php if (empty($cart_items)): ?>
            <!-- Empty Cart -->
            <div class="empty-state">
                <i class="bi bi-cart-x"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Looks like you haven't added any items yet.</p>
                <a href="menu.php" class="btn btn-warning btn-lg">
                    <i class="bi bi-book"></i> Browse Menu
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="table-responsive cart-table">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/images/meals/<?php echo htmlspecialchars($item['image']); ?>"
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>" class="me-3">
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                <small class="text-muted"><?php echo htmlspecialchars($item['category']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo formatPrice($item['price']); ?></td>
                                    <td>
                                        <form action="cart.php" method="POST" class="quantity-form">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="meal_id" value="<?php echo $item['id']; ?>">
                                            <div class="quantity-input">
                                                <button type="button" class="quantity-minus">-</button>
                                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>"
                                                       min="1" max="99" onchange="this.form.submit()">
                                                <button type="button" class="quantity-plus">+</button>
                                            </div>
                                        </form>
                                    </td>
                                    <td><strong><?php echo formatPrice($item['subtotal']); ?></strong></td>
                                    <td>
                                        <form action="cart.php" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="meal_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger btn-delete"
                                                    title="Remove item">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Cart Actions -->
                    <div class="d-flex justify-content-between mt-3">
                        <a href="menu.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                        <form action="cart.php" method="POST" class="d-inline">
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn btn-outline-danger btn-delete">
                                <i class="bi bi-trash"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4 class="mb-4">Order Summary</h4>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($cart_total); ?></span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery</span>
                            <span class="text-success">Free</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5">Total</span>
                            <span class="total"><?php echo formatPrice($cart_total); ?></span>
                        </div>

                        <?php if (isLoggedIn()): ?>
                            <a href="checkout.php" class="btn btn-warning btn-lg w-100">
                                <i class="bi bi-credit-card"></i> Proceed to Checkout
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-warning btn-lg w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Login to Checkout
                            </a>
                            <p class="text-center mt-3 mb-0">
                                <small class="text-muted">
                                    Don't have an account? <a href="register.php">Register here</a>
                                </small>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Info Box -->
                    <div class="card mt-3 border-0 bg-light">
                        <div class="card-body">
                            <h6><i class="bi bi-shield-check text-success"></i> Secure Checkout</h6>
                            <p class="small text-muted mb-0">
                                Your order is safe with us. Pay on delivery or use our secure online payment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
