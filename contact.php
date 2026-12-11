<?php
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $subject === "" || $message === "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO contact_messages (name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Unable to send your message. Please try again.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | SkyTrail Travels</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>SkyTrail Travels</h1>
    <p>Your Journey, Our Passion</p>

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
    <h1>Contact Us</h1>

    <p>Have questions about our travel packages?
       Contact our team. We are happy to help you plan your journey.</p>

    <section>
        <h2>Get In Touch</h2>

        <div class="card">
            <h3>Address</h3>
            <p>Colombo, Sri Lanka</p>
        </div>

        <div class="card">
            <h3>Email</h3>
            <p>info@skytrailtravels.com</p>
        </div>

        <div class="card">
            <h3>Phone</h3>
            <p>+94 11 234 5678</p>
        </div>

        <div class="card">
            <h3>Business Hours</h3>
            <p>Monday - Friday: 9.00 AM - 5.00 PM</p>
            <p>Saturday: 9.00 AM - 1.00 PM</p>
        </div>
    </section>

    <section>
        <h2>Send Us a Message</h2>

        <?php if ($success !== ""): ?>
            <p style="color: green;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form action="contact.php" method="POST">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   placeholder="Enter your name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>

            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject"
                   placeholder="Enter message subject" required>

            <label for="message">Your Message</label>
            <textarea id="message" name="message"
                      placeholder="Write your message here"
                      required></textarea>

            <button type="submit">Send Message</button>

        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 SkyTrail Travels. All Rights Reserved.</p>
    <p>Travel Beyond Expectations!</p>
</footer>

<script src="assets/js/script.js"></script>

</body>
</html>

