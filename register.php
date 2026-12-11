<?php
require_once "includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if ($full_name == "" || $email == "" || $password == "") {

        $message = "Please fill in all required fields.";

    } else {

        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $message = "This email is already registered.";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users
                (full_name, email, phone, password)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $full_name,
                $email,
                $phone,
                $hashed_password
            );

            if ($stmt->execute()) {

                $stmt->close();
                $check->close();

                header("Location: login.php?registered=success");
                exit();

            } else {

                $message = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - SkyTrail Travels</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="packages.php">Packages</a>
        <a href="booking.php">Booking</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main>

    <h1>Customer Registration</h1>

    <form method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone">

        <label>Password</label>
        <input type="password" name="password"
               minlength="8" required>

        <button type="submit">Register</button>

        <p><?php echo htmlspecialchars($message); ?></p>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </form>

</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

</body>
</html>

