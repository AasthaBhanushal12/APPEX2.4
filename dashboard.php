<?php
session_start();
include '../includes/db.php';
include '../includes/auth.php';

requireAdmin();

// Get statistics
$users_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$orders_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$revenue = mysqli_fetch_row(mysqli_query($conn, "SELECT IFNULL(SUM(total), 0) FROM orders WHERE status != 'cancelled'"))[0];
$pending_orders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders WHERE status='pending'"))[0];

// Get recent orders
$recent_orders_query = "SELECT o.*, u.name as user_name, u.email FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC LIMIT 10";
$recent_orders = mysqli_query($conn, $recent_orders_query);

$page_title = 'Admin Dashboard - FoodieExpress';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
    <div>
        <a href="../index.php" class="btn btn-outline-primary">
            <i class="fas fa-home"></i> Back to Site
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Revenue</h6>
                        <h3 class="card-title mb-0">₹<?php echo number_format($revenue, 2); ?></h3>
                    </div>
                    <i class="fas fa-rupee-sign fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Orders</h6>
                        <h3 class="card-title mb-0"><?php echo $orders_count; ?></h3>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Customers</h6>
                        <h3 class="card-title mb-0"><?php echo $users_count; ?></h3>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Pending Orders</h6>
                        <h3 class="card-title mb-0"><?php echo $pending_orders; ?></h3>
                    </div>
                    <i class="fas fa-clock fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-auto">
                        <a href="add-food.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Food
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="foods.php" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> Manage Foods
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="orders.php" class="btn btn-outline-success">
                            <i class="fas fa-receipt"></i> View Orders
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="users.php" class="btn btn-outline-info">
                            <i class="fas fa-users"></i> Manage Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Orders</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <?php
                        $status_colors = [
                            'pending' => 'warning',
                            'confirmed' => 'info',
                            'preparing' => 'primary',
                            'delivered' => 'success',
                            'cancelled' => 'danger'
                        ];
                        $badge_color = $status_colors[$order['status']] ?? 'secondary';
                        ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                            <td>
                                <?php echo sanitize($order['user_name']); ?><br>
                                <small class="text-muted"><?php echo sanitize($order['email']); ?></small>
                            </td>
                            <td><strong class="text-primary">₹<?php echo number_format($order['total'], 2); ?></strong></td>
                            <td><span class="badge bg-<?php echo $badge_color; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="view-order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>