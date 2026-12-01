
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$userId = $_SESSION['user_id'];

$offerStmt = $pdo->prepare(
    "SELECT * FROM offers WHERE user_id = ? ORDER BY created_at DESC"
);
$offerStmt->execute([$userId]);
$offers = $offerStmt->fetchAll();

$needStmt = $pdo->prepare(
    "SELECT * FROM needs WHERE user_id = ? ORDER BY created_at DESC"
);
$needStmt->execute([$userId]);
$needs = $needStmt->fetchAll();

$pageTitle = "My Loops";
include __DIR__ . '/includes/header.php';
?>

<main class="auth-page">
    <section class="auth-card wide-card">

        <a href="dashboard.php" class="back-link">← Dashboard</a>

        <div class="small-brand">∞ LinkLoop</div>

        <h1>My Loops</h1>

        <p class="muted">
            Here you can see everything you have shared with LinkLoop.
        </p>

        <?php if (isset($_GET['added'])): ?>
            <div class="message success">
                Your <?= e($_GET['added'] === 'offer' ? 'offer' : 'need') ?>
                has been saved successfully!
            </div>
        <?php endif; ?>

        <h2 class="section-heading">My Offers</h2>

        <?php if ($offers): ?>

            <?php foreach ($offers as $offer): ?>
                <div class="match-card">
                    <h3><?= e($offer['skill']) ?></h3>
                    <p><?= e($offer['description'] ?? '') ?></p>
                    <small><?= e($offer['created_at']) ?></small>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <p class="empty-text">You have not added any offers yet.</p>
        <?php endif; ?>

        <a href="offer.php" class="btn btn-gold full-btn">
            + Add an Offer
        </a>

        <h2 class="section-heading">My Needs</h2>

        <?php if ($needs): ?>

            <?php foreach ($needs as $need): ?>
                <div class="match-card">
                    <h3><?= e($need['skill']) ?></h3>
                    <p><?= e($need['description'] ?? '') ?></p>
                    <small><?= e($need['created_at']) ?></small>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <p class="empty-text">You have not added any needs yet.</p>
        <?php endif; ?>

        <a href="need.php" class="btn btn-gold full-btn">
            + Add a Need
        </a>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
