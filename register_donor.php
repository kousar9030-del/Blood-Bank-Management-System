
<?php
require "db.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["full_name"] ?? "");
    $age = (int)($_POST["age"] ?? 0);
    $gender = $_POST["gender"] ?? "";
    $blood = $_POST["blood_group"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $city = trim($_POST["city"] ?? "");

    $validGroups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];

    if (
        $name === "" ||
        $age < 18 ||
        $age > 65 ||
        !in_array($blood, $validGroups, true) ||
        $phone === "" ||
        $city === ""
    ) {
        $error = "Please enter valid details. Donor age must be between 18 and 65.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO donors
            (name, age, gender, blood_group, phone, email, address)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sisssss",
            $name,
            $age,
            $gender,
            $blood,
            $phone,
            $email,
            $city
        );

        if ($stmt->execute()) {
            $message = "Donor registered successfully!";
        } else {
            $error = "Unable to register donor.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Blood Bank - Donor Registration</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    background:
        radial-gradient(circle at top left, #ffb6b6, transparent 35%),
        linear-gradient(135deg, #450b22, #8e183e, #c43d60);
    color: white;
}

/* NAVBAR */

.navbar {
    width: 100%;
    padding: 20px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.brand {
    font-size: 25px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

.navlinks {
    display: flex;
    gap: 25px;
}

.navlinks a {
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.navlinks a:hover {
    color: #ffb5c8;
}

/* FORM CONTAINER */

.page {
    width: 100%;
    padding: 55px 20px;
    display: flex;
    justify-content: center;
}

.form-card {
    width: 100%;
    max-width: 750px;
    padding: 40px;
    background: rgba(255,255,255,0.13);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 22px;
    backdrop-filter: blur(20px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
}

.eyebrow {
    color: #ffd3df;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 3px;
}

h1 {
    font-size: 34px;
    margin: 12px 0;
}

.subtitle {
    color: #f9dce5;
    margin-bottom: 30px;
}

/* FORM GRID */

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.form-grid div {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 9px;
    font-size: 14px;
    font-weight: 600;
}

input, select {
    width: 100%;
    padding: 14px;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 10px;
    outline: none;
    background: rgba(255,255,255,0.92);
    color: #381322;
    font-size: 15px;
}

input:focus, select:focus {
    border: 2px solid #ff9eb9;
    box-shadow: 0 0 10px rgba(255,158,185,0.5);
}

/* BUTTON */

.btn {
    width: 100%;
    padding: 15px;
    margin-top: 28px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #ff6389, #ff9aaf);
    color: #4c1028;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* ALERT MESSAGES */

.success {
    padding: 14px;
    background: rgba(25,180,100,0.25);
    border: 1px solid #8fffc2;
    border-radius: 10px;
    margin-bottom: 20px;
    color: white;
}

.alert {
    padding: 14px;
    background: rgba(255,50,50,0.25);
    border: 1px solid #ffaaaa;
    border-radius: 10px;
    margin-bottom: 20px;
    color: white;
}

/* FOOTER */

.footer {
    text-align: center;
    padding: 20px;
    color: #f5cfdb;
    font-size: 13px;
}

/* MOBILE RESPONSIVE */

@media(max-width:600px) {

    .navbar {
        padding: 18px;
        flex-direction: column;
        gap: 15px;
    }

    .navlinks {
        gap: 15px;
    }

    .form-card {
        padding: 25px 18px;
    }

    h1 {
        font-size: 27px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<nav class="navbar">

    <a class="brand" href="index.html">❤ LifeDrop</a>

    <div class="navlinks">
        <a href="index.html">Home</a>
        <a href="search.php">Find Blood</a>
        <a href="login.php">Admin</a>
    </div>

</nav>

<main class="page">

    <form class="form-card" method="POST">

        <span class="eyebrow">SAVE LIVES • DONATE BLOOD</span>

        <h1>Donor Registration</h1>

        <p class="subtitle">
            Become a blood donor and help save someone's life.
        </p>

        <?php if ($message): ?>
            <div class="success">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="form-grid">

            <div>
                <label>Full Name *</label>
                <input type="text" name="full_name"
                placeholder="Enter your full name" required>
            </div>

            <div>
                <label>Age *</label>
                <input type="number" name="age"
                min="18" max="65" placeholder="Enter age" required>
            </div>

            <div>
                <label>Gender</label>
                <select name="gender">
                    <option value="Prefer not to say">Prefer not to say</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div>
                <label>Blood Group *</label>
                <select name="blood_group" required>
                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>
            </div>

            <div>
                <label>Phone Number *</label>
                <input type="tel" name="phone"
                placeholder="Enter phone number" required>
            </div>

            <div>
                <label>Email Address</label>
                <input type="email" name="email"
                placeholder="Enter email address">
            </div>

            <div>
                <label>City *</label>
                <input type="text" name="city"
                placeholder="Enter your city" required>
            </div>

        </div>

        <button class="btn" type="submit">
            ❤ Submit Registration
        </button>

    </form>

</main>

<div class="footer">
    © 2026 LifeDrop Blood Bank Management System
</div>

</body>
</html>
