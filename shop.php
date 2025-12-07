<?php
$pageTitle = "Shop";
$pageDescription = "Explore our curated selection of the finest fragrances from around the world.";
include 'includes/header.php';

$db = getDB();

// Get filters from query params
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$maxPrice = isset($_GET['max_price']) ? intval($_GET['max_price']) : 500;

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if ($filter === 'new') {
    $sql .= " AND is_new = 1";
} elseif ($filter === 'featured') {
    $sql .= " AND featured = 1";
}

$sql .= " AND price <= ?";
$params[] = $maxPrice;

// Sort
switch ($sortBy) {
    case 'price-low':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price-high':
        $sql .= " ORDER BY price DESC";
        break;
    case 'name':
        $sql .= " ORDER BY name ASC";
        break;
    case 'new':
        $sql .= " ORDER BY is_new DESC, created_at DESC";
        break;
    default:
        $sql .= " ORDER BY featured DESC, id ASC";
        break;
}

$products = $db->fetchAll($sql, $params);
?>

<div class="pt-20">
    <!-- Hero -->
    <section class="py-20 bg-card border-b border-gold/10">
        <div class="container mx-auto px-4 lg:px-8 text-center">
            <p class="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
                The Collection
            </p>
            <h1 class="font-display text-5xl md:text-6xl text-foreground mb-6">
                Shop Fragrances
            </h1>
            <p class="font-body text-lg text-muted-foreground max-w-2xl mx-auto">
                Explore our curated selection of the finest fragrances from around the world.
                Each scent tells a unique story.
            </p>
        </div>
    </section>

    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <!-- Filter Bar -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 mb-10 pb-6 border-b border-gold/10">
                <!-- Categories -->
                <div class="flex flex-wrap gap-2">
                    <a href="?category=all&sort=<?php echo escape($sortBy); ?>&max_price=<?php echo $maxPrice; ?>"
                       class="px-5 py-2 font-sans text-sm uppercase tracking-wider transition-all duration-300 <?php echo $category === 'all' ? 'bg-primary text-primary-foreground' : 'border border-gold/20 text-foreground hover:border-gold/50'; ?>">
                        All Fragrances
                    </a>
                    <a href="?category=men&sort=<?php echo escape($sortBy); ?>&max_price=<?php echo $maxPrice; ?>"
                       class="px-5 py-2 font-sans text-sm uppercase tracking-wider transition-all duration-300 <?php echo $category === 'men' ? 'bg-primary text-primary-foreground' : 'border border-gold/20 text-foreground hover:border-gold/50'; ?>">
                        For Him
                    </a>
                    <a href="?category=women&sort=<?php echo escape($sortBy); ?>&max_price=<?php echo $maxPrice; ?>"
                       class="px-5 py-2 font-sans text-sm uppercase tracking-wider transition-all duration-300 <?php echo $category === 'women' ? 'bg-primary text-primary-foreground' : 'border border-gold/20 text-foreground hover:border-gold/50'; ?>">
                        For Her
                    </a>
                    <a href="?category=unisex&sort=<?php echo escape($sortBy); ?>&max_price=<?php echo $maxPrice; ?>"
                       class="px-5 py-2 font-sans text-sm uppercase tracking-wider transition-all duration-300 <?php echo $category === 'unisex' ? 'bg-primary text-primary-foreground' : 'border border-gold/20 text-foreground hover:border-gold/50'; ?>">
                        Unisex
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Sort -->
                    <select onchange="window.location.href='?category=<?php echo escape($category); ?>&sort=' + this.value + '&max_price=<?php echo $maxPrice; ?>'" class="px-4 py-2 bg-input border border-gold/20 text-foreground font-sans text-sm focus:border-gold/50 focus:outline-none">
                        <option value="default" <?php echo $sortBy === 'default' ? 'selected' : ''; ?>>Sort by</option>
                        <option value="price-low" <?php echo $sortBy === 'price-low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price-high" <?php echo $sortBy === 'price-high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name" <?php echo $sortBy === 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
                        <option value="new" <?php echo $sortBy === 'new' ? 'selected' : ''; ?>>New Arrivals</option>
                    </select>

                    <!-- Filter Toggle -->
                    <button onclick="document.getElementById('filterPanel').classList.toggle('hidden')" class="flex items-center gap-2 px-4 py-2 border border-gold/20 text-foreground hover:border-gold/50 transition-colors">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                        <span class="font-sans text-sm">Filters</span>
                    </button>
                </div>
            </div>

            <!-- Filters Panel -->
            <div id="filterPanel" class="hidden mb-10 p-6 bg-card border border-gold/20 animate-fade-in">
                <h3 class="font-display text-lg text-foreground mb-4">Price Range</h3>
                <form method="GET" class="flex items-center gap-4">
                    <input type="hidden" name="category" value="<?php echo escape($category); ?>">
                    <input type="hidden" name="sort" value="<?php echo escape($sortBy); ?>">
                    <input type="range" name="max_price" min="0" max="500" value="<?php echo $maxPrice; ?>" class="w-full accent-primary" onchange="this.form.submit()">
                    <span class="font-sans text-sm text-muted-foreground whitespace-nowrap">
                        R0 - R<?php echo $maxPrice; ?>
                    </span>
                </form>
            </div>

            <!-- Results Count -->
            <p class="font-body text-muted-foreground mb-8">
                Showing <?php echo count($products); ?> <?php echo count($products) === 1 ? 'fragrance' : 'fragrances'; ?>
            </p>

            <!-- Products Grid -->
            <?php if (count($products) > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($products as $product): ?>
                <div class="luxury-card overflow-hidden group">
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="block">
                        <div class="aspect-square overflow-hidden bg-charcoal relative">
                            <img src="<?php echo escape($product['image']); ?>" alt="<?php echo escape($product['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php if ($product['is_new']): ?>
                            <span class="absolute top-4 left-4 px-4 py-1 bg-primary text-primary-foreground text-xs font-sans uppercase tracking-wider">
                                New
                            </span>
                            <?php endif; ?>
                            <?php if ($product['original_price']): ?>
                            <span class="absolute top-4 right-4 px-4 py-1 bg-destructive text-white text-xs font-sans uppercase tracking-wider">
                                Sale
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="p-6 space-y-3">
                            <p class="font-sans text-xs uppercase tracking-wider text-primary"><?php echo escape($product['brand']); ?></p>
                            <h3 class="font-display text-xl text-foreground"><?php echo escape($product['name']); ?></h3>
                            <p class="font-body text-sm text-muted-foreground"><?php echo escape($product['description']); ?></p>
                            <div class="flex items-center gap-2">
                                <span class="font-display text-2xl text-primary"><?php echo formatPrice($product['price']); ?></span>
                                <?php if ($product['original_price']): ?>
                                <span class="font-body text-lg text-muted-foreground line-through"><?php echo formatPrice($product['original_price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="add-to-cart luxury-button w-full mt-2" data-product-id="<?php echo $product['id']; ?>">
                                Add to Cart
                            </button>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-20">
                <p class="font-display text-2xl text-foreground mb-4">No fragrances found</p>
                <p class="font-body text-muted-foreground">
                    Try adjusting your filters to find what you're looking for.
                </p>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
