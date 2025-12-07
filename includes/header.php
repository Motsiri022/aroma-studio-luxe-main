<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$cartItemCount = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? escape($pageTitle) . ' | ' . SITE_NAME : SITE_NAME . ' | Luxury Fragrances'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? escape($pageDescription) : 'Discover exclusive luxury fragrances at The Aroma Studio. Curated collection of the world\'s finest perfumes. Not for the masses.'; ?>">
    <meta name="author" content="The Aroma Studio">
    <meta name="keywords" content="luxury perfume, fragrance, oud, Arabian perfume, niche fragrance, South Africa">

    <meta property="og:title" content="<?php echo SITE_NAME; ?> | Luxury Fragrances">
    <meta property="og:description" content="Discover exclusive luxury fragrances. Not for the masses.">
    <meta property="og:type" content="website">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(0 0% 4%)',
                        foreground: 'hsl(40 30% 92%)',
                        card: 'hsl(0 0% 7%)',
                        primary: 'hsl(43 74% 49%)',
                        'primary-foreground': 'hsl(0 0% 4%)',
                        secondary: 'hsl(0 0% 12%)',
                        muted: 'hsl(0 0% 15%)',
                        'muted-foreground': 'hsl(40 10% 60%)',
                        border: 'hsl(43 30% 20%)',
                        input: 'hsl(0 0% 15%)',
                        gold: 'hsl(43 74% 49%)',
                        champagne: 'hsl(40 40% 75%)',
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        body: ['Montserrat', 'sans-serif'],
                        sans: ['Cormorant Garamond', 'serif'],
                    },
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background text-foreground font-body antialiased">
    <?php include 'includes/navbar.php'; ?>
