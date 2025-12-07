<?php
$pageTitle = "Dashboard";
include 'header.php';

$db = getDB();

// Get statistics
$totalProducts = $db->fetchOne("SELECT COUNT(*) as count FROM products")['count'] ?? 0;
$totalOrders = $db->fetchOne("SELECT COUNT(*) as count FROM orders")['count'] ?? 0;
$pendingOrders = $db->fetchOne("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")['count'] ?? 0;
$totalRevenue = $db->fetchOne("SELECT SUM(total) as revenue FROM orders WHERE status != 'cancelled'")['revenue'] ?? 0;

// Get recent orders
$recentOrders = $db->fetchAll("SELECT o.*, u.name as user_name, u.email as user_email
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 10");

// Get low stock products
$lowStockProducts = $db->fetchAll("SELECT * FROM products WHERE stock < 5 ORDER BY stock ASC LIMIT 5");
?>

<div class="p-8">
    <div class="mb-8">
        <h1 class="font-display text-3xl text-foreground mb-2">Dashboard</h1>
        <p class="font-body text-muted-foreground">Welcome back, <?php echo escape($_SESSION['user_name']); ?></p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-card border border-gold/20 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-primary"></i>
                </div>
            </div>
            <h3 class="font-body text-2xl text-foreground mb-1"><?php echo $totalProducts; ?></h3>
            <p class="font-body text-sm text-muted-foreground">Total Products</p>
        </div>

        <div class="bg-card border border-gold/20 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-primary"></i>
                </div>
            </div>
            <h3 class="font-body text-2xl text-foreground mb-1"><?php echo $totalOrders; ?></h3>
            <p class="font-body text-sm text-muted-foreground">Total Orders</p>
        </div>

        <div class="bg-card border border-gold/20 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6 text-orange-500"></i>
                </div>
            </div>
            <h3 class="font-body text-2xl text-foreground mb-1"><?php echo $pendingOrders; ?></h3>
            <p class="font-body text-sm text-muted-foreground">Pending Orders</p>
        </div>

        <div class="bg-card border border-gold/20 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-green-500"></i>
                </div>
            </div>
            <h3 class="font-body text-2xl text-foreground mb-1"><?php echo formatPrice($totalRevenue); ?></h3>
            <p class="font-body text-sm text-muted-foreground">Total Revenue</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-card border border-gold/20 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-display text-xl text-foreground">Recent Orders</h2>
                <a href="orders.php" class="text-primary hover:text-primary/80 text-sm font-body">View All</a>
            </div>

            <?php if (empty($recentOrders)): ?>
                <p class="text-center text-muted-foreground py-8">No orders yet</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="border-b border-gold/10 pb-4 last:border-0">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="font-body text-foreground font-medium">#<?php echo escape($order['order_number']); ?></p>
                                    <p class="text-sm text-muted-foreground">
                                        <?php echo $order['user_name'] ? escape($order['user_name']) : escape($order['first_name'] . ' ' . $order['last_name']); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-body text-foreground"><?php echo formatPrice($order['total']); ?></p>
                                    <span class="inline-block px-2 py-1 text-xs uppercase tracking-wider
                                        <?php
                                        echo $order['status'] === 'pending' ? 'bg-orange-500/10 text-orange-500' :
                                            ($order['status'] === 'completed' ? 'bg-green-500/10 text-green-500' :
                                            ($order['status'] === 'processing' ? 'bg-blue-500/10 text-blue-500' : 'bg-red-500/10 text-red-500'));
                                        ?>">
                                        <?php echo escape($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <p class="text-xs text-muted-foreground"><?php echo timeAgo($order['created_at']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Low Stock Products -->
        <div class="bg-card border border-gold/20 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-display text-xl text-foreground">Low Stock Alert</h2>
                <a href="products.php" class="text-primary hover:text-primary/80 text-sm font-body">View All</a>
            </div>

            <?php if (empty($lowStockProducts)): ?>
                <p class="text-center text-muted-foreground py-8">All products are well stocked</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($lowStockProducts as $product): ?>
                        <div class="flex items-center gap-4 border-b border-gold/10 pb-4 last:border-0">
                            <img src="../<?php echo escape($product['image']); ?>"
                                 alt="<?php echo escape($product['name']); ?>"
                                 class="w-12 h-12 object-cover rounded">
                            <div class="flex-grow">
                                <p class="font-body text-foreground"><?php echo escape($product['name']); ?></p>
                                <p class="text-sm text-muted-foreground"><?php echo escape($product['brand']); ?></p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 text-sm font-medium
                                    <?php echo $product['stock'] === 0 ? 'bg-red-500/10 text-red-500' : 'bg-orange-500/10 text-orange-500'; ?>">
                                    <?php echo $product['stock']; ?> left
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
