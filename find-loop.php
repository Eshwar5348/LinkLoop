
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$stmt = $pdo->prepare(
    "SELECT
        n.skill,
        n.description AS need_description,
        u.name AS helper_name,
        u.area,
        o.description AS offer_description
     FROM needs n
     INNER JOIN offers o
        ON LOWER(TRIM(n.skill)) = LOWER(TRIM(o.skill))
     INNER JOIN users u
        ON u.id = o.user_id
     WHERE n.user_id = ?
       AND o.user_id != ?
     ORDER BY o.created_at DESC"
);

$stmt->execute([
    $_SESSION['user_id'],
    $_SESSION['user_id']
]);

$matches = $stmt->fetchAll();

$pageTitle = "Find My Loop";
include __DIR__ . '/includes/header.php';
?>

<main class="auth-page">
    <section class="auth-card wide-card">

        <a href="dashboard.php" class="back-link">← Dashboard</a>

        <div class="small-brand">∞ LinkLoop</div>

        <h1>Find My Loop</h1>

        <p class="muted">
            We look for community members whose offers match your needs.
        </p>

        <?php if (count($matches) > 0): ?>

            <?php foreach ($matches as $match): ?>

                <div class="match-card">
                    <h2><?= e($match['skill']) ?></h2>

                    <p>
                        <strong>Person offering help:</strong>
                        <?= e($match['helper_name']) ?>
                    </p>

                    <p>
                        <strong>Area:</strong>
                        <?= e($match['area']) ?>
                    </p>

                    <p>
                        <strong>Offer details:</strong>
                        <?= e($match['offer_description'] ?? 'Not provided') ?>
                    </p>

                    <p>
                        <strong>Your need:</strong>
                        <?= e($match['need_description'] ?? 'Not provided') ?>
                    </p>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-state">
                <h2>No matches found yet</h2>
                <p>
                    Add your needs and wait for community members
                    to add matching offers.
                </p>
                <a href="need.php" class="btn btn-gold">
                    Add a Need
                </a>
            </div>

        <?php endif; ?>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
