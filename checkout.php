<?php
session_start();
include 'includes/db.php';
include 'includes/auth.php';

requireLogin();

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit();
}

$user = getCurrentUser($conn);
$error = '';
$success = '';

// Calculate cart total
$cart_total = 0;
$cart_items = array();
$food_ids = implode(',', array_keys($_SESSION['cart']));
$query = "SELECT * FROM foods WHERE id IN ($food_ids)";
$result = mysqli_query($conn, $query);

while ($food = mysqli_fetch_assoc($result)) {
    $food['quantity'] = $_SESSION['cart'][$food['id']];
    $food['subtotal'] = $food['price'] * $food['quantity'];
    $cart_total += $food['subtotal'];
    $cart_items[] = $food;
}

$delivery_fee = 50;
$grand_total = $cart_total + $delivery_fee;

// Process order
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $delivery_address = sanitize($_POST['delivery_address']);
    $phone = sanitize($_POST['phone']);
    $payment_method = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes'] ?? '');
    
    if (empty($delivery_address) || empty($phone)) {
        $error = 'Please fill in all required fields';
    } else {
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert order
            $user_id = getCurrentUserId();
            $insert_order = "INSERT INTO orders (user_id, total, delivery_address, phone, payment_method, notes) 
                            VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert_order);
            mysqli_stmt_bind_param($stmt, "idssss", $user_id, $grand_total, $delivery_address, $phone, $payment_method, $notes);
            mysqli_stmt_execute($stmt);
            $order_id = mysqli_insert_id($conn);
            
            // Insert order items
            foreach ($cart_items as $item) {
                $insert_item = "INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $insert_item);
                mysqli_stmt_bind_param($stmt, "iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                mysqli_stmt_execute($stmt);
            }
            
            // Commit transaction
            mysqli_commit($conn);
            
            // Clear cart
            unset($_SESSION['cart']);
            
            // Redirect to success page
            header("Location: order-success.php?order_id=$order_id");
            exit();
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = 'Failed to place order. Please try again.';
        }
    }
}

$page_title = 'Checkout - FoodieExpress';
include 'includes/header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2 class="fw-bold mb-4"><i class="fas fa-credit-card"></i> Checkout</h2>

<form method="POST" action="">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Delivery Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="<?php echo sanitize($user['name']); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo sanitize($user['email']); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" name="phone" class="form-control" required 
                               value="<?php echo sanitize($user['phone'] ?? ''); ?>" 
                               placeholder="Enter your phone number">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Delivery Address *</label>
                        <textarea name="delivery_address" class="form-control" rows="3" required 
                                  placeholder="Enter your complete delivery address"><?php echo sanitize($user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Order Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" 
                                  placeholder="Any special instructions?"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-money-bill"></i> Payment Method</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                        <label class="form-check-label" for="cod">
                            <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="online" value="online">
                        <label class="form-check-label" for="online">
                            <i class="fas fa-credit-card"></i> Online Payment (Coming Soon)
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shopping-bag"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo sanitize($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span>₹<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>₹<?php echo number_format($cart_total, 2); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee:</span>
                        <strong>₹<?php echo number_format($delivery_fee, 2); ?></strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <h4 class="text-primary mb-0">₹<?php echo number_format($grand_total, 2); ?></h4>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success w-100 py-3 mb-3">
                <i class="fas fa-check-circle"></i> Place Order
            </button>
            
            <a href="view-cart.php" class="btn btn-outline-secondary w-100">
                <i class="fas fa-arrow-left"></i> Back to Cart
            </a>
        </div>
    </div>
</form>

<?php include 'includes/footer.php'; ?>