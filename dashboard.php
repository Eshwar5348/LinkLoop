
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = "Dashboard";
include __DIR__ . '/includes/header.php';
?>

<main class="dashboard-page">

    <header class="dashboard-header">
        <a href="dashboard.php" class="small-brand">∞ LinkLoop</a>

        <form action="logout.php" method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">
            <button type="submit" class="logout-btn">Sign Out</button>
        </form>
    </header>

    <section class="dashboard-content">

        <p class="gold-label">YOUR COMMUNITY STARTS HERE</p>

        <h1>Welcome, <?= e($_SESSION['user_name'] ?? 'Member') ?>!</h1>

        <p class="muted">What would you like to do today?</p>

        <div class="dashboard-grid">

            <a href="offer.php" class="dashboard-card">
                <span class="card-icon">✦</span>
                <h2>What I Can Give</h2>
                <p>Share your skills and help someone.</p>
                <span class="card-link">Add an Offer →</span>
            </a>

            <a href="need.php" class="dashboard-card">
                <span class="card-icon">♡</span>
                <h2>What I Need</h2>
                <p>Tell the community what help you need.</p>
                <span class="card-link">Add a Need →</span>
            </a>

            <a href="find-loop.php" class="dashboard-card">
                <span class="card-icon">∞</span>
                <h2>Find My Loop</h2>
                <p>Discover people whose offers may match your needs.</p>
                <span class="card-link">Find a Loop →</span>
            </a>

            <a href="my-loops.php" class="dashboard-card">
                <span class="card-icon">◎</span>
                <h2>My Loops</h2>
                <p>View your saved offers and needs.</p>
                <span class="card-link">View My Loops →</span>
            </a>

        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
