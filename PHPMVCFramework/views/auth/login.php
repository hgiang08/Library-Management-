<?php
// Paste your old login handling code here, if any
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in</title>
<style><?php readfile(__DIR__ . '/auth.css'); ?></style>
</head>
<body>
<main class="page">
  <section class="left">
    <div class="brand">
      <div class="logo">L</div>
      <strong>Library Management System</strong>
    </div>
    <h1>Manage books, borrowing &amp; returns, and track overdue items accurately.</h1>
  </section>

  <section class="right">
    <div class="card">
      <h2>Log in</h2>
      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post">
        <label for="username">Username</label>
        <input id="username" name="username" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Log in</button>
      </form>

      <p class="register">Don’t have an account? <a href="register.php">Sign up</a></p>
    </div>
  </section>
</main>
</body>
</html>
