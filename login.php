
<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';

    // Retrieve user information using the actual database columns
    $sql = "SELECT
                id,
                full_name,
                full_name AS first_name,
                '' AS last_name,
                email,
                password,
                role
            FROM users
            WHERE email = ? AND is_active = 1";

    $q = db()->prepare($sql);
    $q->execute([$email]);

    $u = $q->fetch();

    // Verify the password
    if ($u && password_verify($pass, $u['password'])) {

        session_regenerate_id(true);

        unset($u['password']);

        $_SESSION['user'] = $u;

        redirect('dashboard.php');

    } else {

        $error = 'Incorrect email or password.';
    }
}

$pageTitle = 'Sign in';

require __DIR__ . '/includes/header.php';

?>

<section class="auth">

    <div>
        <small class="eyebrow">WELCOME TO CAREPOINT</small>

        <h1>Healthcare management, made simpler.</h1>

        <p>
            Sign in to manage appointments, patient information,
            and hospital activities.
        </p>
    </div>

    <form class="panel" method="post">

        <h2>Sign in</h2>

        <p class="muted">Enter your account details.</p>

        <?= csrf_field() ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <label>
            Email address
            <input
                type="email"
                name="email"
                required
                autocomplete="email"
            >
        </label>

        <label>
            Password
            <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
            >
        </label>

        <button class="btn" type="submit">
            Sign in
        </button>

        <p class="note">
            New patient?
            <a href="register.php">Create an account</a>
        </p>

    </form>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
