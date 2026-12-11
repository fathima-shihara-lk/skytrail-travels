<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid package ID.");
}

$id = (int) $_GET["id"];
$message = "";

// Get package details
$stmt = $conn->prepare("SELECT * FROM packages WHERE package_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();
$stmt->close();

if (!$package) {
    die("Package not found.");
}

// Update package
if (isset($_POST["update_package"])) {

    $package_name = trim($_POST["package_name"]);
    $destination = trim($_POST["destination"]);
    $description = trim($_POST["description"]);
    $price = (float) $_POST["price"];
    $duration = trim($_POST["duration"]);
    $package_type = trim($_POST["package_type"]);
    $package_category = trim($_POST["package_category"]);
    $image = trim($_POST["image"]);

    $stmt = $conn->prepare(
        "UPDATE packages SET
        package_name = ?,
        destination = ?,
        description = ?,
        price = ?,
        duration = ?,
        package_type = ?,
        package_category = ?,
        image = ?
        WHERE package_id = ?"
    );

    $stmt->bind_param(
        "sssdssssi",
        $package_name,
        $destination,
        $description,
        $price,
        $duration,
        $package_type,
        $package_category,
        $image,
        $id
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Travel Package</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels - Edit Package</h1>
</header>

<main>

    <h2>Edit Travel Package</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Package Name</label><br>
        <input type="text" name="package_name"
        value="<?php echo htmlspecialchars($package['package_name']); ?>"
        required><br><br>

        <label>Destination</label><br>
        <input type="text" name="destination"
        value="<?php echo htmlspecialchars($package['destination']); ?>"
        required><br><br>

        <label>Description</label><br>
        <textarea name="description" required><?php
        echo htmlspecialchars($package['description']);
        ?></textarea><br><br>

        <label>Price (LKR)</label><br>
        <input type="number" name="price" min="1" step="0.01"
        value="<?php echo htmlspecialchars($package['price']); ?>"
        required><br><br>

        <label>Duration</label><br>
        <input type="text" name="duration"
        value="<?php echo htmlspecialchars($package['duration']); ?>"
        required><br><br>

        <label>Package Type</label><br>
        <select name="package_type" required>
            <option value="Local"
            <?php if ($package['package_type'] == 'Local') echo 'selected'; ?>>
                Local
            </option>

            <option value="International"
            <?php if ($package['package_type'] == 'International') echo 'selected'; ?>>
                International
            </option>
        </select><br><br>

        <label>Package Category</label><br>
        <select name="package_category" required>
            <option value="Holiday"
            <?php if ($package['package_category'] == 'Holiday') echo 'selected'; ?>>
                Holiday Package
            </option>

            <option value="Honeymoon"
            <?php if ($package['package_category'] == 'Honeymoon') echo 'selected'; ?>>
                Honeymoon Package
            </option>

            <option value="Tour"
            <?php if ($package['package_category'] == 'Tour') echo 'selected'; ?>>
                Tour Package
            </option>
        </select><br><br>

        <label>Image File Name</label><br>
        <input type="text" name="image"
        value="<?php echo htmlspecialchars($package['image']); ?>"
        required><br><br>

        <button type="submit" name="update_package">
            Update Package
        </button>

    </form>

    <br>

    <a href="packages.php">Back to Packages</a>

</main>

</body>
</html>
