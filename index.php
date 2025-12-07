<?php
$pageTitle = "Home";
$pageDescription = "Discover exclusive luxury fragrances at The Aroma Studio. Curated collection of the world's finest perfumes. Not for the masses.";
include 'includes/header.php';

$db = getDB();

// Get featured and new products
$featuredProducts = $db->fetchAll("SELECT * FROM products WHERE featured = 1 ORDER BY id LIMIT 4");
$newProducts = $db->fetchAll("SELECT * FROM products WHERE is_new = 1 ORDER BY created_at DESC LIMIT 3");
?>

<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden mt-20">
    <!-- Background gradient -->
    <div class="absolute inset-0 bg-gradient-to-b from-noir via-charcoal to-noir" style="background: linear-gradient(to bottom, hsl(0 0% 4%), hsl(0 0% 10%), hsl(0 0% 4%));"></div>

    <!-- Gold accent overlay -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 rounded-full blur-[100px]" style="background-color: hsl(43 74% 49% / 0.3);"></div>
        <div class="absolute bottom-1/4 right-1/4 w-64 h-64 rounded-full blur-[80px]" style="background-color: hsl(36 90% 45% / 0.2);"></div>
    </div>

    <!-- Decorative lines -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-1/2 w-px h-32 bg-gradient-to-b from-transparent via-gold/30 to-transparent"></div>
        <div class="absolute bottom-0 left-1/2 w-px h-32 bg-gradient-to-t from-transparent via-gold/30 to-transparent"></div>
    </div>

    <div class="container mx-auto px-4 lg:px-8 relative z-10 text-center">
        <div class="max-w-4xl mx-auto space-y-8">
            <p class="font-sans text-xs uppercase tracking-[0.4em] text-primary animate-fade-up opacity-0" style="animation-delay: 200ms;">
                Exclusive Fragrances
            </p>

            <h1 class="font-display text-5xl md:text-7xl lg:text-8xl text-foreground animate-fade-up opacity-0" style="animation-delay: 400ms;">
                The Aroma
                <span class="block luxury-text">Studio</span>
            </h1>

            <p class="font-display text-2xl md:text-3xl italic text-champagne animate-fade-up opacity-0" style="animation-delay: 600ms;">
                "Not for the masses"
            </p>

            <p class="font-body text-lg text-muted-foreground max-w-2xl mx-auto animate-fade-up opacity-0" style="animation-delay: 800ms;">
                Discover an exclusive collection of the world's most sought-after fragrances,
                curated for those who appreciate the art of perfumery.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-up opacity-0" style="animation-delay: 1000ms;">
                <a href="shop.php" class="luxury-button inline-flex items-center gap-2 group">
                    Explore Collection
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </a>
                <a href="about.php" class="luxury-button-outline">
                    Our Story
                </a>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-float">
        <div class="w-6 h-10 border border-gold/30 rounded-full flex items-start justify-center p-2">
            <div class="w-1 h-2 bg-primary rounded-full animate-pulse"></div>
        </div>
    </div>
</section>

<!-- Features Bar -->
<section class="py-12 bg-card border-y border-gold/10">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex items-center gap-4 justify-center">
                <i data-lucide="sparkles" class="text-primary w-7 h-7"></i>
                <div>
                    <h3 class="font-display text-foreground">Authentic Fragrances</h3>
                    <p class="font-body text-sm text-muted-foreground">100% genuine products</p>
                </div>
            </div>
            <div class="flex items-center gap-4 justify-center">
                <i data-lucide="truck" class="text-primary w-7 h-7"></i>
                <div>
                    <h3 class="font-display text-foreground">Swift Delivery</h3>
                    <p class="font-body text-sm text-muted-foreground">Nationwide shipping</p>
                </div>
            </div>
            <div class="flex items-center gap-4 justify-center">
                <i data-lucide="shield" class="text-primary w-7 h-7"></i>
                <div>
                    <h3 class="font-display text-foreground">Secure Shopping</h3>
                    <p class="font-body text-sm text-muted-foreground">Privacy guaranteed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12">
            <p class="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
                Curated Selection
            </p>
            <h2 class="font-display text-4xl md:text-5xl text-foreground">
                Featured Fragrances
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="luxury-card overflow-hidden group">
                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="block">
                    <div class="aspect-square overflow-hidden bg-charcoal">
                        <img src="<?php echo escape($product['image']); ?>" alt="<?php echo escape($product['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 space-y-3">
                        <p class="font-sans text-xs uppercase tracking-wider text-primary"><?php echo escape($product['brand']); ?></p>
                        <h3 class="font-display text-xl text-foreground"><?php echo escape($product['name']); ?></h3>
                        <p class="font-body text-sm text-muted-foreground"><?php echo escape($product['description']); ?></p>
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-display text-2xl text-primary"><?php echo formatPrice($product['price']); ?></span>
                            <button class="add-to-cart luxury-button-outline px-4 py-2 text-xs" data-product-id="<?php echo $product['id']; ?>">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-12">
            <a href="shop.php" class="luxury-button-outline inline-flex items-center gap-2 group">
                View All Products
                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<?php if (count($newProducts) > 0): ?>
<section class="py-20 bg-card">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12">
            <p class="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
                Just Arrived
            </p>
            <h2 class="font-display text-4xl md:text-5xl text-foreground">
                New Arrivals
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <?php foreach ($newProducts as $product): ?>
            <div class="luxury-card overflow-hidden group">
                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="block">
                    <div class="aspect-square overflow-hidden bg-charcoal relative">
                        <img src="<?php echo escape($product['image']); ?>" alt="<?php echo escape($product['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-4 left-4 px-4 py-1 bg-primary text-primary-foreground text-xs font-sans uppercase tracking-wider">
                            New
                        </span>
                    </div>
                    <div class="p-6 space-y-3">
                        <p class="font-sans text-xs uppercase tracking-wider text-primary"><?php echo escape($product['brand']); ?></p>
                        <h3 class="font-display text-xl text-foreground"><?php echo escape($product['name']); ?></h3>
                        <p class="font-body text-sm text-muted-foreground"><?php echo escape($product['description']); ?></p>
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-display text-2xl text-primary"><?php echo formatPrice($product['price']); ?></span>
                            <button class="add-to-cart luxury-button-outline px-4 py-2 text-xs" data-product-id="<?php echo $product['id']; ?>">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full blur-[120px]" style="background-color: hsl(43 74% 49% / 0.1);"></div>
    </div>

    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-3xl mx-auto text-center space-y-6">
            <h2 class="font-display text-4xl md:text-5xl text-foreground">
                Join the <span class="luxury-text">Exclusive</span> Circle
            </h2>
            <p class="font-body text-lg text-muted-foreground">
                Subscribe to receive early access to new arrivals, exclusive offers,
                and fragrance guides curated by our experts.
            </p>
            <form class="flex flex-col sm:flex-row items-center gap-4 max-w-md mx-auto">
                <input
                    type="email"
                    placeholder="Enter your email"
                    required
                    class="w-full px-6 py-4 luxury-input rounded-sm"
                />
                <button type="submit" class="luxury-button whitespace-nowrap w-full sm:w-auto">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
