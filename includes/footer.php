    <footer class="bg-card border-t border-gold/10">
        <div class="container mx-auto px-4 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Brand -->
                <div class="space-y-6">
                    <a href="index.php" class="flex items-center gap-3">
                        <img src="assets/images/logo.jpg" alt="The Aroma Studio" class="h-16 w-16 object-contain">
                    </a>
                    <p class="font-body text-muted-foreground leading-relaxed">
                        Curating the world's most exquisite fragrances for the discerning few.
                        Not for the masses.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="text-muted-foreground hover:text-primary transition-colors">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="text-muted-foreground hover:text-primary transition-colors">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="text-muted-foreground hover:text-primary transition-colors">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="font-display text-lg text-foreground mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="shop.php" class="font-body text-muted-foreground hover:text-primary transition-colors">Shop All</a></li>
                        <li><a href="shop.php?filter=new" class="font-body text-muted-foreground hover:text-primary transition-colors">New Arrivals</a></li>
                        <li><a href="shop.php?filter=featured" class="font-body text-muted-foreground hover:text-primary transition-colors">Best Sellers</a></li>
                        <li><a href="about.php" class="font-body text-muted-foreground hover:text-primary transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="font-body text-muted-foreground hover:text-primary transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Policies -->
                <div>
                    <h3 class="font-display text-lg text-foreground mb-6">Policies</h3>
                    <ul class="space-y-3">
                        <li><a href="privacy-policy.php" class="font-body text-muted-foreground hover:text-primary transition-colors">Privacy Policy</a></li>
                        <li><a href="refund-policy.php" class="font-body text-muted-foreground hover:text-primary transition-colors">Refund Policy</a></li>
                        <li><a href="shipping-policy.php" class="font-body text-muted-foreground hover:text-primary transition-colors">Shipping Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="font-display text-lg text-foreground mb-6">Contact Us</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="text-primary mt-1 flex-shrink-0 w-5 h-5"></i>
                            <span class="font-body text-muted-foreground">
                                123 Luxury Lane, Sandton<br>Johannesburg, South Africa
                            </span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="phone" class="text-primary flex-shrink-0 w-5 h-5"></i>
                            <a href="tel:<?php echo SITE_PHONE; ?>" class="font-body text-muted-foreground hover:text-primary transition-colors">
                                <?php echo SITE_PHONE; ?>
                            </a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="mail" class="text-primary flex-shrink-0 w-5 h-5"></i>
                            <a href="mailto:<?php echo SITE_EMAIL; ?>" class="font-body text-muted-foreground hover:text-primary transition-colors">
                                <?php echo SITE_EMAIL; ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="mt-12 pt-8 border-t border-gold/10 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="font-body text-sm text-muted-foreground">
                    © <?php echo date('Y'); ?> The Aroma Studio. All rights reserved.
                </p>
                <p class="font-display text-sm text-primary italic">
                    "Not for the masses"
                </p>
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>

    <!-- Cart JS -->
    <script src="assets/js/cart.js"></script>
</body>
</html>
