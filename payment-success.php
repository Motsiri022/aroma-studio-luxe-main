<?php
$pageTitle = "Payment Successful";
include 'includes/header.php';

$orderNumber = $_GET['order'] ?? '';
?>

<div class="pt-20 min-h-screen flex items-center justify-center">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-2xl mx-auto text-center space-y-8">
            <div class="w-24 h-24 mx-auto bg-green-500/10 rounded-full flex items-center justify-center">
                <i data-lucide="check-circle" class="w-16 h-16 text-green-500"></i>
            </div>

            <div class="space-y-4">
                <h1 class="font-display text-4xl md:text-5xl text-foreground">
                    Order Successful!
                </h1>
                <?php if ($orderNumber): ?>
                <p class="font-sans text-lg text-muted-foreground">
                    Order Number: <span class="text-primary"><?php echo escape($orderNumber); ?></span>
                </p>
                <?php endif; ?>
                <p class="font-body text-lg text-muted-foreground max-w-xl mx-auto">
                    Thank you for your purchase! Your order has been received and is being processed.
                    You will receive an email confirmation shortly.
                </p>
            </div>

            <div class="bg-card border border-gold/20 p-8 space-y-4">
                <h2 class="font-display text-2xl text-foreground">What's Next?</h2>
                <ul class="space-y-3 text-left max-w-md mx-auto">
                    <li class="flex items-start gap-3">
                        <i data-lucide="mail" class="text-primary mt-1 w-5 h-5"></i>
                        <span class="font-body text-muted-foreground">
                            You'll receive an email confirmation with your order details
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="package" class="text-primary mt-1 w-5 h-5"></i>
                        <span class="font-body text-muted-foreground">
                            Your order will be processed within 1-2 business days
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="truck" class="text-primary mt-1 w-5 h-5"></i>
                        <span class="font-body text-muted-foreground">
                            Delivery typically takes 3-5 business days nationwide
                        </span>
                    </li>
                </ul>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="shop.php" class="luxury-button">
                    Continue Shopping
                </a>
                <?php if (isLoggedIn()): ?>
                <a href="profile.php" class="luxury-button-outline">
                    View Orders
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
