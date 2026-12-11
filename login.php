<?php
session_start();
require_once "includes/db.php";

$message = "";
if (isset($_GET["registered"]) && $_GET["registered"] == "success") {
    $message = "Registration successful! Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT user_id, full_name, email, password, role
         FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["role"] = $user["role"];


if ($user["role"] === "admin") {

    header("Location: admin/dashboard.php");

} else {

    $redirect = $_SESSION["redirect_after_login"] ?? "booking.php";

    unset($_SESSION["redirect_after_login"]);

    header("Location: " . $redirect);
}

exit();


        } else {
            $message = "Incorrect email or password.";
        }

    } else {
        $message = "Incorrect email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - SkyTrail Travels</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="packages.php">Packages</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<main>
    <h1>Customer Login</h1>

    <form method="POST" action="login.php">

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

        <p><?php echo htmlspecialchars($message); ?></p>

        <p>Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </form>
    <p>
    Are you an administrator?
    <a href="admin_login.php">Admin Login</a>
</p>
</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
</footer>

</body>
</html>
