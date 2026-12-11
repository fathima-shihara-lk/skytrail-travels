
<?php
session_start();
require_once "../includes/db.php";

// Check admin login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Get total customers
$customer_result = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'"
);
$total_customers = $customer_result->fetch_assoc()["total"];

// Get total bookings
$booking_result = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings"
);
$total_bookings = $booking_result->fetch_assoc()["total"];

// Get pending bookings
$pending_result = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings WHERE booking_status = 'Pending'"
);
$pending_bookings = $pending_result->fetch_assoc()["total"];

// Get total packages
$package_result = $conn->query(
    "SELECT COUNT(*) AS total FROM packages"
);
$total_packages = $package_result->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SkyTrail Travels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels - Admin Dashboard</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="bookings.php">Manage Bookings</a>
        <a href="customers.php">Customers</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main>
    <h1>Welcome, Administrator!</h1>

    <div class="card">
        <h2>Total Customers</h2>
        <h1><?php echo $total_customers; ?></h1>
    </div>

    <div class="card">
        <h2>Total Bookings</h2>
        <h1><?php echo $total_bookings; ?></h1>
    </div>

    <div class="card">
        <h2>Pending Bookings</h2>
        <h1><?php echo $pending_bookings; ?></h1>
    </div>

    <div class="card">
        <h2>Total Packages</h2>
        <h1><?php echo $total_packages; ?></h1>
    </div>
</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

</body>
</html>
