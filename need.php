
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $skill = trim($_POST['skill'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($skill === "") {
        $error = "Please enter what help you need.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO needs (user_id, skill, description)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $skill,
            $description
        ]);

        header("Location: my-loops.php?added=need");
        exit;
    }
}

$pageTitle = "What I Need";
include __DIR__ . '/includes/header.php';
?>

<main class="auth-page">
    <section class="auth-card">

        <a href="dashboard.php" class="back-link">← Dashboard</a>

        <div class="small-brand">∞ LinkLoop</div>

        <h1>What I Need</h1>
        <p class="muted">
            Tell us what kind of help you are looking for.
        </p>

        <?php if ($error): ?>
            <div class="message error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>What help do you need?</label>
            <input type="text" name="skill"
                   placeholder="Example: Stitching, Food, Computer help"
                   required>

            <label>Describe what you need</label>
            <textarea name="description"
                      placeholder="Explain what help you are looking for..."
                      rows="4"></textarea>

            <button type="submit" class="btn btn-gold full-btn">
                Save My Need
            </button>
        </form>

        <p class="switch-link">
            <a href="my-loops.php">View My Needs</a>
        </p>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
