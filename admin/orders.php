<?php
$pageTitle = "Orders Management";
include 'header.php';

$db = getDB();
$message = '';
$messageType = '';

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $orderId = $_POST['order_id'] ?? 0;
    $status = $_POST['status'] ?? '';

    try {
        $db->execute("UPDATE orders SET status = ? WHERE id = ?", [$status, $orderId]);
        $message = "Order status updated successfully!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Error updating order: " . $e->getMessage();
        $messageType = "error";
    }
}

// Get filter
$statusFilter = $_GET['status'] ?? 'all';

// Build query based on filter
$query = "SELECT o.*, u.name as user_name, u.email as user_email
          FROM orders o
          LEFT JOIN users u ON o.user_id = u.id";

if ($statusFilter !== 'all') {
    $query .= " WHERE o.status = ?";
    $orders = $db->fetchAll($query . " ORDER BY o.created_at DESC", [$statusFilter]);
} else {
    $orders = $db->fetchAll($query . " ORDER BY o.created_at DESC");
}

// Get order counts by status
$statusCounts = [
    'all' => $db->fetchOne("SELECT COUNT(*) as count FROM orders")['count'] ?? 0,
    'pending' => $db->fetchOne("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")['count'] ?? 0,
    'processing' => $db->fetchOne("SELECT COUNT(*) as count FROM orders WHERE status = 'processing'")['count'] ?? 0,
    'completed' => $db->fetchOne("SELECT COUNT(*) as count FROM orders WHERE status = 'completed'")['count'] ?? 0,
    'cancelled' => $db->fetchOne("SELECT COUNT(*) as count FROM orders WHERE status = 'cancelled'")['count'] ?? 0,
];

// Get selected order details if viewing
$selectedOrder = null;
$orderItems = [];
if (isset($_GET['view'])) {
    $selectedOrder = $db->fetchOne("SELECT o.*, u.name as user_name, u.email as user_email
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.id = ?", [$_GET['view']]);

    if ($selectedOrder) {
        $orderItems = $db->fetchAll("SELECT oi.*, p.name, p.brand, p.image
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?", [$_GET['view']]);
    }
}
?>

<div class="p-8">
    <div class="mb-8">
        <h1 class="font-display text-3xl text-foreground mb-2">Orders Management</h1>
        <p class="font-body text-muted-foreground">View and manage customer orders</p>
    </div>

    <?php if ($message): ?>
        <div class="mb-6 p-4 border <?php echo $messageType === 'success' ? 'bg-green-500/10 border-green-500/20 text-green-500' : 'bg-red-500/10 border-red-500/20 text-red-500'; ?>">
            <?php echo escape($message); ?>
        </div>
    <?php endif; ?>

    <!-- Status Filter Tabs -->
    <div class="mb-6 flex gap-2 overflow-x-auto pb-2">
        <a href="?status=all" class="px-4 py-2 font-body text-sm border border-gold/20 <?php echo $statusFilter === 'all' ? 'bg-primary text-background' : 'bg-card text-foreground hover:bg-gold/10'; ?> whitespace-nowrap">
            All Orders (<?php echo $statusCounts['all']; ?>)
        </a>
        <a href="?status=pending" class="px-4 py-2 font-body text-sm border border-gold/20 <?php echo $statusFilter === 'pending' ? 'bg-primary text-background' : 'bg-card text-foreground hover:bg-gold/10'; ?> whitespace-nowrap">
            Pending (<?php echo $statusCounts['pending']; ?>)
        </a>
        <a href="?status=processing" class="px-4 py-2 font-body text-sm border border-gold/20 <?php echo $statusFilter === 'processing' ? 'bg-primary text-background' : 'bg-card text-foreground hover:bg-gold/10'; ?> whitespace-nowrap">
            Processing (<?php echo $statusCounts['processing']; ?>)
        </a>
        <a href="?status=completed" class="px-4 py-2 font-body text-sm border border-gold/20 <?php echo $statusFilter === 'completed' ? 'bg-primary text-background' : 'bg-card text-foreground hover:bg-gold/10'; ?> whitespace-nowrap">
            Completed (<?php echo $statusCounts['completed']; ?>)
        </a>
        <a href="?status=cancelled" class="px-4 py-2 font-body text-sm border border-gold/20 <?php echo $statusFilter === 'cancelled' ? 'bg-primary text-background' : 'bg-card text-foreground hover:bg-gold/10'; ?> whitespace-nowrap">
            Cancelled (<?php echo $statusCounts['cancelled']; ?>)
        </a>
    </div>

    <!-- Orders Table -->
    <div class="bg-card border border-gold/20 overflow-hidden">
        <table class="w-full">
            <thead class="bg-card border-b border-gold/20">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Order #</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Customer</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Date</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Total</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold/10">
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-muted-foreground">
                            No orders found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr class="hover:bg-gold/5">
                            <td class="px-6 py-4 font-body text-foreground font-medium">#<?php echo escape($order['order_number']); ?></td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-body text-foreground">
                                        <?php echo $order['user_name'] ? escape($order['user_name']) : escape($order['first_name'] . ' ' . $order['last_name']); ?>
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        <?php echo escape($order['user_email'] ?? $order['email']); ?>
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-body text-muted-foreground">
                                <?php echo date('M j, Y', strtotime($order['created_at'])); ?><br>
                                <span class="text-xs"><?php echo date('g:i A', strtotime($order['created_at'])); ?></span>
                            </td>
                            <td class="px-6 py-4 font-body text-foreground"><?php echo formatPrice($order['total']); ?></td>
                            <td class="px-6 py-4">
                                <form method="POST" class="inline">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" onchange="this.form.submit()"
                                            class="px-3 py-1 text-sm uppercase tracking-wider bg-background border border-gold/20
                                            <?php
                                            echo $order['status'] === 'pending' ? 'text-orange-500' :
                                                ($order['status'] === 'completed' ? 'text-green-500' :
                                                ($order['status'] === 'processing' ? 'text-blue-500' : 'text-red-500'));
                                            ?>">
                                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <a href="?view=<?php echo $order['id']; ?>&status=<?php echo $statusFilter; ?>"
                                   class="px-3 py-1 bg-primary/10 text-primary hover:bg-primary/20 text-sm">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Order Details Modal -->
<?php if ($selectedOrder): ?>
<div class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4">
    <div class="bg-card border border-gold/20 max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gold/20 flex justify-between items-center sticky top-0 bg-card z-10">
            <h2 class="font-display text-2xl text-foreground">Order Details - #<?php echo escape($selectedOrder['order_number']); ?></h2>
            <a href="?status=<?php echo $statusFilter; ?>" class="text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="w-6 h-6"></i>
            </a>
        </div>

        <div class="p-6 space-y-6">
            <!-- Customer Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-background border border-gold/20 p-4">
                    <h3 class="font-display text-lg text-foreground mb-4">Customer Information</h3>
                    <div class="space-y-2 font-body text-sm">
                        <p><span class="text-muted-foreground">Name:</span> <span class="text-foreground"><?php echo escape($selectedOrder['first_name'] . ' ' . $selectedOrder['last_name']); ?></span></p>
                        <p><span class="text-muted-foreground">Email:</span> <span class="text-foreground"><?php echo escape($selectedOrder['email']); ?></span></p>
                        <p><span class="text-muted-foreground">Phone:</span> <span class="text-foreground"><?php echo escape($selectedOrder['phone']); ?></span></p>
                    </div>
                </div>

                <div class="bg-background border border-gold/20 p-4">
                    <h3 class="font-display text-lg text-foreground mb-4">Shipping Address</h3>
                    <div class="space-y-2 font-body text-sm text-foreground">
                        <p><?php echo escape($selectedOrder['address']); ?></p>
                        <p><?php echo escape($selectedOrder['city']); ?>, <?php echo escape($selectedOrder['postal_code']); ?></p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-background border border-gold/20 p-4">
                <h3 class="font-display text-lg text-foreground mb-4">Order Items</h3>
                <div class="space-y-4">
                    <?php foreach ($orderItems as $item): ?>
                        <div class="flex gap-4 pb-4 border-b border-gold/10 last:border-0">
                            <img src="../<?php echo escape($item['image']); ?>"
                                 alt="<?php echo escape($item['name']); ?>"
                                 class="w-20 h-20 object-cover rounded">
                            <div class="flex-grow">
                                <p class="font-body text-foreground font-medium"><?php echo escape($item['name']); ?></p>
                                <p class="text-sm text-muted-foreground"><?php echo escape($item['brand']); ?></p>
                                <p class="text-sm text-muted-foreground mt-1">Quantity: <?php echo $item['quantity']; ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-body text-foreground"><?php echo formatPrice($item['price']); ?></p>
                                <p class="text-sm text-muted-foreground">Total: <?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-background border border-gold/20 p-4">
                <h3 class="font-display text-lg text-foreground mb-4">Order Summary</h3>
                <div class="space-y-3 font-body">
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Subtotal</span>
                        <span class="text-foreground"><?php echo formatPrice($selectedOrder['total'] - $selectedOrder['shipping']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Shipping</span>
                        <span class="text-foreground"><?php echo $selectedOrder['shipping'] > 0 ? formatPrice($selectedOrder['shipping']) : 'Free'; ?></span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-gold/20">
                        <span class="font-display text-lg text-foreground">Total</span>
                        <span class="font-display text-xl text-primary"><?php echo formatPrice($selectedOrder['total']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Order Status -->
            <div class="bg-background border border-gold/20 p-4">
                <h3 class="font-display text-lg text-foreground mb-4">Order Status</h3>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" value="<?php echo $selectedOrder['id']; ?>">
                    <div>
                        <label class="block font-body text-sm text-foreground mb-2">Update Status</label>
                        <select name="status"
                                class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                            <option value="pending" <?php echo $selectedOrder['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $selectedOrder['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="completed" <?php echo $selectedOrder['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $selectedOrder['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-primary text-background font-body font-medium hover:bg-primary/90">
                        Update Order Status
                    </button>
                </form>
                <div class="mt-4 text-sm text-muted-foreground">
                    <p>Order Date: <?php echo date('F j, Y g:i A', strtotime($selectedOrder['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
