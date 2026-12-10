<?php
declare(strict_types=1);
// ITCS333 A6 — login page.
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
    } else {
        $user = user_find($username);

        if ($user !== null && password_verify($password, $user['password_hash'])) {
            // New session id after login: prevents session fixation.
            session_regenerate_id(true);
            unset($_SESSION['csrf_token']); // the logged-in session gets a new token
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: dashboard.php', true, 302);
            exit;
        }

        // Same message in both cases, so it does not reveal which usernames exist.
        http_response_code(401);
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
<?php if ($error !== ''): ?>
  <p role="alert"><?= htmlspecialchars($error) ?></p>
<?php elseif (isset($_GET['registered'])): ?>
  <p role="status">Account created. You can log in now.</p>
<?php endif; ?>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Username <input name="username" value="<?= htmlspecialchars($username) ?>" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
  <p>No account? <a href="register.php">Register</a></p>
</body></html>
