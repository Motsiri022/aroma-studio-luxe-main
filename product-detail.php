<?php
$pageTitle = "Product Detail";
include 'includes/header.php';

$db = getDB();
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = $db->fetchOne("SELECT * FROM products WHERE id = ?", [$productId]);

if (!$product) {
    echo '<div class="pt-20 min-h-[60vh] flex flex-col items-center justify-center">';
    echo '<h1 class="font-display text-3xl text-foreground mb-4">Product Not Found</h1>';
    echo '<a href="shop.php" class="luxury-button">Return to Shop</a>';
    echo '</div>';
    include 'includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
$pageDescription = $product['description'];

// Get stock status
function getStockStatus($stock) {
    if ($stock == 0) return ['text' => 'Out of Stock', 'color' => 'text-red-500', 'bg' => 'bg-red-500/10'];
    if ($stock <= 3) return ['text' => "Only $stock left", 'color' => 'text-amber-500', 'bg' => 'bg-amber-500/10'];
    if ($stock <= 5) return ['text' => 'Low Stock', 'color' => 'text-amber-500', 'bg' => 'bg-amber-500/10'];
    return ['text' => 'In Stock', 'color' => 'text-green-500', 'bg' => 'bg-green-500/10'];
}

$stockStatus = getStockStatus($product['stock']);

// Get related products (featured products)
$relatedProducts = $db->fetchAll("SELECT * FROM products WHERE id != ? AND featured = 1 LIMIT 4", [$productId]);

// Parse fragrance notes
$notes = json_decode($product['notes'], true);
?>

<div class="pt-20">
    <!-- Breadcrumb -->
    <div class="border-b border-gold/10 py-4">
        <div class="container mx-auto px-4 lg:px-8">
            <nav class="flex items-center gap-2 font-sans text-sm text-muted-foreground">
                <a href="index.php" class="hover:text-primary transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <a href="shop.php" class="hover:text-primary transition-colors">Shop</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-foreground"><?php echo escape($product['name']); ?></span>
            </nav>
        </div>
    </div>

    <!-- Product Section -->
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Image -->
                <div class="relative">
                    <div class="aspect-square overflow-hidden bg-charcoal border border-gold/20">
                        <img src="<?php echo escape($product['image']); ?>" alt="<?php echo escape($product['name']); ?>" class="w-full h-full object-cover">
                    </div>
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        <?php if ($product['is_new']): ?>
                        <span class="px-4 py-1 bg-primary text-primary-foreground text-xs font-sans uppercase tracking-wider">
                            New
                        </span>
                        <?php endif; ?>
                        <?php if ($product['original_price']): ?>
                        <span class="px-4 py-1 bg-red-600 text-white text-xs font-sans uppercase tracking-wider">
                            Sale
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Details -->
                <div class="space-y-6">
                    <div>
                        <p class="font-sans text-xs uppercase tracking-[0.2em] text-primary mb-2">
                            <?php echo escape($product['brand']); ?>
                        </p>
                        <h1 class="font-display text-4xl md:text-5xl text-foreground mb-4">
                            <?php echo escape($product['name']); ?>
                        </h1>
                        <div class="flex items-center gap-4 mb-4">
                            <span class="font-display text-3xl text-primary"><?php echo formatPrice($product['price']); ?></span>
                            <?php if ($product['original_price']): ?>
                            <span class="font-body text-xl text-muted-foreground line-through">
                                <?php echo formatPrice($product['original_price']); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <span class="inline-block px-3 py-1 <?php echo $stockStatus['bg'] . ' ' . $stockStatus['color']; ?> font-sans text-sm">
                            <?php echo $stockStatus['text']; ?>
                        </span>
                    </div>

                    <p class="font-body text-lg text-muted-foreground leading-relaxed">
                        <?php echo escape($product['long_description']); ?>
                    </p>

                    <!-- Fragrance Notes -->
                    <?php if ($notes): ?>
                    <div class="space-y-4 py-6 border-y border-gold/10">
                        <h3 class="font-display text-lg text-foreground">Fragrance Notes</h3>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <p class="font-sans text-xs uppercase tracking-wider text-primary mb-2">Top</p>
                                <p class="font-body text-sm text-muted-foreground">
                                    <?php echo escape(implode(', ', $notes['top'])); ?>
                                </p>
                            </div>
                            <div>
                                <p class="font-sans text-xs uppercase tracking-wider text-primary mb-2">Heart</p>
                                <p class="font-body text-sm text-muted-foreground">
                                    <?php echo escape(implode(', ', $notes['middle'])); ?>
                                </p>
                            </div>
                            <div>
                                <p class="font-sans text-xs uppercase tracking-wider text-primary mb-2">Base</p>
                                <p class="font-body text-sm text-muted-foreground">
                                    <?php echo escape(implode(', ', $notes['base'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Size -->
                    <div>
                        <p class="font-sans text-xs uppercase tracking-wider text-muted-foreground mb-2">Size</p>
                        <span class="inline-block px-4 py-2 border border-gold/30 text-foreground font-sans text-sm">
                            <?php echo escape($product['size']); ?>
                        </span>
                    </div>

                    <!-- Quantity & Add to Cart -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex items-center border border-gold/30">
                            <button onclick="updateQuantity(-1)" class="px-4 py-3 text-foreground hover:text-primary transition-colors" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                <i data-lucide="minus" class="w-4 h-4"></i>
                            </button>
                            <span id="quantity" class="px-6 py-3 font-sans text-foreground border-x border-gold/30">
                                1
                            </span>
                            <button onclick="updateQuantity(1)" class="px-4 py-3 text-foreground hover:text-primary transition-colors" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <button onclick="addToCartWithQuantity()" class="flex-grow luxury-button flex items-center justify-center gap-2 <?php echo $product['stock'] == 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            Add to Cart
                        </button>

                        <button class="px-4 py-3 border border-gold/30 text-foreground hover:text-primary hover:border-gold/50 transition-colors">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Features -->
                    <div class="grid grid-cols-3 gap-4 pt-6">
                        <div class="text-center">
                            <i data-lucide="truck" class="mx-auto text-primary mb-2 w-6 h-6"></i>
                            <p class="font-sans text-xs text-muted-foreground">Free Shipping</p>
                        </div>
                        <div class="text-center">
                            <i data-lucide="shield" class="mx-auto text-primary mb-2 w-6 h-6"></i>
                            <p class="font-sans text-xs text-muted-foreground">Authentic</p>
                        </div>
                        <div class="text-center">
                            <i data-lucide="rotate-ccw" class="mx-auto text-primary mb-2 w-6 h-6"></i>
                            <p class="font-sans text-xs text-muted-foreground">Easy Returns</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (count($relatedProducts) > 0): ?>
    <section class="py-16 bg-card border-t border-gold/10">
        <div class="container mx-auto px-4 lg:px-8">
            <h2 class="font-display text-3xl text-foreground text-center mb-10">
                You May Also Like
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($relatedProducts as $relatedProduct): ?>
                <div class="luxury-card overflow-hidden group">
                    <a href="product-detail.php?id=<?php echo $relatedProduct['id']; ?>" class="block">
                        <div class="aspect-square overflow-hidden bg-charcoal">
                            <img src="<?php echo escape($relatedProduct['image']); ?>" alt="<?php echo escape($relatedProduct['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6 space-y-3">
                            <p class="font-sans text-xs uppercase tracking-wider text-primary"><?php echo escape($relatedProduct['brand']); ?></p>
                            <h3 class="font-display text-xl text-foreground"><?php echo escape($relatedProduct['name']); ?></h3>
                            <span class="font-display text-2xl text-primary"><?php echo formatPrice($relatedProduct['price']); ?></span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>

<script>
let quantity = 1;
const maxStock = <?php echo $product['stock']; ?>;

function updateQuantity(change) {
    quantity = Math.max(1, Math.min(maxStock, quantity + change));
    document.getElementById('quantity').textContent = quantity;
}

function addToCartWithQuantity() {
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: 'add',
            product_id: <?php echo $productId; ?>,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'cart.php';
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
