<?php
$pageTitle = "My Profile";
include 'includes/header.php';

requireLogin();

$db = getDB();
$userId = $_SESSION['user_id'];
$user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
$orders = $db->fetchAll("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
?>

<div class="pt-20">
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <h1 class="font-display text-4xl text-foreground mb-8">My Profile</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Sidebar -->
                <div class="bg-card border border-gold/20 p-6 h-fit">
                    <div class="space-y-4">
                        <div class="text-center pb-4 border-b border-gold/10">
                            <div class="w-20 h-20 mx-auto bg-primary/10 rounded-full flex items-center justify-center mb-4">
                                <i data-lucide="user" class="w-10 h-10 text-primary"></i>
                            </div>
                            <h2 class="font-display text-xl text-foreground"><?php echo escape($_SESSION['user_name']); ?></h2>
                            <p class="font-body text-sm text-muted-foreground"><?php echo escape($_SESSION['user_email']); ?></p>
                        </div>

                        <a href="?section=orders" class="block px-4 py-3 text-foreground hover:bg-gold/10 transition-colors">
                            <i data-lucide="shopping-bag" class="inline w-5 h-5 mr-2"></i>
                            My Orders
                        </a>
                        <a href="?section=profile" class="block px-4 py-3 text-foreground hover:bg-gold/10 transition-colors">
                            <i data-lucide="user" class="inline w-5 h-5 mr-2"></i>
                            Edit Profile
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="block px-4 py-3 text-primary hover:bg-gold/10 transition-colors">
                            <i data-lucide="shield" class="inline w-5 h-5 mr-2"></i>
                            Admin Panel
                        </a>
                        <?php endif; ?>
                        <a href="logout.php" class="block px-4 py-3 text-destructive hover:bg-destructive/10 transition-colors">
                            <i data-lucide="log-out" class="inline w-5 h-5 mr-2"></i>
                            Logout
                        </a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <h2 class="font-display text-2xl text-foreground mb-6">Order History</h2>

                    <?php if (empty($orders)): ?>
                    <div class="bg-card border border-gold/20 p-12 text-center">
                        <i data-lucide="package-open" class="w-16 h-16 mx-auto text-muted-foreground mb-4"></i>
                        <p class="font-body text-muted-foreground">No orders yet</p>
                        <a href="shop.php" class="luxury-button inline-block mt-4">Start Shopping</a>
                    </div>
                    <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($orders as $order): ?>
                        <div class="bg-card border border-gold/20 p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="font-display text-lg text-foreground">Order #<?php echo escape($order['order_number']); ?></p>
                                    <p class="font-body text-sm text-muted-foreground"><?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                                </div>
                                <span class="px-3 py-1 bg-primary/10 text-primary text-sm uppercase tracking-wider">
                                    <?php echo escape($order['status']); ?>
                                </span>
                            </div>
                            <div class="flex justify-between items-center pt-4 border-t border-gold/10">
                                <span class="font-body text-muted-foreground">Total</span>
                                <span class="font-display text-xl text-primary"><?php echo formatPrice($order['total']); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
