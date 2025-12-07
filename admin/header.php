<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Admin Panel | The Aroma Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#D4AF37',
                        'gold': '#D4AF37',
                        'foreground': '#F5F5DC',
                        'background': '#0A0A0A',
                        'card': '#1A1A1A',
                        'muted-foreground': '#A0A0A0',
                        'destructive': '#DC2626'
                    },
                    fontFamily: {
                        'display': ['Playfair Display', 'serif'],
                        'body': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #0A0A0A;
            color: #F5F5DC;
        }
        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 250px;
            background: #1A1A1A;
            border-right: 1px solid rgba(212, 175, 55, 0.2);
            overflow-y: auto;
        }
        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #A0A0A0;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .admin-nav-link:hover {
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
        }
        .admin-nav-link.active {
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
            border-left-color: #D4AF37;
        }
    </style>
</head>
<body>
    <div class="admin-sidebar">
        <div class="p-6 border-b border-gold/20">
            <a href="../index.php" class="flex items-center gap-3">
                <img src="../assets/images/logo.jpg" alt="The Aroma Studio" class="h-12 w-12 object-contain">
                <div>
                    <h1 class="font-display text-xl text-primary">Admin Panel</h1>
                    <p class="text-xs text-muted-foreground">The Aroma Studio</p>
                </div>
            </a>
        </div>

        <nav class="py-4">
            <a href="dashboard.php" class="admin-nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                Dashboard
            </a>
            <a href="products.php" class="admin-nav-link <?php echo $currentPage === 'products.php' ? 'active' : ''; ?>">
                <i data-lucide="package" class="w-5 h-5 mr-3"></i>
                Products
            </a>
            <a href="orders.php" class="admin-nav-link <?php echo $currentPage === 'orders.php' ? 'active' : ''; ?>">
                <i data-lucide="shopping-cart" class="w-5 h-5 mr-3"></i>
                Orders
            </a>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gold/20">
            <div class="mb-3">
                <p class="text-sm font-body text-foreground"><?php echo escape($_SESSION['user_name']); ?></p>
                <p class="text-xs text-muted-foreground"><?php echo escape($_SESSION['user_email']); ?></p>
            </div>
            <a href="../index.php" class="block w-full px-4 py-2 text-center text-sm bg-card border border-gold/20 text-foreground hover:bg-gold/10 transition-colors mb-2">
                <i data-lucide="home" class="inline w-4 h-4 mr-2"></i>
                View Site
            </a>
            <a href="../logout.php" class="block w-full px-4 py-2 text-center text-sm bg-destructive/10 border border-destructive/20 text-destructive hover:bg-destructive/20 transition-colors">
                <i data-lucide="log-out" class="inline w-4 h-4 mr-2"></i>
                Logout
            </a>
        </div>
    </div>

    <div class="admin-main">
