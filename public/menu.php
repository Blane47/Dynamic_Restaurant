<?php
/**
 * Menu Page
 * Saveurs du Cameroun
 */

$page_title = 'Our Menu';
require_once '../includes/header.php';

// Get all categories
$categories = getCategories($conn);

// Get all meals
$all_meals = getAllMeals($conn);

// Group meals by category
$meals_by_category = [];
foreach ($all_meals as $meal) {
    $meals_by_category[$meal['category']][] = $meal;
}
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container text-center">
        <h1 class="display-4">Our Menu</h1>
        <p class="lead">Authentic Cameroonian Cuisine</p>
    </div>
</section>

<!-- Menu Section -->
<section class="py-5">
    <div class="container">
        <!-- Category Tabs -->
        <div class="menu-tabs">
            <ul class="nav nav-tabs" id="menuTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all"
                            type="button" role="tab">
                        <i class="bi bi-grid"></i> All Dishes
                    </button>
                </li>
                <?php foreach ($categories as $index => $category): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="<?php echo strtolower(str_replace(' ', '-', $category)); ?>-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#<?php echo strtolower(str_replace(' ', '-', $category)); ?>"
                            type="button" role="tab">
                        <?php
                        // Add icons based on category
                        $icon = 'bi-egg-fried';
                        if ($category == 'Traditional') $icon = 'bi-cup-hot';
                        if ($category == 'Grilled') $icon = 'bi-fire';
                        if ($category == 'Rice & Sides') $icon = 'bi-basket';
                        ?>
                        <i class="bi <?php echo $icon; ?>"></i> <?php echo htmlspecialchars($category); ?>
                    </button>
                </li>
                <?php endforeach; ?>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="menuTabContent">
                <!-- All Dishes -->
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    <div class="row mt-4">
                        <?php foreach ($all_meals as $meal): ?>
                        <div class="col-lg-4 col-md-6 mb-4 fade-in">
                            <div class="card meal-card h-100">
                                <img src="../assets/images/meals/<?php echo htmlspecialchars($meal['image']); ?>"
                                     class="card-img-top" alt="<?php echo htmlspecialchars($meal['name']); ?>">
                                <div class="card-body d-flex flex-column">
                                    <span class="badge bg-warning text-dark mb-2 align-self-start">
                                        <?php echo htmlspecialchars($meal['category']); ?>
                                    </span>
                                    <h5 class="card-title"><?php echo htmlspecialchars($meal['name']); ?></h5>
                                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars($meal['description']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <span class="price"><?php echo formatPrice($meal['price']); ?></span>
                                        <form action="cart.php" method="POST" class="d-inline">
                                            <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                            <input type="hidden" name="action" value="add">
                                            <button type="submit" class="btn btn-add-cart">
                                                <i class="bi bi-cart-plus"></i> Add to Cart
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Category Tabs -->
                <?php foreach ($categories as $category): ?>
                <div class="tab-pane fade" id="<?php echo strtolower(str_replace(' ', '-', $category)); ?>" role="tabpanel">
                    <div class="row mt-4">
                        <?php if (isset($meals_by_category[$category])): ?>
                            <?php foreach ($meals_by_category[$category] as $meal): ?>
                            <div class="col-lg-4 col-md-6 mb-4 fade-in">
                                <div class="card meal-card h-100">
                                    <img src="../assets/images/meals/<?php echo htmlspecialchars($meal['image']); ?>"
                                         class="card-img-top" alt="<?php echo htmlspecialchars($meal['name']); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?php echo htmlspecialchars($meal['name']); ?></h5>
                                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($meal['description']); ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-auto">
                                            <span class="price"><?php echo formatPrice($meal['price']); ?></span>
                                            <form action="cart.php" method="POST" class="d-inline">
                                                <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                                <input type="hidden" name="action" value="add">
                                                <button type="submit" class="btn btn-add-cart">
                                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Special Note -->
<section class="bg-light py-4">
    <div class="container text-center">
        <p class="mb-0">
            <i class="bi bi-info-circle text-warning me-2"></i>
            <strong>Note:</strong> Prices are in XAF (Central African CFA Franc).
            All dishes are prepared fresh to order. Delivery available within Buea.
        </p>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
