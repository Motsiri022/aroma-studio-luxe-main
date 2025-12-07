<?php
$pageTitle = "Shipping Policy";
include 'includes/header.php';
?>

<div class="pt-20">
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8 max-w-4xl">
            <h1 class="font-display text-4xl text-foreground mb-8">Shipping Policy</h1>

            <div class="prose prose-invert max-w-none space-y-6">
                <p class="font-body text-muted-foreground leading-relaxed">
                    Last updated: <?php echo date('F j, Y'); ?>
                </p>

                <div class="space-y-8">
                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">1. Shipping Areas</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            We currently offer shipping to the following areas:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>All major cities in South Africa</li>
                            <li>Gauteng, Western Cape, KwaZulu-Natal</li>
                            <li>Select international destinations (contact us for availability)</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">2. Shipping Costs</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Shipping costs are calculated based on your location and order value:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li><strong>FREE SHIPPING</strong> on orders over R500</li>
                            <li>Standard shipping: R75 for orders under R500</li>
                            <li>Express shipping: R150 (1-2 business days delivery)</li>
                            <li>International shipping: Calculated at checkout</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">3. Processing Time</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Order processing times:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Orders placed before 12:00 PM are processed the same day</li>
                            <li>Orders placed after 12:00 PM are processed the next business day</li>
                            <li>Weekend orders are processed on Monday</li>
                            <li>Public holidays may extend processing times by 1-2 days</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">4. Delivery Times</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Estimated delivery times from dispatch:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Major cities: 2-3 business days</li>
                            <li>Surrounding areas: 3-5 business days</li>
                            <li>Remote areas: 5-7 business days</li>
                            <li>Express delivery: 1-2 business days (major cities only)</li>
                        </ul>
                        <p class="font-body text-muted-foreground leading-relaxed mt-4">
                            Please note that these are estimates and may vary during peak periods or due to unforeseen circumstances.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">5. Order Tracking</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Stay informed about your order:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>You will receive a confirmation email when your order is placed</li>
                            <li>A shipping confirmation with tracking number will be sent when your order ships</li>
                            <li>Track your order through our courier partner's website</li>
                            <li>Check your order status in your account dashboard</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">6. Delivery Requirements</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            To ensure successful delivery:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Provide a complete and accurate delivery address</li>
                            <li>Include a contact number for the courier</li>
                            <li>Someone must be available to receive the package</li>
                            <li>Signature may be required for high-value orders</li>
                            <li>Specify safe place instructions if needed</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">7. Packaging</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            All orders are carefully packaged:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Products are securely wrapped to prevent damage</li>
                            <li>Discreet packaging for your privacy</li>
                            <li>Luxury presentation suitable for gifting</li>
                            <li>Eco-friendly materials where possible</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">8. Failed Delivery Attempts</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            If delivery cannot be completed:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>The courier will attempt delivery up to 3 times</li>
                            <li>You will be notified of each delivery attempt</li>
                            <li>After 3 failed attempts, the package will be returned to us</li>
                            <li>Redelivery may incur additional shipping charges</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">9. International Shipping</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            For international orders:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Shipping costs and times vary by destination</li>
                            <li>Customs duties and taxes are the buyer's responsibility</li>
                            <li>Delivery may be delayed by customs clearance</li>
                            <li>Contact us for availability to your country</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">10. Damaged Shipments</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            If your order arrives damaged:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Inspect your package upon delivery</li>
                            <li>Note any visible damage on the delivery receipt</li>
                            <li>Take photos of the packaging and product</li>
                            <li>Contact us immediately at <?php echo SITE_EMAIL; ?></li>
                            <li>We will arrange a replacement or refund at no cost to you</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">11. Contact Us</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            For shipping inquiries, please contact us:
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
