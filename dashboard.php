<?php
require "auth.php"; require_login(); require "db.php";
$totalDonors = (int)$conn->query("SELECT COUNT(*) n FROM donors")->fetch_assoc()["n"];
$totalUnits = (int)$conn->query("SELECT COALESCE(SUM(units),0) n FROM blood_stock")->fetch_assoc()["n"];
$groups = (int)$conn->query("SELECT COUNT(*) n FROM blood_stock")->fetch_assoc()["n"];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head><body>
<nav class="navbar"><a class="brand" href="index.php">❤ LifeDrop</a><div class="navlinks"><a href="dashboard.php">Dashboard</a><a href="donors.php">Donors</a><a href="search.php">Search</a><a href="stock.php">Stock</a><a href="logout.php">Logout</a></div></nav>
<main class="page"><span class="eyebrow">ADMIN PANEL</span><h1>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?> 👋</h1><p class="muted">Here is your blood bank overview.</p>
<div class="stats"><div class="glass stat"><span>Total Donors</span><strong><?php echo $totalDonors; ?></strong></div><div class="glass stat"><span>Available Units</span><strong><?php echo $totalUnits; ?></strong></div><div class="glass stat"><span>Blood Groups</span><strong><?php echo $groups; ?></strong></div></div>
<div class="cards dashboard-cards"><a class="feature glass" href="register_donor.php"><h3>＋ Add Donor</h3><p>Register a new donor.</p></a><a class="feature glass" href="donors.php"><h3>♙ View Donors</h3><p>See all donor records.</p></a><a class="feature glass" href="stock.php"><h3>▦ Manage Stock</h3><p>Update blood unit counts.</p></a></div></main></body></html>
