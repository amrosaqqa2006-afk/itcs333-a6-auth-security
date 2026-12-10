<?php
declare(strict_types=1);
// ITCS333 A6 — registration page.
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
secure_session_start();

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Accept text values only (a request could send an array instead).
    $token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!csrf_validate($token)) {
        http_response_code(403);
        $error = 'Invalid or expired form. Please try again.';
    } elseif ($username === '' || $password === '') {
        http_response_code(422);
        $error = 'Username and password are required.';
    } elseif (strlen($username) > 50) {
        http_response_code(422);
        $error = 'Username must be 50 characters or fewer.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        // bcrypt ignores everything after 72 bytes, so longer passwords are refused.
        http_response_code(422);
        $error = 'Password must be between 8 and 72 characters.';
    } elseif (!user_create($username, $password)) { // user_create() hashes the password
        http_response_code(409);
        $error = 'That username is already taken.';
    } else {
        header('Location: login.php?registered=1', true, 302);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
<?php if ($error !== ''): ?>
  <p role="alert"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Username <input name="username" maxlength="50" value="<?= htmlspecialchars($username) ?>" required></label><br>
    <label>Password <input type="password" name="password" minlength="8" maxlength="72" required></label><br>
    <button type="submit">Register</button>
  </form>
  <p>Already registered? <a href="login.php">Login</a></p>
</body></html>
