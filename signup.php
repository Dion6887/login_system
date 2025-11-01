<?php
session_start();
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // extract first name automatically
    $parts = explode(" ", $fullname);
    $first_name = $parts[0];

    // encrypt password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // insert into database
    $sql = "INSERT INTO users (fullname, first_name, username, email, password)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $fullname, $first_name, $username, $email, $hashed_password);

    if ($stmt->execute()) {
        $message = "Signup successful! <a href='login.php'>Login here</a>";
    } else {
        $message = "Error: " . $conn->error;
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
  <title>Sign Up | CC HOLDINGS</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="dark-mode">
  <div class="auth-container">
    <div class="auth-card">
      <h2>Create Account</h2>
      <p class="subtitle">Join CC HOLDINGS</p>

      <?php if ($message != ""): ?>
        <div class="message"><?= $message ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="input-group">
          <label>Full Name</label>
          <input type="text" name="fullname" required />
        </div>
        <div class="input-group">
          <label>Username</label>
          <input type="text" name="username" required />
        </div>
        <div class="input-group">
          <label>Email</label>
          <input type="email" name="email" required />
        </div>
        <div class="input-group">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>

        <button type="submit" class="btn-primary">Sign Up</button>

        <div class="google-btn">
          <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo" />
          <span>Sign up with Google</span>
        </div>

        <p class="switch-link">
          Already have an account? <a href="login.php">Login</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>
