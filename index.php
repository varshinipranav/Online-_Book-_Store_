<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | MyWebsite</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
  <main class="login-card">
    <div class="brand">MW</div>
    <p class="eyebrow">WELCOME BACK</p>
    <h1>Login to your website</h1>
    <p class="muted">Enter your email and password to continue.</p>

    <?php if ($error): ?>
      <div class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <label for="email">Email address</label>
      <input id="email" type="email" name="email" placeholder="Enter email"
             autocomplete="username" required>
      <label for="password">Password</label>
      <input id="password" type="password" name="password" placeholder="Enter password"
             autocomplete="current-password" required>
      <button type="submit">Login <span>→</span></button>
    </form>

    <div class="demo">
      <strong>Demo login details</strong>
      <span>Email: admin@gmail.com</span>
      <span>Password: 12345</span>
    </div>
  </main>
</body>
</html>
