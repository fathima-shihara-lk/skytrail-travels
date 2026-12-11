<?php
session_start();
require_once "../includes/db.php";

// Check admin login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Get all bookings
$sql = "SELECT
            bookings.booking_id,
            users.full_name,
            users.email,
            packages.package_name,
            bookings.travel_date,
            bookings.travellers,
            bookings.total_amount,
            bookings.booking_status
        FROM bookings
        INNER JOIN users ON bookings.user_id = users.user_id
        INNER JOIN packages ON bookings.package_id = packages.package_id
        ORDER BY bookings.booking_id DESC";
// Update booking status
if (isset($_POST["update_status"])) {
    $booking_id = (int) $_POST["booking_id"];
    $status = $_POST["booking_status"];

    if (in_array($status, ["Confirmed", "Cancelled"])) {
        $stmt = $conn->prepare(
            "UPDATE bookings SET booking_status = ? WHERE booking_id = ?"
        );

        $stmt->bind_param("si", $status, $booking_id);
        $stmt->execute();
        $stmt->close();

        header("Location: bookings.php");
        exit();
    }
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - SkyTrail Travels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels - Manage Bookings</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="bookings.php">Manage Bookings</a>
        <a href="customers.php">Customers</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main>
    <h2>All Customer Bookings</h2>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Booking ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Package</th>
            <th>Travel Date</th>
            <th>Travellers</th>
            <th>Total Amount (LKR)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row["booking_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><?php echo htmlspecialchars($row["package_name"]); ?></td>
                    <td><?php echo $row["travel_date"]; ?></td>
                    <td><?php echo $row["travellers"]; ?></td>
                    <td><?php echo number_format($row["total_amount"], 2); ?></td>
                    <td>
    <?php echo htmlspecialchars($row["booking_status"]); ?>
</td>

<td>
    <form method="POST">
        <input type="hidden" name="booking_id"
               value="<?php echo $row['booking_id']; ?>">

        <select name="booking_status" required>
            <option value="">Select Status</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Cancelled">Cancelled</option>
        </select>

        <button type="submit" name="update_status">
            Update
        </button>
    </form>
</td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9">No bookings found.</td>
            </tr>
        <?php endif; ?>
    </table>
</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

</body>
</html>
