<?php
// Paste your old login handling code here, if any
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign up</title>
<link rel="stylesheet" href="auth.css">
</head>
<body>
<main class="page">
  <section class="left">
    <div class="brand">
      <div class="logo">L</div>
      <strong>Library Management System</strong>
    </div>
    <h1>Manage books, borrowing & returns, and track overdue items accurately.</h1>
  </section>

  <section class="right">
    <div class="card"> 
      <h2>Sign up</h2>
      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post">
        <label for="full_name">Full name</label>
        <input id="full_name" name="full_name" autocomplete="name" required>

        <label for="username">Username</label>
        <input id="username" name="username" autocomplete="username" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" autocomplete="email" required>

        <label for="phone">Phone number</label>
        <input id="phone" type="tel" name="phone" autocomplete="tel" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" autocomplete="new-password" required>

        <label for="confirm_password">Confirm password</label>
        <input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" required>

        <button type="submit">Sign up</button>
      </form>

      <p class="register">Already have an account? <a href="login.php">Log in</a></p>
    </div>
  </section>
</main>
</body>
</html>
