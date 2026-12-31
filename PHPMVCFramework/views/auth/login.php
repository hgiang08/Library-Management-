<?php
// Paste your old login handling code here, if any
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <h1>Login</h1>

        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username or email</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Login</button>
        </form>

        <div class="auth-links">
            <div>Don't have an account?? <a href="register.php">Regsiter</a></div>
        </div>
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
