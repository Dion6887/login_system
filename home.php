<?php
session_start();
if (!isset($_SESSION['first_name'])) {
    header("Location: login.php");
    exit();
}
$first_name = $_SESSION['first_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | CC HOLDINGS</title>
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>
<body class="dark-mode">
  <nav class="navbar">
    <div class="logo">CC HOLDINGS</div>
    <div class="nav-actions">
      <button id="theme-toggle" class="theme-btn">🌙</button>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </nav>

  <main class="home-container">
    <div class="welcome-card">
      <h1>Welcome, <?= htmlspecialchars($first_name) ?> 👋</h1>
      <p>Here’s your activity summary.</p>
    </div>
  </main>
</body>
</html>
