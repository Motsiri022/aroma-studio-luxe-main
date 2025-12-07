<?php
$pageTitle = "Login";
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = getDB();
    $user = $db->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['is_admin'] = $user['is_admin'];

        redirect('profile.php');
    } else {
        $error = 'Invalid email or password';
    }
}
?>

<div class="pt-20 min-h-screen flex items-center justify-center py-12">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-md mx-auto">
            <div class="text-center mb-8">
                <h1 class="font-display text-4xl text-foreground mb-4">Welcome Back</h1>
                <p class="font-body text-muted-foreground">Sign in to your account</p>
            </div>

            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-500">
                <?php echo escape($error); ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6 bg-card border border-gold/20 p-8">
                <div>
                    <label class="block font-sans text-sm text-muted-foreground mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full px-4 py-3 luxury-input"
                        placeholder="your@email.com"
                    />
                </div>

                <div>
                    <label class="block font-sans text-sm text-muted-foreground mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 luxury-input"
                        placeholder="••••••••"
                    />
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="accent-primary">
                        <span class="font-body text-sm text-muted-foreground">Remember me</span>
                    </label>
                    <a href="reset-password.php" class="font-body text-sm text-primary hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="luxury-button w-full">
                    Sign In
                </button>

                <p class="text-center font-body text-sm text-muted-foreground">
                    Don't have an account?
                    <a href="register.php" class="text-primary hover:underline">Create one</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
