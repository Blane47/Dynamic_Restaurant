<?php
/**
 * Home Page
 * Saveurs du Cameroun
 */

$page_title = 'Home';
require_once '../includes/header.php';

// Get featured meals (limit to 6)
$sql = "SELECT * FROM meals WHERE is_available = TRUE ORDER BY RAND() LIMIT 6";
$featured_meals = mysqli_query($conn, $sql);
?>

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
    </div>

    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <img src="../assets/images/carousel/Carousel1.JPG" class="d-block w-100" alt="Welcome">
            <div class="carousel-caption">
                <h2>Welcome to Saveurs du Cameroun</h2>
                <p>Experience the authentic taste of Cameroonian cuisine</p>
                <a href="menu.php" class="btn btn-warning btn-lg">View Our Menu</a>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <img src="../assets/images/carousel/carousel2.JPG" class="d-block w-100" alt="Traditional Dishes">
            <div class="carousel-caption">
                <h2>Traditional Dishes</h2>
                <p>Ndole, Eru, Achu and more - made with love</p>
                <a href="menu.php#traditional" class="btn btn-warning btn-lg">Explore Traditional</a>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <img src="../assets/images/carousel/carousel3.JPG" class="d-block w-100" alt="Grilled Specialties">
            <div class="carousel-caption">
                <h2>Grilled to Perfection</h2>
                <p>Soya, Kati-Kati, and premium BBQ selections</p>
                <a href="menu.php#grilled" class="btn btn-warning btn-lg">View Grilled Menu</a>
            </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-item">
            <img src="../assets/images/carousel/carousel4.jpg" class="d-block w-100" alt="Fresh Ingredients">
            <div class="carousel-caption">
                <h2>Fresh Local Ingredients</h2>
                <p>We source the finest ingredients from local markets</p>
                <a href="about.php" class="btn btn-warning btn-lg">Learn More</a>
            </div>
        </div>

        <!-- Slide 5 -->
        <div class="carousel-item">
            <img src="../assets/images/carousel/carousel5.jpg" class="d-block w-100" alt="Order Now">
            <div class="carousel-caption">
                <h2>Order Online Today</h2>
                <p>Delivery available across Buea - Pay on delivery or online</p>
                <a href="register.php" class="btn btn-warning btn-lg">Get Started</a>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Welcome Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in">
                <h2 class="display-5 mb-4">Welcome to <span class="text-warning">Saveurs du Cameroun</span></h2>
                <p class="lead text-muted mb-4">
                    Located in the heart of Molyko, Buea, we bring you the most authentic Cameroonian dining experience.
                    Our chefs prepare each dish with traditional recipes passed down through generations.
                </p>
                <p class="text-muted mb-4">
                    From the famous Ndole to the beloved Poulet DG, every meal tells a story of our rich culinary heritage.
                    Whether you dine with us or order for delivery, you'll taste the passion in every bite.
                </p>
                <a href="about.php" class="btn btn-outline-warning btn-lg">Learn Our Story</a>
            </div>
            <div class="col-lg-6 fade-in">
                <img src="../assets/images/Restaurant Interior.jpg" alt="Restaurant Interior" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Featured Dishes -->
<section class="featured-section py-5">
    <div class="container">
        <div class="section-title">
            <h2>Featured Dishes</h2>
            <p class="text-muted">Discover our most popular Cameroonian delicacies</p>
        </div>

        <div class="row">
            <?php while ($meal = mysqli_fetch_assoc($featured_meals)): ?>
            <div class="col-lg-4 col-md-6 mb-4 fade-in">
                <div class="card meal-card">
                    <img src="../assets/images/meals/<?php echo htmlspecialchars($meal['image']); ?>"
                         class="card-img-top" alt="<?php echo htmlspecialchars($meal['name']); ?>">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2"><?php echo htmlspecialchars($meal['category']); ?></span>
                        <h5 class="card-title"><?php echo htmlspecialchars($meal['name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($meal['description'], 0, 80)) . '...'; ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price"><?php echo formatPrice($meal['price']); ?></span>
                            <form action="cart.php" method="POST" class="d-inline">
                                <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="btn btn-add-cart">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="text-center mt-4">
            <a href="menu.php" class="btn btn-warning btn-lg">View Full Menu</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us</h2>
        </div>

        <div class="row text-center">
            <div class="col-md-4 mb-4 fade-in">
                <div class="p-4">
                    <i class="bi bi-award text-warning" style="font-size: 3rem;"></i>
                    <h4 class="mt-3">Authentic Recipes</h4>
                    <p class="text-muted">Traditional Cameroonian dishes prepared with recipes passed down through generations.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="p-4">
                    <i class="bi bi-truck text-warning" style="font-size: 3rem;"></i>
                    <h4 class="mt-3">Fast Delivery</h4>
                    <p class="text-muted">Quick delivery across Buea. Your hot meal arrives at your doorstep fresh.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="p-4">
                    <i class="bi bi-heart text-warning" style="font-size: 3rem;"></i>
                    <h4 class="mt-3">Made with Love</h4>
                    <p class="text-muted">Every dish is prepared with care and passion by our experienced chefs.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Taste Cameroon?</h2>
        <p class="lead mb-4">Order now and experience the flavors of home</p>
        <a href="menu.php" class="btn btn-warning btn-lg me-3">Order Now</a>
        <a href="tel:+237680900138" class="btn btn-outline-light btn-lg">
            <i class="bi bi-telephone"></i> Call Us
        </a>
    </div>
</section>

<!-- Opening Hours -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in">
                <h2 class="mb-4">Visit Us Today</h2>
                <div class="mb-4">
                    <h5><i class="bi bi-geo-alt text-warning me-2"></i> Location</h5>
                    <p class="text-muted">Molyko, Buea<br>South West Region, Cameroon</p>
                </div>
                <div class="mb-4">
                    <h5><i class="bi bi-clock text-warning me-2"></i> Opening Hours</h5>
                    <p class="text-muted mb-1"><strong>Monday - Friday:</strong> 8:00 AM - 10:00 PM</p>
                    <p class="text-muted"><strong>Saturday - Sunday:</strong> 10:00 AM - 10:00 PM</p>
                </div>
                <div>
                    <h5><i class="bi bi-telephone text-warning me-2"></i> Contact</h5>
                    <p class="text-muted">
                        Phone: <a href="tel:+237680900138">+237 680 900 138</a><br>
                        Email: <a href="mailto:Restaurant185@gmail.com">Restaurant185@gmail.com</a>
                    </p>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <img src="../assets/images/restaurant team.jpg" alt="Our Team" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
