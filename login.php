<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // password_verify() checks the plain-text password against the
    // bcrypt hash stored in the DB - the password itself is never
    // compared or stored as plain text.
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['userId'] = (int) $user['userId'];
        $_SESSION['fullName'] = $user['fullName'];

        if ($user['isDoctor']) {
            $_SESSION['role'] = 'doctor';
        } elseif ($user['isStaff']) {
            $_SESSION['role'] = 'staff';
        } else {
            $_SESSION['role'] = 'patient';
        }

        header('Location: home.php');
        exit;
    }

    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Hospital System</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 80px auto; }
        input { display: block; width: 100%; padding: 8px; margin-bottom: 12px; box-sizing: border-box; }
        .error { color: #b00020; }
        .hint { color: #666; font-size: 13px; margin-top: 20px; }
    </style>
</head>
<body>
<h1>Hospital System - Login</h1>

<?php if ($error): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <input type="submit" value="Log In">
</form>

<p class="hint">
    Demo accounts (see schema.sql / README): any seeded email address,
    password for all of them is <strong>password123</strong>.
</p>
</body>
</html>
