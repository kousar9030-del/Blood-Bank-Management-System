<?php
session_start();
require "db.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: dashboard.php"); exit;
    } else { $error = "Invalid username or password."; }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-bg"><nav class="navbar"><a class="brand" href="index.php">❤ LifeDrop</a><div class="navlinks"><a href="index.php">Home</a></div></nav>
<div class="auth-wrap"><form class="glass form-card" method="post"><span class="eyebrow">ADMIN ACCESS</span><h1>Welcome back</h1><p class="muted">Sign in to manage donors and blood stock.</p>
<?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<label>Username</label><input name="username" required autocomplete="username" placeholder="Enter username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Enter password">
<button class="btn full" type="submit">Login</button><p class="small muted">Demo: admin / Admin@123</p></form></div></body></html>
