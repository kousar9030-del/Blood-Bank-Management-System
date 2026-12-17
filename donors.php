
<?php
require "db.php";

$result = $conn->query("SELECT * FROM donors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>All Donors - LifeDrop</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #450b22, #8e183e, #c43d60);
    color: white;
    padding: 25px;
}

.container {
    max-width: 1150px;
    margin: 40px auto;
}

h1 {
    text-align: center;
    margin-bottom: 12px;
    font-size: 34px;
}

.subtitle {
    text-align: center;
    color: #f8dce5;
    margin-bottom: 30px;
}

.table-box {
    padding: 25px;
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 18px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.08);
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

th {
    background: rgba(255,255,255,0.18);
    color: #ffe0e9;
}

tr:hover {
    background: rgba(255,255,255,0.12);
}

.empty {
    text-align: center;
    padding: 30px;
    color: #ffe0e9;
}

.btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 22px;
    background: #ff8eaa;
    color: #49152a;
    text-decoration: none;
    font-weight: bold;
    border-radius: 8px;
}

.btn:hover {
    background: white;
}

.back {
    text-align: center;
}
</style>
</head>

<body>

<div class="container">

    <h1>❤ Registered Donors</h1>

    <p class="subtitle">
        Blood Bank Management System - Donor Details
    </p>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Blood Group</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo htmlspecialchars($row["id"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["age"]); ?></td>
                    <td><?php echo htmlspecialchars($row["gender"] ?? ""); ?></td>
                    <td><?php echo htmlspecialchars($row["blood_group"]); ?></td>
                    <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"] ?? ""); ?></td>
                    <td><?php echo htmlspecialchars($row["address"] ?? ""); ?></td>
                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="empty">
                        No donors registered yet.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

    <div class="back">
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>

</div>

</body>
</html>
