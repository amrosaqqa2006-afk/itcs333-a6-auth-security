<?php
declare(strict_types=1);
// ITCS333 A6 — protected dashboard.
require_once __DIR__ . '/../src/session.php';
secure_session_start();

// Not logged in: go to the login page. exit stops the rest of the page being sent.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body></html>
