
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: packages.php");
    exit();
}

$id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM packages WHERE package_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();
$stmt->close();

if (!$package) {
    die("Package not found.");
}

$message = "";

if (isset($_POST["update_package"])) {
    $name = trim($_POST["package_name"]);
    $destination = trim($_POST["destination"]);
    $description = trim($_POST["description"]);
    $price = (float) $_POST["price"];
    $duration = trim($_POST["duration"]);
    $type = trim($_POST["package_type"]);
    $image = trim($_POST["image"]);

    $stmt = $conn->prepare(
        "UPDATE packages SET package_name=?, destination=?,
        description=?, price=?, duration=?, package_type=?, image=?
        WHERE package_id=?"
    );

    $stmt->bind_param(
        "sssdsssi",
        $name, $destination, $description, $price,
        $duration, $type, $image, $id
    );

    if ($stmt->execute()) {
        header("Location: packages.php?updated=1");
        exit();
    } else {
        $message = "Unable to update package.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package - SkyTrail Travels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Edit Travel Package</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="packages.php">Manage Packages</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main>
    <h2>Update Package Details</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Package Name</label><br>
        <input type="text" name="package_name"
        value="<?php echo htmlspecialchars($package['package_name']); ?>" required><br><br>

        <label>Destination</label><br>
        <input type="text" name="destination"
        value="<?php echo htmlspecialchars($package['destination']); ?>" required><br><br>

        <label>Description</label><br>
        <textarea name="description" required><?php echo htmlspecialchars($package['description']); ?></textarea><br><br>

        <label>Price (LKR)</label><br>
        <input type="number" name="price" min="1" step="0.01"
        value="<?php echo htmlspecialchars($package['price']); ?>" required><br><br>

        <label>Duration</label><br>
        <input type="text" name="duration"
        value="<?php echo htmlspecialchars($package['duration']); ?>" required><br><br>

        <label>Package Type</label><br>
        <select name="package_type" required>
            <option value="Local" <?php echo $package['package_type'] == 'Local' ? 'selected' : ''; ?>>Local</option>
            <option value="International" <?php echo $package['package_type'] == 'International' ? 'selected' : ''; ?>>International</option>
        </select><br><br>

        <label>Image File Name</label><br>
        <input type="text" name="image"
        value="<?php echo htmlspecialchars($package['image']); ?>" required><br><br>

        <button type="submit" name="update_package">Update Package</button>

    </form>
</main>

</body>
</html>
