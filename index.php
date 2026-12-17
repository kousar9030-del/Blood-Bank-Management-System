<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeDrop | Blood Bank</title><link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar"><a class="brand" href="index.php">❤ LifeDrop</a>
<div class="navlinks"><a href="#features">Features</a><a href="search.php">Find Blood</a>
<?php if (!empty($_SESSION["user_id"])): ?><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a>
<?php else: ?><a href="login.php">Admin Login</a><?php endif; ?></div></nav>
<main>
<section class="hero glass">
<div><span class="eyebrow">GIVE BLOOD · SAVE LIVES</span>
<h1>Every drop can<br><span>make a difference.</span></h1>
<p>A simple blood bank management system to register donors, search blood groups and manage available stock.</p>
<div class="actions"><a class="btn" href="register_donor.php">Become a Donor</a><a class="btn secondary" href="search.php">Search Blood</a></div></div>
<div class="blood-art"><div class="drop">❤</div><p>Donate blood.<br>Share life.</p></div>
</section>
<section id="features" class="section"><div class="section-heading"><span class="eyebrow">WHAT YOU CAN DO</span><h2>Our key features</h2></div>
<div class="cards">
<a class="feature glass" href="register_donor.php"><div class="feature-icon">＋</div><h3>Donor Registration</h3><p>Add donor details and blood group information securely.</p></a>
<a class="feature glass" href="search.php"><div class="feature-icon">⌕</div><h3>Blood Group Search</h3><p>Find registered donors by blood group and city.</p></a>
<a class="feature glass" href="login.php"><div class="feature-icon">▦</div><h3>Stock Management</h3><p>Admin can update and monitor available blood units.</p></a>
</div></section>
<section class="cta glass"><h2>Be someone's reason to smile.</h2><p>Register as a donor and help your community.</p><a class="btn" href="register_donor.php">Register Now</a></section>
</main><footer>© <?php echo date("Y"); ?> LifeDrop Blood Bank Management · Academic project</footer>
</body></html>
