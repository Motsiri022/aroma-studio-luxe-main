<?php
$pageTitle = "Privacy Policy";
include 'includes/header.php';
?>

<div class="pt-20">
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8 max-w-4xl">
            <h1 class="font-display text-4xl text-foreground mb-8">Privacy Policy</h1>

            <div class="prose prose-invert max-w-none space-y-6">
                <p class="font-body text-muted-foreground leading-relaxed">
                    Last updated: <?php echo date('F j, Y'); ?>
                </p>

                <div class="space-y-8">
                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">1. Information We Collect</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            At The Aroma Studio, we collect information that you provide directly to us, including:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Name, email address, phone number, and shipping address</li>
                            <li>Payment information (processed securely through our payment provider)</li>
                            <li>Order history and preferences</li>
                            <li>Communications with our customer service team</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">2. How We Use Your Information</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            We use the information we collect to:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Process and fulfill your orders</li>
                            <li>Communicate with you about your orders and our products</li>
                            <li>Improve our website and customer service</li>
                            <li>Send you marketing communications (with your consent)</li>
                            <li>Prevent fraud and ensure security</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">3. Information Sharing</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            We do not sell, trade, or rent your personal information to third parties. We may share your information with:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Service providers who assist us in operating our website and conducting our business</li>
                            <li>Payment processors to complete transactions</li>
                            <li>Shipping partners to deliver your orders</li>
                            <li>Legal authorities when required by law</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">4. Data Security</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            We implement appropriate security measures to protect your personal information. All payment information is encrypted using SSL technology. However, no method of transmission over the Internet is 100% secure.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">5. Cookies</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Our website uses cookies to enhance your browsing experience, analyze site traffic, and remember your preferences. You can choose to disable cookies through your browser settings, though this may affect website functionality.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">6. Your Rights</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            You have the right to:
                        </p>
                        <ul class="list-disc pl-6 font-body text-muted-foreground space-y-2">
                            <li>Access the personal information we hold about you</li>
                            <li>Request correction of inaccurate information</li>
                            <li>Request deletion of your personal information</li>
                            <li>Opt-out of marketing communications</li>
                            <li>Lodge a complaint with a supervisory authority</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">7. Children's Privacy</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            Our website is not intended for children under 18 years of age. We do not knowingly collect personal information from children.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">8. Changes to This Policy</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last updated" date.
                        </p>
                    </section>

                    <section>
                        <h2 class="font-display text-2xl text-foreground mb-4">9. Contact Us</h2>
                        <p class="font-body text-muted-foreground leading-relaxed">
                            If you have any questions about this Privacy Policy, please contact us:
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
