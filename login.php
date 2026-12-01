
<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === "" || $password === "") {
        $error = "Please enter your email and password.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, name, email, password
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect email or password.";
        }
    }
}

$pageTitle = "Sign In";
include __DIR__ . '/includes/header.php';
?>

<main class="auth-page">
    <section class="auth-card">

        <a href="index.php" class="back-link">← Back to Home</a>

        <div class="small-brand">∞ LinkLoop</div>

        <h1>Welcome Back</h1>
        <p class="muted">Sign in to continue your journey.</p>

        <?php if ($error): ?>
            <div class="message error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your registered email"
                   value="<?= e($email) ?>" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter your password"
                   required>

            <button type="submit" class="btn btn-gold full-btn">
                Sign In
            </button>
        </form>

        <p class="switch-link">
            New to LinkLoop?
            <a href="register.php">Create Account</a>
        </p>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
