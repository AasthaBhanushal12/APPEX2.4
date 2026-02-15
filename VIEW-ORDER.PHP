<?php
session_start();
include '../includes/db.php';
include '../includes/auth.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);

// Get order details
$order_query = "SELECT o.*, u.name as user_name, u.email FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Get order items
$items_query = "SELECT oi.*, f.name, f.image FROM order_items oi 
                LEFT JOIN foods f ON oi.food_id = f.id 
                WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);

$status_colors = [
    'pending' => 'warning',
    'confirmed' => 'info',
    'preparing' => 'primary',
    'delivered' => 'success',
    'cancelled' => 'danger'
];
$badge_color = $status_colors[$order['status']] ?? 'secondary';

$page_title = 'Order Details - Admin';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="fas fa-file-invoice"></i> Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h2>
    <a href="orders.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Order Items -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shopping-bag"></i> Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php 
                                            if ($item['image']) {
                                                if (filter_var($item['image'], FILTER_VALIDATE_URL)) {
                                                    $image_url = $item['image'];
                                                } else {
                                                    $image_url = '../uploads/foods/' . $item['image'];
                                                }
                                            } else {
                                                $image_url = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=60&h=60&fit=crop';
                                            }
                                            ?>
                                            <img src="<?php echo $image_url; ?>" 
                                                 alt="<?php echo sanitize($item['name']); ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" 
                                                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=60&h=60&fit=crop'"
                                                 class="me-3">
                                            <strong><?php echo sanitize($item['name']); ?></strong>
                                        </div>
                                    </td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><strong>₹<?php echo number_format($item['quantity'] * $item['price'], 2); ?></strong></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><h5 class="text-primary mb-0">₹<?php echo number_format($order['total'], 2); ?></h5></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Delivery Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Delivery Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Delivery Address:</strong>
                        <p class="mb-0"><?php echo nl2br(sanitize($order['delivery_address'])); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Contact Phone:</strong>
                        <p class="mb-0"><?php echo sanitize($order['phone']); ?></p>
                    </div>
                    <?php if ($order['notes']): ?>
                        <div class="col-12">
                            <strong>Order Notes:</strong>
                            <p class="mb-0"><?php echo sanitize($order['notes']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Order Summary -->
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Order Summary</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Status:</strong><br>
                    <span class="badge bg-<?php echo $badge_color; ?> mt-1"><?php echo ucfirst($order['status']); ?></span>
                </div>
                <hr>
                <div class="mb-2">
                    <strong>Order Date:</strong><br>
                    <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?>
                </div>
                <hr>
                <div class="mb-2">
                    <strong>Payment Method:</strong><br>
                    <?php echo strtoupper($order['payment_method']); ?>
                </div>
                <hr>
                <div>
                    <strong>Order Total:</strong><br>
                    <h4 class="text-primary mb-0">₹<?php echo number_format($order['total'], 2); ?></h4>
                </div>
            </div>
        </div>
        
        <!-- Customer Information -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-user"></i> Customer Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Name:</strong><br>
                    <?php echo sanitize($order['user_name']); ?>
                </div>
                <hr>
                <div>
                    <strong>Email:</strong><br>
                    <a href="mailto:<?php echo sanitize($order['email']); ?>"><?php echo sanitize($order['email']); ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>