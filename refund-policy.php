<?php
$pageTitle = "Refund Policy";
include 'includes/header.php';
?>

<div class="pt-20">
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8 max-w-4xl">
            <h1 class="font-display text-4xl text-foreground mb-8">Refund Policy</h1>

            <div class="prose prose-invert max-w-none space-y-6">
                <p class="font-body text-muted-foreground leading-relaxed">
                    Last updated: <?php echo date('F j, Y'); ?>
                </p>

                <div class="space-y-8">
                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">1. Return Eligibility</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Due to the nature of our luxury fragrances, we maintain strict hygiene and quality standards. Returns are accepted under the following conditions:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Products must be unopened and in their original packaging</li>
                            <li>Returns must be initiated within 14 days of delivery</li>
                            <li>Products must not show any signs of use or tampering</li>
                            <li>Original purchase receipt or order confirmation must be provided</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">2. Non-Returnable Items</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            The following items cannot be returned:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Opened or used fragrances</li>
                            <li>Products without original packaging</li>
                            <li>Gift cards or promotional items</li>
                            <li>Sale or clearance items (unless defective)</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">3. Return Process</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            To initiate a return:
                        </p>
                        <ol class="list-decimal pl-6 font-body text-muted-foreground space-y-2">
                            <li>Contact our customer service team at <?php echo SITE_EMAIL; ?> or <?php echo SITE_PHONE; ?></li>
                            <li>Provide your order number and reason for return</li>
                            <li>Wait for return authorization and instructions</li>
                            <li>Package the item securely in its original packaging</li>
                            <li>Ship the item to the address provided (customer responsible for return shipping costs)</li>
                        </ol>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">4. Refund Processing</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Once we receive your return:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>We will inspect the item within 3-5 business days</li>
                            <li>If approved, refunds will be processed to your original payment method</li>
                            <li>Refunds typically appear within 5-10 business days</li>
                            <li>Original shipping costs are non-refundable</li>
                            <li>You will receive an email confirmation once your refund is processed</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">5. Damaged or Defective Items</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            If you receive a damaged or defective product:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Contact us immediately with photos of the damage</li>
                            <li>We will arrange for a replacement or full refund at no cost to you</li>
                            <li>Return shipping will be covered by The Aroma Studio</li>
                            <li>Claims must be made within 48 hours of delivery</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">6. Exchanges</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            We currently do not offer direct exchanges. If you wish to exchange a product, please return the original item for a refund and place a new order for the desired product.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">7. Shipping Costs</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Return shipping costs are the responsibility of the customer unless:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>The item is damaged or defective</li>
                            <li>We sent you the wrong item</li>
                            <li>There was an error on our part</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">8. Lost or Stolen Packages</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            The Aroma Studio is not responsible for packages lost or stolen after confirmed delivery by the courier. We recommend using a secure delivery location or requiring a signature upon delivery.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">9. Contact Us</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            For any questions about our Refund Policy or to initiate a return, please contact us:
                        </p>
                        <ul class="list-none font-body text-muted-foreground space-y-2 mt-4">
                            <li>Email: <?php echo SITE_EMAIL; ?></li>
                            <li>Phone: <?php echo SITE_PHONE; ?></li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
