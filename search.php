
<?php
require "db.php";

$result = null;
$searched = false;
$error = "";

$blood = trim($_GET["blood_group"] ?? "");
$city = trim($_GET["city"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "GET" &&
    (isset($_GET["blood_group"]) || isset($_GET["city"]))) {

    $searched = true;

    $sql = "SELECT id, name, age, gender, blood_group, phone, email, address
            FROM donors
            WHERE 1=1";

    $params = [];
    $types = "";

    if ($blood !== "") {
        $sql .= " AND blood_group = ?";
        $params[] = $blood;
        $types .= "s";
    }

    if ($city !== "") {
        $sql .= " AND address LIKE ?";
        $params[] = "%" . $city . "%";
        $types .= "s";
    }

    $sql .= " ORDER BY id DESC";

    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Blood Donors - LifeDrop</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    padding: 25px;
    background: linear-gradient(135deg, #450b22, #8e183e, #c43d60);
    color: white;
}

.navbar {
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255,255,255,.13);
    border-radius: 15px;
}

.brand {
    font-size: 24px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

.navbar a {
    color: white;
    text-decoration: none;
}

.container {
    max-width: 1050px;
    margin: 50px auto;
}

h1 {
    text-align: center;
    font-size: 34px;
    margin-bottom: 12px;
}

.subtitle {
    text-align: center;
    color: #ffdae5;
    margin-bottom: 30px;
}

.search-card {
    padding: 35px;
    border-radius: 20px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.3);
    backdrop-filter: blur(15px);
    box-shadow: 0 15px 35px rgba(0,0,0,.2);
}

.search-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 15px;
    align-items: end;
}

label {
    display: block;
    margin-bottom: 9px;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 9px;
    background: white;
    color: #381322;
    outline: none;
}

button {
    padding: 14px 25px;
    border: none;
    border-radius: 9px;
    background: #ff9ab5;
    color: #49152a;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: white;
}

.results {
    margin-top: 35px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,.08);
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,.2);
}

th {
    background: rgba(255,255,255,.18);
    color: #ffe0e9;
}

.no-result {
    text-align: center;
    padding: 25px;
    color: #ffe0e9;
}

@media(max-width:700px) {
    .search-form {
        grid-template-columns: 1fr;
    }

    .search-card {
        padding: 22px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <a class="brand" href="index.html">❤ LifeDrop</a>
    <a href="login.php">Admin Login</a>
</nav>

<div class="container">

    <h1>Find Blood Donors</h1>

    <p class="subtitle">
        Search for available registered donors by blood group and city.
    </p>

    <div class="search-card">

        <form method="GET" class="search-form">

            <div>
                <label>Blood Group</label>
                <select name="blood_group">
                    <option value="">All Blood Groups</option>
                    <?php
                    $groups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
                    foreach ($groups as $group):
                    ?>
                    <option value="<?php echo $group; ?>"
                    <?php echo ($blood === $group) ? "selected" : ""; ?>>
                        <?php echo $group; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>City</label>
                <input type="text" name="city"
                value="<?php echo htmlspecialchars($city); ?>"
                placeholder="Enter city">
            </div>

            <button type="submit">Search Donors</button>

        </form>

        <?php if ($searched): ?>

        <div class="results">

            <h2 style="margin-bottom:20px;">Search Results</h2>

            <table>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Blood Group</th>
                    <th>Phone</th>
                    <th>City</th>
                </tr>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row["name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["age"]); ?></td>
                        <td><?php echo htmlspecialchars($row["blood_group"]); ?></td>
                        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($row["address"]); ?></td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="no-result">
                            No matching donors found.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
