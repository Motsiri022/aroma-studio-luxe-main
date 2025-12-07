<?php
$pageTitle = "Shopping Cart";
include 'includes/header.php';

$cart = getCart();
$subtotal = getCartTotal();
$shipping = $subtotal >= 500 ? 0 : 75;
$total = $subtotal + $shipping;
?>

<div class="pt-20">
    <!-- Header -->
    <section class="py-8 bg-card border-b border-gold/10">
        <div class="container mx-auto px-4 lg:px-8">
            <h1 class="font-display text-4xl text-foreground">Shopping Cart</h1>
        </div>
    </section>

    <?php if (empty($cart)): ?>
    <!-- Empty Cart -->
    <section class="py-20">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-md mx-auto text-center space-y-6">
                <i data-lucide="shopping-bag" class="w-24 h-24 mx-auto text-muted-foreground"></i>
                <h2 class="font-display text-3xl text-foreground">Your cart is empty</h2>
                <p class="font-body text-muted-foreground">
                    Discover our exclusive collection of luxury fragrances
                </p>
                <a href="shop.php" class="luxury-button inline-block">
                    Continue Shopping
                </a>
            </div>
        </div>
    </section>
    <?php else: ?>
    <!-- Cart Content -->
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-6">
                    <?php foreach ($cart as $item): ?>
                    <div class="bg-card border border-gold/20 p-6 flex gap-6">
                        <a href="product-detail.php?id=<?php echo $item['id']; ?>" class="flex-shrink-0">
                            <img src="<?php echo escape($item['image']); ?>" alt="<?php echo escape($item['name']); ?>" class="w-32 h-32 object-cover">
                        </a>

                        <div class="flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="font-sans text-xs uppercase tracking-wider text-primary"><?php echo escape($item['brand']); ?></p>
                                    <h3 class="font-display text-xl text-foreground">
                                        <a href="product-detail.php?id=<?php echo $item['id']; ?>" class="hover:text-primary transition-colors">
                                            <?php echo escape($item['name']); ?>
                                        </a>
                                    </h3>
                                </div>
                                <button class="remove-from-cart text-muted-foreground hover:text-destructive transition-colors" data-product-id="<?php echo $item['id']; ?>">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <p class="font-display text-2xl text-primary mb-4">
                                <?php echo formatPrice($item['price']); ?>
                            </p>

                            <div class="flex items-center gap-4">
                                <div class="flex items-center border border-gold/30">
                                    <button class="update-quantity px-3 py-2 text-foreground hover:text-primary transition-colors" data-product-id="<?php echo $item['id']; ?>" data-quantity="<?php echo max(1, $item['quantity'] - 1); ?>">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>
                                    <span class="quantity-input px-4 py-2 font-sans text-foreground border-x border-gold/30" data-product-id="<?php echo $item['id']; ?>">
                                        <?php echo $item['quantity']; ?>
                                    </span>
                                    <button class="update-quantity px-3 py-2 text-foreground hover:text-primary transition-colors" data-product-id="<?php echo $item['id']; ?>" data-quantity="<?php echo min($item['stock'], $item['quantity'] + 1); ?>">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                </div>
                                <span class="font-body text-sm text-muted-foreground">
                                    Stock: <?php echo $item['stock']; ?> available
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-card border border-gold/20 p-6 sticky top-24">
                        <h2 class="font-display text-2xl text-foreground mb-6">Order Summary</h2>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between">
                                <span class="font-body text-muted-foreground">Subtotal</span>
                                <span class="font-sans text-foreground"><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-body text-muted-foreground">Shipping</span>
                                <span class="font-sans text-foreground">
                                    <?php echo $shipping === 0 ? 'Free' : formatPrice($shipping); ?>
                                </span>
                            </div>
                            <?php if ($subtotal < 500): ?>
                            <p class="font-body text-xs text-muted-foreground">
                                Spend <?php echo formatPrice(500 - $subtotal); ?> more for free shipping
                            </p>
                            <?php endif; ?>
                        </div>

                        <div class="flex justify-between pt-4 border-t border-gold/10 mb-6">
                            <span class="font-display text-xl text-foreground">Total</span>
                            <span class="font-display text-2xl text-primary"><?php echo formatPrice($total); ?></span>
                        </div>

                        <a href="checkout.php" class="luxury-button w-full flex items-center justify-center gap-2 mb-4">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                            Proceed to Checkout
                        </a>

                        <a href="shop.php" class="luxury-button-outline w-full text-center block">
                            Continue Shopping
                        </a>

                        <!-- Features -->
                        <div class="mt-6 pt-6 border-t border-gold/10 space-y-3">
                            <div class="flex items-center gap-3">
                                <i data-lucide="shield-check" class="text-primary w-5 h-5"></i>
                                <span class="font-body text-sm text-muted-foreground">Secure checkout</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i data-lucide="truck" class="text-primary w-5 h-5"></i>
                                <span class="font-body text-sm text-muted-foreground">Free shipping over R500</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i data-lucide="rotate-ccw" class="text-primary w-5 h-5"></i>
                                <span class="font-body text-sm text-muted-foreground">Easy returns</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
