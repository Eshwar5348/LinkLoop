
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $skill = trim($_POST['skill'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($skill === "") {
        $error = "Please enter what you can offer.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO offers (user_id, skill, description)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $skill,
            $description
        ]);

        header("Location: my-loops.php?added=offer");
        exit;
    }
}

$pageTitle = "What I Can Give";
include __DIR__ . '/includes/header.php';
?>

<main class="auth-page">
    <section class="auth-card">

        <a href="dashboard.php" class="back-link">← Dashboard</a>

        <div class="small-brand">∞ LinkLoop</div>

        <h1>What I Can Give</h1>
        <p class="muted">
            Share something you know or can do to help another person.
        </p>

        <?php if ($error): ?>
            <div class="message error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>What can you offer?</label>
            <input type="text" name="skill"
                   placeholder="Example: Cooking, Teaching, Phone setup"
                   required>

            <label>Describe your offer</label>
            <textarea name="description"
                      placeholder="Explain how you can help..."
                      rows="4"></textarea>

            <button type="submit" class="btn btn-gold full-btn">
                Save My Offer
            </button>
        </form>

        <p class="switch-link">
            <a href="my-loops.php">View My Offers</a>
        </p>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
