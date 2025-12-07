<?php
$pageTitle = "Products Management";
include 'header.php';

$db = getDB();
$message = '';
$messageType = '';

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $brand = $_POST['brand'] ?? '';
        $category = $_POST['category'] ?? '';
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $description = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';

        try {
            $db->execute(
                "INSERT INTO products (name, brand, category, price, stock, description, image, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, NOW())",
                [$name, $brand, $category, $price, $stock, $description, $image]
            );
            $message = "Product added successfully!";
            $messageType = "success";
        } catch (Exception $e) {
            $message = "Error adding product: " . $e->getMessage();
            $messageType = "error";
        }
    }

    if ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $brand = $_POST['brand'] ?? '';
        $category = $_POST['category'] ?? '';
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $description = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';

        try {
            $db->execute(
                "UPDATE products SET name = ?, brand = ?, category = ?, price = ?, stock = ?, description = ?, image = ?
                 WHERE id = ?",
                [$name, $brand, $category, $price, $stock, $description, $image, $id]
            );
            $message = "Product updated successfully!";
            $messageType = "success";
        } catch (Exception $e) {
            $message = "Error updating product: " . $e->getMessage();
            $messageType = "error";
        }
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        try {
            $db->execute("DELETE FROM products WHERE id = ?", [$id]);
            $message = "Product deleted successfully!";
            $messageType = "success";
        } catch (Exception $e) {
            $message = "Error deleting product: " . $e->getMessage();
            $messageType = "error";
        }
    }
}

// Get all products
$products = $db->fetchAll("SELECT * FROM products ORDER BY created_at DESC");

// Get product for editing if ID is provided
$editProduct = null;
if (isset($_GET['edit'])) {
    $editProduct = $db->fetchOne("SELECT * FROM products WHERE id = ?", [$_GET['edit']]);
}
?>

<div class="p-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="font-display text-3xl text-foreground mb-2">Products Management</h1>
            <p class="font-body text-muted-foreground">Manage your product inventory</p>
        </div>
        <button onclick="document.getElementById('addProductModal').classList.remove('hidden')"
                class="px-6 py-3 bg-primary text-background font-body font-medium hover:bg-primary/90 transition-colors">
            <i data-lucide="plus" class="inline w-4 h-4 mr-2"></i>
            Add Product
        </button>
    </div>

    <?php if ($message): ?>
        <div class="mb-6 p-4 border <?php echo $messageType === 'success' ? 'bg-green-500/10 border-green-500/20 text-green-500' : 'bg-red-500/10 border-red-500/20 text-red-500'; ?>">
            <?php echo escape($message); ?>
        </div>
    <?php endif; ?>

    <!-- Products Table -->
    <div class="bg-card border border-gold/20 overflow-hidden">
        <table class="w-full">
            <thead class="bg-card border-b border-gold/20">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Image</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Name</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Brand</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Category</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Price</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Stock</th>
                    <th class="px-6 py-4 text-left text-sm font-body font-medium text-foreground">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold/10">
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-muted-foreground">
                            No products found. Add your first product to get started.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr class="hover:bg-gold/5">
                            <td class="px-6 py-4">
                                <img src="../<?php echo escape($product['image']); ?>"
                                     alt="<?php echo escape($product['name']); ?>"
                                     class="w-16 h-16 object-cover rounded">
                            </td>
                            <td class="px-6 py-4 font-body text-foreground"><?php echo escape($product['name']); ?></td>
                            <td class="px-6 py-4 font-body text-muted-foreground"><?php echo escape($product['brand']); ?></td>
                            <td class="px-6 py-4 font-body text-muted-foreground capitalize"><?php echo escape($product['category']); ?></td>
                            <td class="px-6 py-4 font-body text-foreground"><?php echo formatPrice($product['price']); ?></td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-sm font-medium
                                    <?php echo $product['stock'] === 0 ? 'bg-red-500/10 text-red-500' : ($product['stock'] < 5 ? 'bg-orange-500/10 text-orange-500' : 'bg-green-500/10 text-green-500'); ?>">
                                    <?php echo $product['stock']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="?edit=<?php echo $product['id']; ?>"
                                       class="px-3 py-1 bg-primary/10 text-primary hover:bg-primary/20 text-sm">
                                        Edit
                                    </a>
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="px-3 py-1 bg-destructive/10 text-destructive hover:bg-destructive/20 text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Product Modal -->
<div id="addProductModal" class="<?php echo $editProduct ? '' : 'hidden'; ?> fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4">
    <div class="bg-card border border-gold/20 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gold/20 flex justify-between items-center">
            <h2 class="font-display text-2xl text-foreground"><?php echo $editProduct ? 'Edit' : 'Add'; ?> Product</h2>
            <button onclick="closeModal()" class="text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <form method="POST" class="p-6">
            <input type="hidden" name="action" value="<?php echo $editProduct ? 'edit' : 'add'; ?>">
            <?php if ($editProduct): ?>
                <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
            <?php endif; ?>

            <div class="space-y-4">
                <div>
                    <label class="block font-body text-sm text-foreground mb-2">Product Name</label>
                    <input type="text" name="name" required
                           value="<?php echo $editProduct ? escape($editProduct['name']) : ''; ?>"
                           class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                </div>

                <div>
                    <label class="block font-body text-sm text-foreground mb-2">Brand</label>
                    <input type="text" name="brand" required
                           value="<?php echo $editProduct ? escape($editProduct['brand']) : ''; ?>"
                           class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                </div>

                <div>
                    <label class="block font-body text-sm text-foreground mb-2">Category</label>
                    <select name="category" required
                            class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                        <option value="">Select Category</option>
                        <option value="oud" <?php echo ($editProduct && $editProduct['category'] === 'oud') ? 'selected' : ''; ?>>Oud</option>
                        <option value="cologne" <?php echo ($editProduct && $editProduct['category'] === 'cologne') ? 'selected' : ''; ?>>Cologne</option>
                        <option value="perfume" <?php echo ($editProduct && $editProduct['category'] === 'perfume') ? 'selected' : ''; ?>>Perfume</option>
                        <option value="gift-set" <?php echo ($editProduct && $editProduct['category'] === 'gift-set') ? 'selected' : ''; ?>>Gift Set</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-body text-sm text-foreground mb-2">Price (R)</label>
                        <input type="number" name="price" step="0.01" required
                               value="<?php echo $editProduct ? $editProduct['price'] : ''; ?>"
                               class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-body text-sm text-foreground mb-2">Stock</label>
                        <input type="number" name="stock" required
                               value="<?php echo $editProduct ? $editProduct['stock'] : ''; ?>"
                               class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-body text-sm text-foreground mb-2">Image URL</label>
                    <input type="text" name="image" required
                           value="<?php echo $editProduct ? escape($editProduct['image']) : ''; ?>"
                           placeholder="assets/images/product.jpg"
                           class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none">
                </div>

                <div>
                    <label class="block font-body text-sm text-foreground mb-2">Description</label>
                    <textarea name="description" rows="4" required
                              class="w-full px-4 py-3 bg-background border border-gold/20 text-foreground focus:border-primary focus:outline-none"><?php echo $editProduct ? escape($editProduct['description']) : ''; ?></textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <button type="submit" class="flex-1 px-6 py-3 bg-primary text-background font-body font-medium hover:bg-primary/90">
                    <?php echo $editProduct ? 'Update' : 'Add'; ?> Product
                </button>
                <button type="button" onclick="closeModal()" class="px-6 py-3 bg-card border border-gold/20 text-foreground hover:bg-gold/10">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function closeModal() {
    document.getElementById('addProductModal').classList.add('hidden');
    if (window.location.search.includes('edit=')) {
        window.location.href = 'products.php';
    }
}

// Show modal if editing
<?php if ($editProduct): ?>
    document.getElementById('addProductModal').classList.remove('hidden');
<?php endif; ?>
</script>

<?php include 'footer.php'; ?>
