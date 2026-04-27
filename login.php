<?php include('server1.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | INANCE</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <div class="nav-container">
    <h1>INANCE</h1>
    <nav>
      <ul class="nav-items">
        <li><a href="index.html">Home</a></li>
        <li><a href="reg.php">Sign Up</a></li>
        <li><a href="login.php" class="active">Login</a></li>
        <li><a href="about.html">About Us</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="feedback.html">Feedback</a></li>
        <li><a href="contact.html">Contact Us</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="auth fade-in">
  <h2>Login</h2>
  <?php if(count($error) > 0): ?>
    <div style="background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;padding:10px;border-radius:5px;margin-bottom:15px;">
      <?php foreach($error as $e): ?><p style="margin:0"><?php echo htmlspecialchars($e); ?></p><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <form class="auth-form" method="post" action="login.php">
    <input type="text" name="un" placeholder="Full Name (Username)" required>
    <input type="password" name="psw1" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>
</section>

</body>
</html>