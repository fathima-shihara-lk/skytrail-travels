<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT
        bookings.booking_id,
        packages.package_name,
        packages.destination,
        bookings.travel_date,
        bookings.travellers,
        bookings.total_amount,
        bookings.booking_status
     FROM bookings
     INNER JOIN packages
        ON bookings.package_id = packages.package_id
     WHERE bookings.user_id = ?
     ORDER BY bookings.created_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - SkyTrail Travels</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="packages.php">Packages</a>
        <a href="booking.php">Book Now</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main>
    <h1>My Bookings</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </p>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($booking = $result->fetch_assoc()): ?>

            <div class="card">

                <h2>
                    Booking #<?php echo $booking["booking_id"]; ?>
                </h2>

                <p>
                    <strong>Package:</strong>
                    <?php echo htmlspecialchars($booking["package_name"]); ?>
                </p>

                <p>
                    <strong>Destination:</strong>
                    <?php echo htmlspecialchars($booking["destination"]); ?>
                </p>

                <p>
                    <strong>Travel Date:</strong>
                    <?php echo htmlspecialchars($booking["travel_date"]); ?>
                </p>

                <p>
                    <strong>Travellers:</strong>
                    <?php echo $booking["travellers"]; ?>
                </p>

                <p>
                    <strong>Total Amount:</strong>
                    Rs. <?php echo number_format((float)$booking["total_amount"], 2); ?>
                </p>

                <p>
                    <strong>Booking Status:</strong>
                    <?php echo htmlspecialchars($booking["booking_status"]); ?>
                </p>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>You have no bookings yet.</p>

    <?php endif; ?>

    <a href="booking.php" class="btn">Make Another Booking</a>

</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php
$stmt->close();
?>
