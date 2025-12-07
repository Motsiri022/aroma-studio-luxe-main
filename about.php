<?php
$pageTitle = "About Us";
$pageDescription = "Learn about The Aroma Studio and our passion for luxury fragrances.";
include 'includes/header.php';
?>

<div class="pt-20">
    <!-- Hero -->
    <section class="py-20 bg-card border-b border-gold/10">
        <div class="container mx-auto px-4 lg:px-8 text-center">
            <p class="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
                Our Story
            </p>
            <h1 class="font-display text-5xl md:text-6xl text-foreground mb-6">
                The Aroma Studio
            </h1>
            <p class="font-display text-2xl italic text-champagne">
                "Not for the masses"
            </p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-4xl mx-auto space-y-12">
                <div class="space-y-6">
                    <h2 class="font-display text-3xl text-foreground">Our Philosophy</h2>
                    <p class="font-body text-lg text-muted-foreground leading-relaxed">
                        At The Aroma Studio, we believe that fragrance is more than just a scent—it's an expression of identity,
                        a signature that lingers long after you've left the room. We curate only the finest fragrances from the
                        world's most prestigious perfume houses, ensuring that each bottle tells a unique story.
                    </p>
                </div>

                <div class="space-y-6">
                    <h2 class="font-display text-3xl text-foreground">Exclusive Selection</h2>
                    <p class="font-body text-lg text-muted-foreground leading-relaxed">
                        Our collection features rare and exclusive fragrances that are carefully selected for their exceptional
                        quality, unique compositions, and timeless appeal. We partner directly with renowned brands to bring you
                        authentic luxury fragrances that are "not for the masses."
                    </p>
                </div>

                <div class="space-y-6">
                    <h2 class="font-display text-3xl text-foreground">Our Promise</h2>
                    <p class="font-body text-lg text-muted-foreground leading-relaxed">
                        Every product we offer is 100% authentic, sourced directly from authorized distributors. We guarantee
                        swift delivery across South Africa, secure packaging, and a seamless shopping experience that matches
                        the luxury of our fragrances.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-12">
                    <div class="text-center">
                        <i data-lucide="award" class="w-12 h-12 mx-auto text-primary mb-4"></i>
                        <h3 class="font-display text-xl text-foreground mb-2">Premium Quality</h3>
                        <p class="font-body text-muted-foreground">Only the finest fragrances</p>
                    </div>
                    <div class="text-center">
                        <i data-lucide="shield-check" class="w-12 h-12 mx-auto text-primary mb-4"></i>
                        <h3 class="font-display text-xl text-foreground mb-2">100% Authentic</h3>
                        <p class="font-body text-muted-foreground">Guaranteed genuine products</p>
                    </div>
                    <div class="text-center">
                        <i data-lucide="sparkles" class="w-12 h-12 mx-auto text-primary mb-4"></i>
                        <h3 class="font-display text-xl text-foreground mb-2">Exclusive Access</h3>
                        <p class="font-body text-muted-foreground">Rare and limited editions</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
