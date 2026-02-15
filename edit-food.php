<?php
session_start();
include '../includes/db.php';
include '../includes/auth.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: foods.php");
    exit();
}

$id = intval($_GET['id']);
$error = '';

// Get food details
$food_query = "SELECT * FROM foods WHERE id = $id";
$food_result = mysqli_query($conn, $food_query);
$food = mysqli_fetch_assoc($food_result);

if (!$food) {
    header("Location: foods.php");
    exit();
}

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    if (empty($name) || empty($price) || $category_id == 0) {
        $error = 'Please fill in all required fields';
    } else {
        $image_name = $food['image'];
        
        // Check if new URL is provided
        if (!empty($_POST['image_url'])) {
            // Delete old local image if exists and is not a URL
            if ($food['image'] && !filter_var($food['image'], FILTER_VALIDATE_URL) && file_exists('../uploads/foods/' . $food['image'])) {
                unlink('../uploads/foods/' . $food['image']);
            }
            $image_name = sanitize($_POST['image_url']);
        }
        // Handle file upload if no URL
        elseif (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Delete old local image if exists and is not a URL
                if ($food['image'] && !filter_var($food['image'], FILTER_VALIDATE_URL) && file_exists('../uploads/foods/' . $food['image'])) {
                    unlink('../uploads/foods/' . $food['image']);
                }
                
                $image_name = uniqid() . '.' . $ext;
                $upload_path = '../uploads/foods/' . $image_name;
                move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
            }
        }
        
        $update_query = "UPDATE foods SET category_id = ?, name = ?, description = ?, price = ?, 
                        image = ?, is_available = ?, is_featured = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "issdsi ii", $category_id, $name, $description, $price, 
                               $image_name, $is_available, $is_featured, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = 'Food item updated successfully!';
            header("Location: foods.php");
            exit();
        } else {
            $error = 'Failed to update food item';
        }
    }
}

$page_title = 'Edit Food - Admin';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="fas fa-edit"></i> Edit Food</h2>
    <a href="foods.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Foods
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Food Name *</label>
                        <input type="text" name="name" class="form-control" required 
                               value="<?php echo sanitize($food['name']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="0">Select Category</option>
                            <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $category['id'] == $food['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo sanitize($category['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo sanitize($food['description']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price (₹) *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" required 
                               value="<?php echo $food['price']; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Food Image</label>
                        <?php if ($food['image']): ?>
                            <div class="mb-2">
                                <?php 
                                if (filter_var($food['image'], FILTER_VALIDATE_URL)) {
                                    $current_image = $food['image'];
                                } else {
                                    $current_image = '../uploads/foods/' . $food['image'];
                                }
                                ?>
                                <img src="<?php echo $current_image; ?>" 
                                     alt="Current Image" style="max-width: 200px; border-radius: 8px;"
                                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200&h=150&fit=crop'">
                                <p class="small text-muted mt-1">Current: <?php echo sanitize($food['image']); ?></p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control mb-2" accept="image/*">
                        <small class="text-muted d-block mb-2">Upload a new file (JPG, JPEG, PNG, GIF)</small>
                        
                        <label class="form-label mt-2">Or enter Image URL:</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg">
                        <small class="text-muted">Leave both empty to keep current image</small>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_available" id="is_available" 
                                   <?php echo $food['is_available'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_available">
                                Available for Order
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" 
                                   <?php echo $food['is_featured'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_featured">
                                Mark as Featured
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Food Item
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>