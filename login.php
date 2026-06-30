<?php
/*
Full Name: Rahaf AlAstal
University ID: 20230929
*/

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$errors = [];
$email = '';

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = required_fields($_POST, ['email' => 'Email', 'password' => 'Password']);

    if (!$errors && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['full_name'];
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '.');
            redirect('dashboard.php');
        }
        $errors[] = 'Invalid email or password.';
    }
}

$pageTitle = 'Login - ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="form-page narrow">
    <div class="section-title center">
        <p class="badge">Secure Access</p>
        <h1>Login</h1>
        <p>Use the default account after importing the SQL database.</p>
    </div>
    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" class="form-card">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($email ?: 'admin@university.edu') ?>" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Default: admin123" required>

        <button type="submit" class="btn primary full">Login</button>
        <p class="hint">Default login: admin@university.edu / admin123</p>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
