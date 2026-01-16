<?php
/**
 * Reusable PHP Functions
 * Saveurs du Cameroun
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitize user input
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user data
 */
function getCurrentUser($conn) {
    if (!isLoggedIn()) {
        return null;
    }
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Redirect to a page
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Display alert message
 */
function setAlert($type, $message) {
    $_SESSION['alert'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear alert message
 */
function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

/**
 * Format price in XAF
 */
function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' XAF';
}

/**
 * Get all meals from database
 */
function getAllMeals($conn) {
    $sql = "SELECT * FROM meals WHERE is_available = TRUE ORDER BY category, name";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

/**
 * Get meals by category
 */
function getMealsByCategory($conn, $category) {
    $sql = "SELECT * FROM meals WHERE category = ? AND is_available = TRUE ORDER BY name";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $category);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

/**
 * Get single meal by ID
 */
function getMealById($conn, $id) {
    $sql = "SELECT * FROM meals WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Get all categories
 */
function getCategories($conn) {
    $sql = "SELECT DISTINCT category FROM meals WHERE is_available = TRUE ORDER BY category";
    $result = mysqli_query($conn, $sql);
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['category'];
    }
    return $categories;
}

/**
 * Add item to cart
 */
function addToCart($meal_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$meal_id])) {
        $_SESSION['cart'][$meal_id] += $quantity;
    } else {
        $_SESSION['cart'][$meal_id] = $quantity;
    }
}

/**
 * Remove item from cart
 */
function removeFromCart($meal_id) {
    if (isset($_SESSION['cart'][$meal_id])) {
        unset($_SESSION['cart'][$meal_id]);
    }
}

/**
 * Update cart quantity
 */
function updateCartQuantity($meal_id, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($meal_id);
    } else {
        $_SESSION['cart'][$meal_id] = $quantity;
    }
}

/**
 * Get cart items with details
 */
function getCartItems($conn) {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }

    $items = [];
    foreach ($_SESSION['cart'] as $meal_id => $quantity) {
        $meal = getMealById($conn, $meal_id);
        if ($meal) {
            $meal['quantity'] = $quantity;
            $meal['subtotal'] = $meal['price'] * $quantity;
            $items[] = $meal;
        }
    }
    return $items;
}

/**
 * Get cart total
 */
function getCartTotal($conn) {
    $items = getCartItems($conn);
    $total = 0;
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

/**
 * Get cart count
 */
function getCartCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    return array_sum($_SESSION['cart']);
}

/**
 * Clear cart
 */
function clearCart() {
    $_SESSION['cart'] = [];
}

/**
 * Create new order
 */
function createOrder($conn, $user_id, $payment_method, $delivery_address, $phone, $notes = '') {
    $total = getCartTotal($conn);

    $sql = "INSERT INTO orders (user_id, total_amount, payment_method, delivery_address, phone, notes) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "idssss", $user_id, $total, $payment_method, $delivery_address, $phone, $notes);

    if (mysqli_stmt_execute($stmt)) {
        $order_id = mysqli_insert_id($conn);

        // Add order items
        $cart_items = getCartItems($conn);
        foreach ($cart_items as $item) {
            $sql = "INSERT INTO order_items (order_id, meal_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            mysqli_stmt_execute($stmt);
        }

        // Clear cart after successful order
        clearCart();

        return $order_id;
    }

    return false;
}

/**
 * Get order by ID
 */
function getOrderById($conn, $order_id) {
    $sql = "SELECT * FROM orders WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Get order items
 */
function getOrderItems($conn, $order_id) {
    $sql = "SELECT oi.*, m.name, m.image FROM order_items oi
            JOIN meals m ON oi.meal_id = m.id
            WHERE oi.order_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

/**
 * Get user orders
 */
function getUserOrders($conn, $user_id) {
    $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
