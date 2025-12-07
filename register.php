<?php
$pageTitle = "Register";
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['firstName'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        $db = getDB();
        $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);

        if ($existing) {
            $error = 'Email already registered';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $db->execute(
                "INSERT INTO users (first_name, last_name, email, password, created_at) VALUES (?, ?, ?, ?, NOW())",
                [$firstName, $lastName, $email, $hashedPassword]
            );

            $success = 'Account created successfully! Please login.';
        }
    }
}
?>

<div class="pt-20 min-h-screen flex items-center justify-center py-12">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-md mx-auto">
            <div class="text-center mb-8">
                <h1 class="font-display text-4xl text-foreground mb-4">Create Account</h1>
                <p class="font-body text-muted-foreground">Join the exclusive circle</p>
            </div>

            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-500">
                <?php echo escape($error); ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-500/10 border border-green-500/20 text-green-500">
                <?php echo escape($success); ?>
                <a href="login.php" class="underline ml-2">Login now</a>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6 bg-card border border-gold/20 p-8">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-sans text-sm text-muted-foreground mb-2">First Name</label>
                        <input
                            type="text"
                            name="firstName"
                            required
                            class="w-full px-4 py-3 luxury-input"
                        />
                    </div>
                    <div>
                        <label class="block font-sans text-sm text-muted-foreground mb-2">Last Name</label>
                        <input
                            type="text"
                            name="lastName"
                            required
                            class="w-full px-4 py-3 luxury-input"
                        />
                    </div>
                </div>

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
                        minlength="8"
                        class="w-full px-4 py-3 luxury-input"
                        placeholder="••••••••"
                    />
                </div>

                <div>
                    <label class="block font-sans text-sm text-muted-foreground mb-2">Confirm Password</label>
                    <input
                        type="password"
                        name="confirmPassword"
                        required
                        minlength="8"
                        class="w-full px-4 py-3 luxury-input"
                        placeholder="••••••••"
                    />
                </div>

                <button type="submit" class="luxury-button w-full">
                    Create Account
                </button>

                <p class="text-center font-body text-sm text-muted-foreground">
                    Already have an account?
                    <a href="login.php" class="text-primary hover:underline">Sign in</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
