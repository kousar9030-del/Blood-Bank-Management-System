<?php
require "auth.php"; require_login(); require "db.php"; $message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){ $group=$_POST["blood_group"]??""; $units=max(0,(int)($_POST["units"]??0)); $stmt=$conn->prepare("UPDATE blood_stock SET units=? WHERE blood_group=?"); $stmt->bind_param("is",$units,$group); if($stmt->execute()) $message="Stock updated."; }
$result=$conn->query("SELECT * FROM blood_stock ORDER BY FIELD(blood_group,'A+','A-','B+','B-','AB+','AB-','O+','O-')");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Stock Management</title><link rel="stylesheet" href="style.css"></head><body>
<nav class="navbar"><a class="brand" href="index.php">❤ LifeDrop</a><div class="navlinks"><a href="dashboard.php">Dashboard</a><a href="donors.php">Donors</a><a href="logout.php">Logout</a></div></nav>
<main class="page"><span class="eyebrow">ADMIN PANEL</span><h1>Blood Stock Management</h1><?php if($message): ?><div class="success"><?php echo $message; ?></div><?php endif; ?>
<div class="stock-grid"><?php while($r=$result->fetch_assoc()): ?><form class="glass stock-card" method="post"><span class="blood-tag"><?php echo htmlspecialchars($r["blood_group"]); ?></span><strong><?php echo (int)$r["units"]; ?> <small>units</small></strong><input type="hidden" name="blood_group" value="<?php echo htmlspecialchars($r["blood_group"]); ?>"><label>Update units</label><input type="number" name="units" min="0" value="<?php echo (int)$r["units"]; ?>" required><button class="btn full" type="submit">Save</button></form><?php endwhile; ?></div>
<p class="small muted">Stock numbers are manually entered by the administrator. Update them only from verified inventory records.</p></main></body></html>
