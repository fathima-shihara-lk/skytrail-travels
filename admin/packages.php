<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Add new package
if (isset($_POST["add_package"])) {

    $package_name = trim($_POST["package_name"]);
    $destination = trim($_POST["destination"]);
    $description = trim($_POST["description"]);
    $price = (float) $_POST["price"];
    $duration = trim($_POST["duration"]);
    $package_type = trim($_POST["package_type"]);
    $package_category = trim($_POST["package_category"]);
    $image = trim($_POST["image"]);

    $stmt = $conn->prepare(
        "INSERT INTO packages
        (package_name, destination, description, price, duration,
         package_type, package_category, image, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')"
    );

    $stmt->bind_param(
        "sssdssss",
        $package_name,
        $destination,
        $description,
        $price,
        $duration,
        $package_type,
        $package_category,
        $image
    );

    if ($stmt->execute()) {
        header("Location: packages.php?added=1");
        exit();
    } else {
        $message = "Unable to add package.";
    }

    $stmt->close();
}

if (isset($_GET["added"])) {
    $message = "New package added successfully!";
}

// Get all packages
$result = $conn->query("SELECT * FROM packages ORDER BY package_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages - SkyTrail Travels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels - Package Management</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="bookings.php">Manage Bookings</a>
        <a href="customers.php">Customers</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main>

    <h2>Add New Travel Package</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Package Name</label><br>
        <input type="text" name="package_name" required><br><br>

        <label>Destination</label><br>
        <input type="text" name="destination" required><br><br>

        <label>Description</label><br>
        <textarea name="description" required></textarea><br><br>

        <label>Price (LKR)</label><br>
        <input type="number" name="price" min="1" step="0.01" required><br><br>

        <label>Duration</label><br>
        <input type="text" name="duration"
               placeholder="e.g. 3 Days / 2 Nights" required><br><br>

        <label>Package Type</label><br>
        <select name="package_type" required>
            <option value="">Select Type</option>
            <option value="Local">Local</option>
            <option value="International">International</option>
        </select><br><br>

        <label>Package Category</label><br>
        <select name="package_category" required>
            <option value="">Select Package Category</option>
            <option value="Holiday">Holiday Package</option>
            <option value="Honeymoon">Honeymoon Package</option>
            <option value="Tour">Tour Package</option>
        </select><br><br>

        <label>Image File Name</label><br>
        <input type="text" name="image"
               placeholder="e.g. ella.jpg" required><br><br>

        <button type="submit" name="add_package">Add Package</button>

    </form>

    <hr>

    <h2>Existing Travel Packages</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>ID</th>
            <th>Package Name</th>
            <th>Destination</th>
            <th>Price (LKR)</th>
            <th>Duration</th>
            <th>Type</th>
            <th>Category</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo $row["package_id"]; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row["package_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["destination"]); ?>
                    </td>

                    <td>
                        <?php echo number_format($row["price"], 2); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["duration"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["package_type"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["package_category"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["status"]); ?>
                    </td>

                    <td>
                        <a href="update_package.php?id=<?php echo $row['package_id']; ?>">
                            Edit
                        </a>

                        <br><br>

                        <a href="delete_package.php?id=<?php echo $row['package_id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this package?');">
                            Delete
                        </a>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="9">No packages found.</td>
            </tr>

        <?php endif; ?>

    </table>

</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

</body>
</html>

