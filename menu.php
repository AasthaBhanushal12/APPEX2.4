<?php
session_start();
include 'includes/db.php';

$page_title = 'Menu - FoodieExpress';
include 'includes/header.php';

// Get selected category
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Get all categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);

// Build food query
if ($category_filter > 0) {
    $foods_query = "SELECT f.*, c.name as category_name FROM foods f 
                    LEFT JOIN categories c ON f.category_id = c.id 
                    WHERE f.is_available = 1 AND f.category_id = $category_filter 
                    ORDER BY f.name";
} else {
    $foods_query = "SELECT f.*, c.name as category_name FROM foods f 
                    LEFT JOIN categories c ON f.category_id = c.id 
                    WHERE f.is_available = 1 
                    ORDER BY f.category_id, f.name";
}
$foods_result = mysqli_query($conn, $foods_query);
?>

<div class="mb-4">
    <h2 class="fw-bold mb-3">
        <i class="fas fa-book-open me-2" style="color: #667eea;"></i>
        <span class="text-gradient">Our Menu</span>
    </h2>
    <p class="text-muted mb-4">Discover our delicious selection of handcrafted dishes</p>
    
    <!-- Category Filter -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="menu.php" class="btn btn-<?php echo $category_filter == 0 ? 'primary' : 'outline-primary'; ?>">
            <i class="fas fa-th"></i> All Items
        </a>
        <?php 
        mysqli_data_seek($categories_result, 0);
        while ($category = mysqli_fetch_assoc($categories_result)): 
        ?>
            <a href="menu.php?category=<?php echo $category['id']; ?>" 
               class="btn btn-<?php echo $category_filter == $category['id'] ? 'primary' : 'outline-primary'; ?>">
                <?php echo sanitize($category['name']); ?>
            </a>
        <?php endwhile; ?>
    </div>
</div>

<!-- Food Items Grid -->
<?php if (mysqli_num_rows($foods_result) > 0): ?>
    <div class="row g-4">
        <?php while ($food = mysqli_fetch_assoc($foods_result)): ?>
            <div class="col-md-4 col-lg-3">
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
                         onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop'"
                         style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0 fw-bold"><?php echo sanitize($food['name']); ?></h5>
                            <?php if ($food['is_featured']): ?>
                                <span class="badge bg-warning">
                                    <i class="fas fa-star"></i>
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-tag"></i> <?php echo sanitize($food['category_name']); ?>
                        </p>
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo sanitize($food['description']); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                            <h4 class="text-primary mb-0 fw-bold">₹<?php echo number_format($food['price'], 2); ?></h4>
                            <?php if (isLoggedIn()): ?>
                                <form action="add-to-cart.php" method="POST" class="d-inline">
                                    <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus"></i> Add
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-outline-primary btn-sm">
                                    Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle"></i> No items found in this category.
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>