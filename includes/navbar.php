<header class="fixed top-0 left-0 right-0 z-50 bg-background/95 backdrop-blur-md border-b border-gold/10">
    <nav class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="lg:hidden text-foreground hover:text-primary transition-colors">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>

            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-3">
                <img src="assets/images/logo.jpg" alt="The Aroma Studio" class="h-12 w-12 object-contain">
                <div class="hidden sm:block">
                    <h1 class="font-display text-lg tracking-wider text-foreground">THE AROMA</h1>
                    <p class="font-display text-xs tracking-[0.3em] text-primary">STUDIO</p>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-10">
                <a href="index.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors duration-300 relative group">
                    Home
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="shop.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors duration-300 relative group">
                    Shop
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="about.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors duration-300 relative group">
                    About
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="contact.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors duration-300 relative group">
                    Contact
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                </a>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4">
                <button id="searchBtn" class="hidden sm:flex text-foreground/80 hover:text-primary transition-colors">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>
                <a href="<?php echo isLoggedIn() ? 'profile.php' : 'login.php'; ?>" class="text-foreground/80 hover:text-primary transition-colors">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </a>
                <a href="cart.php" class="relative text-foreground/80 hover:text-primary transition-colors">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <?php if ($cartItemCount > 0): ?>
                    <span class="absolute -top-2 -right-2 w-5 h-5 bg-primary text-primary-foreground text-xs font-sans font-semibold rounded-full flex items-center justify-center">
                        <?php echo $cartItemCount; ?>
                    </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden absolute top-20 left-0 right-0 bg-background border-b border-gold/10 animate-fade-in">
            <div class="container mx-auto px-4 py-6 flex flex-col gap-4">
                <a href="index.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors py-2">Home</a>
                <a href="shop.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors py-2">Shop</a>
                <a href="about.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors py-2">About</a>
                <a href="contact.php" class="font-sans text-sm uppercase tracking-widest text-foreground/80 hover:text-primary transition-colors py-2">Contact</a>
            </div>
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
});
</script>
