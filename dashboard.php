<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}
$name = htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MyWebsite | Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <a class="logo" href="#home">MyWebsite<span>.</span></a>
    <nav>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#products">Products</a>
      <a href="#contact">Contact</a>
    </nav>
    <a class="logout" href="logout.php">Logout</a>
  </header>

  <section class="hero" id="home">
    <div>
      <p class="eyebrow">LOGIN SUCCESSFUL</p>
      <h1>Welcome, <?= $name ?>!</h1>
      <p>You have logged in successfully. Your main website is now open.</p>
      <a class="cta" href="#products">Explore products →</a>
    </div>
    <div class="hero-art"><div class="art-card">✦<br><b>Good to see you!</b><small>Your website is ready.</small></div></div>
  </section>

  <section class="section" id="about">
    <p class="eyebrow">WHO WE ARE</p><h2>About Us</h2>
    <p>Welcome to MyWebsite. Replace this text with information about your website.</p>
  </section>

  <section class="section pale" id="products">
    <p class="eyebrow">WHAT WE OFFER</p><h2>Our Products</h2>
    <div class="products">
      <article><div class="product-icon">✧</div><h3>Product One</h3><p>Add your product description here.</p><b class="available">In stock</b></article>
      <article><div class="product-icon">◇</div><h3>Product Two</h3><p>Add your product description here.</p><b class="available">In stock</b></article>
      <article><div class="product-icon">○</div><h3>Product Three</h3><p>Add your product description here.</p><b class="out">Out of stock</b></article>
    </div>
  </section>

  <section class="section" id="contact"><p class="eyebrow">GET IN TOUCH</p><h2>Contact</h2><p>Email: hello@example.com</p></section>
  <footer>© 2026 MyWebsite. All rights reserved.</footer>
</body>
</html>
