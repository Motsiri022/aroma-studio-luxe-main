<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Must check login BEFORE any HTML output
requireLogin();

$pageTitle = "Checkout";
$cart = getCart();

if (empty($cart)) {
    redirect('shop.php');
}

// Include header AFTER login check
include 'includes/header.php';

$subtotal = getCartTotal();
$shipping = $subtotal >= 500 ? 0 : 75;
$total = $subtotal + $shipping;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $firstName = $_POST['firstName'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $postalCode = $_POST['postalCode'] ?? '';
    $phone = $_POST['phone'] ?? '';

    // In a real application, you would process the payment here
    // For now, we'll just simulate a successful payment

    // Create order
    $db = getDB();
    $orderId = uniqid('ORD-');

    $db->execute(
        "INSERT INTO orders (order_number, user_id, total, shipping, status, email, first_name, last_name, address, city, postal_code, phone, created_at)
         VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, NOW())",
        [$orderId, $_SESSION['user_id'] ?? null, $total, $shipping, $email, $firstName, $lastName, $address, $city, $postalCode, $phone]
    );

    $dbOrderId = $db->lastInsertId();

    // Add order items
    foreach ($cart as $item) {
        $db->execute(
            "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)",
            [$dbOrderId, $item['id'], $item['quantity'], $item['price']]
        );
    }

    // Clear cart
    clearCart();

    // Redirect to success page
    redirect("payment-success.php?order=$orderId");
}
?>

<div class="pt-20">
    <!-- Header -->
    <section class="py-8 bg-card border-b border-gold/10">
        <div class="container mx-auto px-4 lg:px-8">
            <nav class="flex items-center gap-2 font-sans text-sm text-muted-foreground">
                <a href="cart.php" class="hover:text-primary transition-colors">Cart</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-foreground">Checkout</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-6xl mx-auto">
                <h1 class="font-display text-4xl text-foreground text-center mb-12">Secure Checkout</h1>

                <form method="POST" action="">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Form -->
                        <div class="space-y-8">
                            <!-- Contact -->
                            <div class="space-y-4">
                                <h2 class="font-display text-xl text-foreground flex items-center gap-2">
                                    Contact Information
                                </h2>
                                <input
                                    type="email"
                                    name="email"
                                    placeholder="Email Address"
                                    required
                                    class="w-full px-4 py-3 luxury-input"
                                />
                                <input
                                    type="tel"
                                    name="phone"
                                    placeholder="Phone Number"
                                    required
                                    class="w-full px-4 py-3 luxury-input"
                                />
                            </div>

                            <!-- Shipping -->
                            <div class="space-y-4">
                                <h2 class="font-display text-xl text-foreground flex items-center gap-2">
                                    <i data-lucide="truck" class="text-primary w-5 h-5"></i>
                                    Shipping Address
                                </h2>
                                <div class="grid grid-cols-2 gap-4">
                                    <input
                                        type="text"
                                        name="firstName"
                                        placeholder="First Name"
                                        required
                                        class="px-4 py-3 luxury-input"
                                    />
                                    <input
                                        type="text"
                                        name="lastName"
                                        placeholder="Last Name"
                                        required
                                        class="px-4 py-3 luxury-input"
                                    />
                                </div>
                                <input
                                    type="text"
                                    name="address"
                                    placeholder="Street Address"
                                    required
                                    class="w-full px-4 py-3 luxury-input"
                                />
                                <div class="grid grid-cols-2 gap-4">
                                    <input
                                        type="text"
                                        name="city"
                                        placeholder="City"
                                        required
                                        class="px-4 py-3 luxury-input"
                                    />
                                    <input
                                        type="text"
                                        name="postalCode"
                                        placeholder="Postal Code"
                                        required
                                        class="px-4 py-3 luxury-input"
                                    />
                                </div>
                            </div>

                            <!-- Payment -->
                            <div class="space-y-4">
                                <h2 class="font-display text-xl text-foreground flex items-center gap-2">
                                    <i data-lucide="credit-card" class="text-primary w-5 h-5"></i>
                                    Payment Details
                                </h2>
                                <input
                                    type="text"
                                    name="cardNumber"
                                    placeholder="Card Number"
                                    required
                                    class="w-full px-4 py-3 luxury-input"
                                />
                                <div class="grid grid-cols-2 gap-4">
                                    <input
                                        type="text"
                                        name="expiryDate"
                                        placeholder="MM/YY"
                                        required
                                        class="px-4 py-3 luxury-input"
                                    />
                                    <input
                                        type="text"
                                        name="cvv"
                                        placeholder="CVV"
                                        required
                                        class="px-4 py-3 luxury-input"
                                    />
                                </div>
                            </div>

                            <!-- Privacy Note -->
                            <div class="flex items-start gap-3 p-4 bg-muted/30 border border-gold/10">
                                <i data-lucide="lock" class="text-primary flex-shrink-0 mt-0.5 w-5 h-5"></i>
                                <p class="font-body text-sm text-muted-foreground">
                                    Your payment information is encrypted and secure. We never store your card details.
                                </p>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div>
                            <div class="sticky top-24 bg-card border border-gold/20 p-6 space-y-6">
                                <h2 class="font-display text-2xl text-foreground">Order Summary</h2>

                                <!-- Items -->
                                <div class="space-y-4 max-h-64 overflow-y-auto">
                                    <?php foreach ($cart as $item): ?>
                                    <div class="flex gap-4">
                                        <img
                                            src="<?php echo escape($item['image']); ?>"
                                            alt="<?php echo escape($item['name']); ?>"
                                            class="w-16 h-16 object-cover"
                                        />
                                        <div class="flex-grow">
                                            <p class="font-display text-foreground"><?php echo escape($item['name']); ?></p>
                                            <p class="font-body text-sm text-muted-foreground">
                                                Qty: <?php echo $item['quantity']; ?>
                                            </p>
                                        </div>
                                        <span class="font-sans text-foreground">
                                            <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                        </span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="space-y-4 py-4 border-y border-gold/10">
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
                                </div>

                                <div class="flex justify-between">
                                    <span class="font-display text-xl text-foreground">Total</span>
                                    <span class="font-display text-2xl text-primary"><?php echo formatPrice($total); ?></span>
                                </div>

                                <button
                                    type="submit"
                                    class="luxury-button w-full flex items-center justify-center gap-2"
                                >
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                    Complete Order
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
