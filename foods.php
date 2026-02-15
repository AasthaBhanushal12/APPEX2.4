<?php
session_start();
include '../includes/db.php';
include '../includes/auth.php';

requireAdmin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM foods WHERE id = $id");
    $_SESSION['message'] = 'Food item deleted successfully!';
    header("Location: foods.php");
    exit();
}

// Handle toggle availability
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    mysqli_query($conn, "UPDATE foods SET is_available = NOT is_available WHERE id = $id");
    $_SESSION['message'] = 'Availability updated!';
    header("Location: foods.php");
    exit();
}

// Get all foods
$foods_query = "SELECT f.*, c.name as category_name FROM foods f 
                LEFT JOIN categories c ON f.category_id = c.id 
                ORDER BY f.created_at DESC";
$foods_result = mysqli_query($conn, $foods_query);

$page_title = 'Manage Foods - Admin';
include '../includes/header.php';
?>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="fas fa-utensils"></i> Manage Foods</h2>
    <div>
        <a href="add-food.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Food
        </a>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($food = mysqli_fetch_assoc($foods_result)): ?>
                        <tr>
                            <td><?php echo $food['id']; ?></td>
                            <td>
                                <?php 
                                if ($food['image']) {
                                    if (filter_var($food['image'], FILTER_VALIDATE_URL)) {
                                        $image_url = $food['image'];
                                    } else {
                                        $image_url = '../uploads/foods/' . $food['image'];
                                    }
                                } else {
                                    $image_url = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=60&h=60&fit=crop';
                                }
                                ?>
                                <img src="<?php echo $image_url; ?>" 
                                     alt="<?php echo sanitize($food['name']); ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=60&h=60&fit=crop'">
                            </td>
                            <td>
                                <strong><?php echo sanitize($food['name']); ?></strong><br>
                                <small class="text-muted"><?php echo sanitize(substr($food['description'], 0, 40)); ?>...</small>
                            </td>
                            <td><?php echo sanitize($food['category_name']); ?></td>
                            <td><strong>₹<?php echo number_format($food['price'], 2); ?></strong></td>
                            <td>
                                <?php if ($food['is_available']): ?>
                                    <span class="badge bg-success">Available</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Unavailable</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($food['is_featured']): ?>
                                    <i class="fas fa-star text-warning"></i>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="edit-food.php?id=<?php echo $food['id']; ?>" 
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="foods.php?toggle=<?php echo $food['id']; ?>" 
                                       class="btn btn-outline-warning" title="Toggle Availability">
                                        <i class="fas fa-toggle-on"></i>
                                    </a>
                                    <a href="foods.php?delete=<?php echo $food['id']; ?>" 
                                       class="btn btn-outline-danger" title="Delete"
                                       onclick="return confirm('Are you sure you want to delete this item?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>