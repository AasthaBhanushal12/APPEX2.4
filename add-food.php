<?php
session_start();
include '../includes/db.php';
include '../includes/auth.php';

requireAdmin();

$error = '';
$success = '';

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
        $image_name = '';
        
        // Check if URL is provided
        if (!empty($_POST['image_url'])) {
            $image_name = sanitize($_POST['image_url']);
        }
        // Handle file upload if no URL
        elseif (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $image_name = uniqid() . '.' . $ext;
                $upload_path = '../uploads/foods/' . $image_name;
                
                // Create directory if not exists
                if (!file_exists('../uploads/foods/')) {
                    mkdir('../uploads/foods/', 0777, true);
                }
                
                move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
            }
        }
        
        $insert_query = "INSERT INTO foods (category_id, name, description, price, image, is_available, is_featured) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "issdsii", $category_id, $name, $description, $price, $image_name, $is_available, $is_featured);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = 'Food item added successfully!';
            header("Location: foods.php");
            exit();
        } else {
            $error = 'Failed to add food item';
        }
    }
}

$page_title = 'Add Food - Admin';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="fas fa-plus"></i> Add New Food</h2>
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
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="0">Select Category</option>
                            <?php 
                            mysqli_data_seek($categories_result, 0);
                            while ($category = mysqli_fetch_assoc($categories_result)): 
                            ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo sanitize($category['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price (₹) *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Food Image</label>
                        <input type="file" name="image" class="form-control mb-2" accept="image/*">
                        <small class="text-muted d-block mb-2">Upload a file (JPG, JPEG, PNG, GIF)</small>
                        
                        <label class="form-label mt-2">Or enter Image URL:</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg">
                        <small class="text-muted">Provide an image URL if you don't want to upload a file</small>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_available" id="is_available" checked>
                            <label class="form-check-label" for="is_available">
                                Available for Order
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                            <label class="form-check-label" for="is_featured">
                                Mark as Featured
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Add Food Item
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Tips</h6>
            </div>
            <div class="card-body">
                <ul class="small mb-0">
                    <li>Use high-quality images for better presentation</li>
                    <li>Write clear and appetizing descriptions</li>
                    <li>Set competitive prices</li>
                    <li>Mark popular items as "Featured"</li>
                    <li>Update availability regularly</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>