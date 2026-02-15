<?php
session_start();
include 'includes/db.php';

$page_title = 'Home - FoodieExpress';
include 'includes/header.php';

// Get featured foods
$featured_query = "SELECT f.*, c.name as category_name FROM foods f 
                   LEFT JOIN categories c ON f.category_id = c.id 
                   WHERE f.is_featured = 1 AND f.is_available = 1 
                   LIMIT 6";
$featured_result = mysqli_query($conn, $featured_query);

// Get all categories
$categories_query = "SELECT * FROM categories LIMIT 6";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!-- Hero Section -->
<div class="hero-section text-center text-white position-relative">
    <div class="container position-relative" style="z-index: 1;">
        <h1 class="display-2 fw-bold mb-4" style="text-shadow: 2px 4px 8px rgba(0,0,0,0.2);">
            Hungry? We've Got You! 🍕
        </h1>
        <p class="lead mb-5 fs-4" style="max-width: 600px; margin: 0 auto;">
            Fresh, delicious food delivered to your doorstep in minutes. Order now and taste happiness!
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="menu.php" class="btn btn-light btn-lg px-5 py-3 shadow-lg" style="border-radius: 50px; font-weight: 700;">
                <i class="fas fa-book-open me-2"></i> Explore Menu
            </a>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-outline-light btn-lg px-5 py-3" style="border-radius: 50px; border-width: 2px; font-weight: 700;">
                    <i class="fas fa-user-plus me-2"></i> Sign Up Free
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Features -->
        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                    <i class="fas fa-shipping-fast fa-3x mb-3"></i>
                    <h5 class="fw-bold">Fast Delivery</h5>
                    <p class="mb-0 opacity-75">Under 30 minutes</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                    <i class="fas fa-leaf fa-3x mb-3"></i>
                    <h5 class="fw-bold">Fresh Ingredients</h5>
                    <p class="mb-0 opacity-75">100% quality assured</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                    <i class="fas fa-star fa-3x mb-3"></i>
                    <h5 class="fw-bold">Best Prices</h5>
                    <p class="mb-0 opacity-75">Affordable & delicious</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Items -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="fas fa-fire" style="color: #f5576c;"></i> 
            <span class="text-gradient">Trending Now</span>
        </h2>
        <a href="menu.php" class="btn btn-outline-primary">
            View All <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
    
    <div class="row g-4">
        <?php while ($food = mysqli_fetch_assoc($featured_result)): ?>
            <div class="col-md-4">
                <div class="card food-card h-100">
                    <?php 
                    // Use image from database (URL or local file)
                    if ($food['image']) {
                        if (filter_var($food['image'], FILTER_VALIDATE_URL)) {
                            $image_url = $food['image'];
                        } else {
                            $image_url = 'uploads/foods/' . $food['image'];
                        }
                    } else {
                        $image_url = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop';
                    }
                    ?>
                    <img src="<?php echo $image_url; ?>" 
                         class="card-img-top" alt="<?php echo sanitize($food['name']); ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop'">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0 fw-bold"><?php echo sanitize($food['name']); ?></h5>
                            <span class="badge bg-warning">
                                <i class="fas fa-star"></i> Featured
                            </span>
                        </div>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-tag"></i> <?php echo sanitize($food['category_name']); ?>
                        </p>
                        <p class="card-text text-muted flex-grow-1"><?php echo sanitize(substr($food['description'], 0, 80)); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <h4 class="text-primary mb-0">₹<?php echo number_format($food['price'], 2); ?></h4>
                            <?php if (isLoggedIn()): ?>
                                <form action="add-to-cart.php" method="POST" class="d-inline">
                                    <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-cart-plus"></i> Add
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-outline-primary">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- Categories -->
<section class="mb-5">
    <h2 class="fw-bold mb-4 text-center">
        <span class="text-gradient">Browse by Category</span>
    </h2>
    <div class="row g-4">
        <?php 
        $gradients = [
            'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
            'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
            'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
            'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
            'linear-gradient(135deg, #30cfd0 0%, #330867 100%)'
        ];
        $i = 0;
        while ($category = mysqli_fetch_assoc($categories_result)): 
        ?>
            <div class="col-md-4 col-lg-2">
                <a href="menu.php?category=<?php echo $category['id']; ?>" class="text-decoration-none">
                    <div class="category-card text-center" style="background: <?php echo $gradients[$i % 6]; ?>; min-height: 150px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                        <i class="fas fa-utensils fa-3x mb-3"></i>
                        <h5 class="mb-0 fw-bold"><?php echo sanitize($category['name']); ?></h5>
                    </div>
                </a>
            </div>
        <?php 
        $i++;
        endwhile; 
        ?>
    </div>
</section>

<!-- Why Choose Us -->
<section class="mb-5">
    <h2 class="fw-bold mb-4 text-center">
        <span class="text-gradient">Why Choose FoodieExpress?</span>
    </h2>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center h-100 border-0" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-shipping-fast fa-4x" style="color: #667eea;"></i>
                    </div>
                    <h5 class="fw-bold">Lightning Fast</h5>
                    <p class="mb-0 text-muted">Delivered in under 30 minutes or it's free!</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100 border-0" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-leaf fa-4x" style="color: #20bf6b;"></i>
                    </div>
                    <h5 class="fw-bold">Fresh & Organic</h5>
                    <p class="mb-0 text-muted">Only the finest quality ingredients</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100 border-0" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-tags fa-4x" style="color: #f5576c;"></i>
                    </div>
                    <h5 class="fw-bold">Great Deals</h5>
                    <p class="mb-0 text-muted">Best prices with amazing offers</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100 border-0" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-headset fa-4x" style="color: #4facfe;"></i>
                    </div>
                    <h5 class="fw-bold">24/7 Support</h5>
                    <p class="mb-0 text-muted">We're here whenever you need us</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>