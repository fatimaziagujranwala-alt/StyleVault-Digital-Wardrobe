
<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $st->execute([$email]);
    $u = $st->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];

        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = 'Email or password is incorrect.';
    }
}

$page_title = 'Log in';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-shell">

    <!-- LEFT SIDE: IMAGE -->
    <section class="auth-visual">

        <div class="auth-brand">
            STYLEVAULT
        </div>

        <div class="auth-message">
            <img
                src="/StyleVault_Digital_Wardrobe/assets/images/937648966_1714845027016014_2188021427884629669_n.webp"
                alt="StyleVault wardrobe collection"
                class="login-wardrobe-image"
            >
        </div>

        <div class="auth-foot">
            YOUR STYLE. YOUR STORY.
        </div>

    </section>

    <!-- RIGHT SIDE: LOGIN FORM -->
    <section class="auth-form-wrap">

        <form method="post" class="auth-form">

            <span class="eyebrow">WELCOME BACK</span>

            <h2>Your style,<br>your space.</h2>

            <p class="muted">
                Sign in to organise your wardrobe and create looks that feel like you.
            </p>

            <?php if ($error): ?>
                <div class="alert error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <label for="email">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                placeholder="Enter your email"
                autocomplete="email"
                required
            >

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >

            <button type="submit" class="btn primary full">
                Log in to your wardrobe
            </button>

            <p class="auth-switch">
                New to StyleVault?
                <a href="signup.php">Create an account</a>
            </p>

        </form>

    </section>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
