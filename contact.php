<?php
$pageTitle = "Contact Us";
$pageDescription = "Get in touch with The Aroma Studio.";
include 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    // In a real application, you would save this to database or send email
    $success = 'Thank you for contacting us. We will get back to you soon.';
}
?>

<div class="pt-20">
    <!-- Hero -->
    <section class="py-20 bg-card border-b border-gold/10">
        <div class="container mx-auto px-4 lg:px-8 text-center">
            <p class="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
                Get In Touch
            </p>
            <h1 class="font-display text-5xl md:text-6xl text-foreground mb-6">
                Contact Us
            </h1>
            <p class="font-body text-lg text-muted-foreground max-w-2xl mx-auto">
                Have a question? We'd love to hear from you.
            </p>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div class="space-y-8">
                    <div>
                        <h2 class="font-display text-3xl text-foreground mb-6">Get In Touch</h2>
                        <p class="font-body text-muted-foreground mb-8">
                            Whether you have a question about products, pricing, or anything else, our team is ready to answer all your questions.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <i data-lucide="map-pin" class="text-primary mt-1 w-6 h-6"></i>
                            <div>
                                <h3 class="font-display text-lg text-foreground mb-2">Address</h3>
                                <p class="font-body text-muted-foreground">
                                    123 Luxury Lane, Sandton<br />
                                    Johannesburg, South Africa
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <i data-lucide="phone" class="text-primary mt-1 w-6 h-6"></i>
                            <div>
                                <h3 class="font-display text-lg text-foreground mb-2">Phone</h3>
                                <a href="tel:<?php echo SITE_PHONE; ?>" class="font-body text-muted-foreground hover:text-primary transition-colors">
                                    <?php echo SITE_PHONE; ?>
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <i data-lucide="mail" class="text-primary mt-1 w-6 h-6"></i>
                            <div>
                                <h3 class="font-display text-lg text-foreground mb-2">Email</h3>
                                <a href="mailto:<?php echo SITE_EMAIL; ?>" class="font-body text-muted-foreground hover:text-primary transition-colors">
                                    <?php echo SITE_EMAIL; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-card border border-gold/20 p-8">
                    <h3 class="font-display text-2xl text-foreground mb-6">Send us a message</h3>

                    <?php if ($success): ?>
                    <div class="mb-6 p-4 bg-green-500/10 border border-green-500/20 text-green-500">
                        <?php echo escape($success); ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div>
                            <input
                                type="text"
                                name="name"
                                required
                                placeholder="Your Name"
                                class="w-full px-4 py-3 luxury-input"
                            />
                        </div>

                        <div>
                            <input
                                type="email"
                                name="email"
                                required
                                placeholder="Your Email"
                                class="w-full px-4 py-3 luxury-input"
                            />
                        </div>

                        <div>
                            <input
                                type="text"
                                name="subject"
                                required
                                placeholder="Subject"
                                class="w-full px-4 py-3 luxury-input"
                            />
                        </div>

                        <div>
                            <textarea
                                name="message"
                                required
                                rows="6"
                                placeholder="Your Message"
                                class="w-full px-4 py-3 luxury-input"
                            ></textarea>
                        </div>

                        <button type="submit" class="luxury-button w-full">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
