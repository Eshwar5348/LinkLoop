
<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$pageTitle = "Get Started";
include __DIR__ . '/includes/header.php';
?>

<main class="welcome-page">
    <section class="welcome-container">

        <div class="text-logo">∞ LinkLoop</div>

        <h1 class="get-started">GET STARTED</h1>

        <p class="welcome-subtitle">
            Everyone needs something. Everyone can give something.
        </p>

        <div class="welcome-buttons">
            <a href="register.php" class="btn btn-gold">
                Create Account
            </a>

            <a href="login.php" class="btn btn-outline">
                Sign In
            </a>
        </div>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
