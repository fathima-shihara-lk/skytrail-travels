<?php
session_start();
require_once "includes/db.php";

// Check customer login
if (!isset($_SESSION["user_id"])) {
    $_SESSION["redirect_after_login"] = "booking.php";
    header("Location: register.php");
    exit();
}

if ($_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$message = "";

$packages = $conn->query(
    "SELECT package_id, package_name, destination, price
     FROM packages
     WHERE status = 'active'"
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $package_id = (int) $_POST["package_id"];
    $travel_date = $_POST["travel_date"];
    $travellers = (int) $_POST["travellers"];

    // Get package price from database
    $stmt = $conn->prepare(
        "SELECT price FROM packages
         WHERE package_id = ? AND status = 'active'"
    );

    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $stmt->bind_result($price);

    if ($stmt->fetch()) {

        $stmt->close();

        if ($travellers < 1 || strtotime($travel_date) < strtotime(date("Y-m-d"))) {
            $message = "Please select a valid travel date and number of travellers.";
        } else {

            $total_amount = $price * $travellers;

            $insert = $conn->prepare(
                "INSERT INTO bookings
                (user_id, package_id, travel_date, travellers, total_amount)
                VALUES (?, ?, ?, ?, ?)"
            );

            $insert->bind_param(
                "iisid",
                $user_id,
                $package_id,
                $travel_date,
                $travellers,
                $total_amount
            );

            
if ($insert->execute()) {

    $insert->close();

    header("Location: my_bookings.php?booking=success");
    exit();

} else {

    $message = "Booking failed. Please try again.";
    $insert->close();
}
        }

    } else {
        $stmt->close();
        $message = "Please select a valid package.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Trip - SkyTrail Travels</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="packages.php">Packages</a>
        <a href="register.php">Booking</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main>
    <h1>Book Your Travel Package</h1>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</p>

    <form method="POST" action="booking.php">

        <label>Select Destination Package</label>
        <select name="package_id" required>
            <option value="">Choose a package</option>

            <?php if ($packages): ?>
                <?php while ($package = $packages->fetch_assoc()): ?>
                    <option value="<?php echo $package["package_id"]; ?>">
                        <?php echo htmlspecialchars($package["package_name"]); ?>
                        - Rs. <?php echo number_format((float)$package["price"], 2); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label>Travel Date</label>
        <input type="date" name="travel_date"
               min="<?php echo date('Y-m-d'); ?>" required>

        <label>Number of Travellers</label>
        <input type="number" name="travellers"
               min="1" max="20" required>

        <button type="submit">Submit Booking</button>

        <p><?php echo htmlspecialchars($message); ?></p>

    </form>
</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

<script src="assets/js/script.js"></script>

</body>
</html>


