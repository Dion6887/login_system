<?php
session_start();
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['username'] = $user['username'];
            header("Location: home.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "User not found.";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | CC HOLDINGS</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="dark-mode">
  <div class="auth-container">
    <div class="auth-card">
      <h2>Welcome Back</h2>
      <p class="subtitle">Login to CC HOLDINGS</p>

      <?php if ($message != ""): ?>
        <div class="message"><?= $message ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="input-group">
          <label>Username</label>
          <input type="text" name="username" required />
        </div>

        <div class="input-group">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>

        <button type="submit" class="btn-primary">Login</button>

        <div class="google-btn">
          <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo" />
          <span>Sign in with Google</span>
        </div>

        <p class="switch-link">
          Don’t have an account? <a href="signup.php">Sign up</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>
