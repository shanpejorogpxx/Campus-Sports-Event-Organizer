<?php
session_start();

// Redirect logged-in users to their dashboards
if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Sports Event Organizer</title>
</head>
<body style="margin:0; font-family:Arial,sans-serif; background-color:#121212; color:#f0f0f0; line-height:1.6;">

    <!-- Hero Section -->
    <header style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover; height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
        <h1 style="font-size:3rem; margin-bottom:15px;">Campus Sports Event Organizer</h1>
        <p style="font-size:1.2rem; margin-bottom:30px; max-width:600px;">Easily manage and participate in all campus sports events with a streamlined system for admins, organizers, and students.</p>
        <div>
            <a href="login.php" style="padding:12px 30px; margin:5px; border-radius:5px; text-decoration:none; font-weight:bold; background-color:#007BFF; color:#fff;">Login</a>
            <a href="register.php" style="padding:12px 30px; margin:5px; border-radius:5px; text-decoration:none; font-weight:bold; background-color:#28A745; color:#fff;">Register</a>
        </div>
    </header>

</body>
</html>
