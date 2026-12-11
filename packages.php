<?php
require_once "includes/db.php";

$search = trim($_GET["search"] ?? "");
$type = $_GET["type"] ?? "";
$category = $_GET["category"] ?? "";

// Get active packages
$sql = "SELECT * FROM packages WHERE status = 'active'";

$params = [];
$param_types = "";

// Search packages
if ($search !== "") {
    $sql .= " AND (package_name LIKE ? OR destination LIKE ? OR description LIKE ?)";

    $keyword = "%" . $search . "%";

    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;

    $param_types .= "sss";
}

// Filter by package type
if (in_array($type, ["Local", "International"])) {
    $sql .= " AND LOWER(TRIM(package_type)) = LOWER(?)";

    $params[] = $type;
    $param_types .= "s";
}

// Filter by category
if (in_array($category, ["Holiday", "Honeymoon", "Tour"])) {
    $sql .= " AND LOWER(TRIM(package_category)) = LOWER(?)";

    $params[] = $category;
    $param_types .= "s";
}

// Execute query
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();

$packages = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Packages - SkyTrail Travels</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <h1>SkyTrail Travels</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="packages.php">Packages</a>
        <a href="gallery.php">Gallery</a>
        <a href="booking.php">Booking</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main>

    <h2>Search Travel Packages</h2>

    <form method="GET" action="packages.php">

        <input
            type="text"
            name="search"
            placeholder="Search destination or package..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="type">

            <option value="">All Packages</option>

            <option value="Local"
                <?php echo $type === "Local" ? "selected" : ""; ?>>
                Local Packages
            </option>

            <option value="International"
                <?php echo $type === "International" ? "selected" : ""; ?>>
                International Packages
            </option>

        </select>

        <select name="category">

            <option value="">All Categories</option>

            <option value="Holiday"
                <?php echo $category === "Holiday" ? "selected" : ""; ?>>
                Holiday Packages
            </option>

            <option value="Honeymoon"
                <?php echo $category === "Honeymoon" ? "selected" : ""; ?>>
                Honeymoon Packages
            </option>

            <option value="Tour"
                <?php echo $category === "Tour" ? "selected" : ""; ?>>
                Tour Packages
            </option>

        </select>

        <button type="submit">Search</button>

        <a href="packages.php">Clear</a>

    </form>

    <h1>Our Travel Packages</h1>

    <p>Explore our exciting local and international travel packages.</p>


    <?php if (!empty($packages)): ?>

        <?php foreach (["Local", "International"] as $current_type): ?>

            <?php
            $type_packages = array_filter($packages, function ($package) use ($current_type) {
                return strtolower(trim($package["package_type"] ?? "")) === strtolower($current_type);
            });
            ?>

            <?php if (!empty($type_packages)): ?>

                <h2 class="package-section-title">
                    <?php echo htmlspecialchars($current_type); ?> Packages
                </h2>

                <div class="package-row">

                    <?php foreach ($type_packages as $package): ?>

                        <div class="card">

                            <?php if (!empty($package["image"])): ?>

                                <img
                                    src="assets/images/<?php echo htmlspecialchars($package["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($package["destination"]); ?>"
                                >

                            <?php endif; ?>

                            <h2>
                                <?php echo htmlspecialchars($package["package_name"]); ?>
                            </h2>

                            <p>
                                <strong>Destination:</strong>
                                <?php echo htmlspecialchars($package["destination"]); ?>
                            </p>

                            <p>
                                <strong>Description:</strong>
                                <?php echo htmlspecialchars($package["description"] ?? ""); ?>
                            </p>

                            <p>
                                <strong>Price:</strong>
                                Rs. <?php echo number_format((float)$package["price"], 2); ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?php echo htmlspecialchars($package["duration"] ?? ""); ?>
                            </p>

                            <p>
                                <strong>Package Type:</strong>
                                <?php echo htmlspecialchars($package["package_type"] ?? ""); ?>
                            </p>

                            <p>
                                <strong>Category:</strong>
                                <?php echo htmlspecialchars($package["package_category"] ?? ""); ?>
                            </p>

                            <a class="btn" href="booking.php">Book Now</a>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No travel packages available.</p>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

<script src="assets/js/script.js"></script>

</body>
</html>
