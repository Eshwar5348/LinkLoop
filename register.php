
<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$name = "";
$email = "";
$area = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $area = trim($_POST['area'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === "" || $email === "" || $area === "" ||
        $password === "" || $confirm === "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        try {
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );
            $check->execute([$email]);

            if ($check->fetch()) {
                $error = "This email is already registered. Please sign in.";
            } else {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $insert = $pdo->prepare(
                    "INSERT INTO users (name, email, password, area)
                     VALUES (?, ?, ?, ?)"
                );

                $insert->execute([
                    $name,
                    $email,
                    $hashedPassword,
                    $area
                ]);

                session_regenerate_id(true);

                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;

                header("Location: dashboard.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Registration could not be completed. Please try again.";
        }
    }
}

$pageTitle = "Create Account";
include __DIR__ . '/includes/header.php';
?>

<main class="auth-page">
    <section class="auth-card">

        <a href="index.php" class="back-link">← Back to Home</a>

        <div class="small-brand">∞ LinkLoop</div>

        <h1>Create Account</h1>
        <p class="muted">Create your account to get started.</p>

        <?php if ($error): ?>
            <div class="message error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>Full Name</label>
            <input type="text" name="name"
                   placeholder="Enter your full name"
                   value="<?= e($name) ?>" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email"
                   value="<?= e($email) ?>" required>

            <label>Your Area</label>
            <input type="text" name="area"
                   placeholder="Enter your area"
                   value="<?= e($area) ?>" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Create a password"
                   minlength="8" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password"
                   placeholder="Enter password again"
                   minlength="8" required>

            <button type="submit" class="btn btn-gold full-btn">
                Create My Account
            </button>
        </form>

        <p class="switch-link">
            Already have an account?
            <a href="login.php">Sign In</a>
        </p>

    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
