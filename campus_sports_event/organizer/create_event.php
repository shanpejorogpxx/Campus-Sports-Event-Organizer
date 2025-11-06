<?php
session_start();
require_once "../config/config.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'organizer') {
    header("Location: ../login.php");
    exit;
}

$success = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $desc  = $conn->real_escape_string($_POST['description']);
    $date  = $_POST['event_date'];
    $time  = $_POST['event_time'];

    if($conn->query("INSERT INTO events (title, description, event_date, event_time, organizer_id) 
                     VALUES ('$title','$desc','$date','$time',".$_SESSION['user_id'].")")) {
        $success = "Event created successfully!";
    } else {
        $success = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Event - Organizer Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      integrity="sha512-pkH3aQslPjw2VYnVbkIhNN2+V0xEb7vP6z0vU3xOZfq6kT4pK9p+bf4Kjh3vX0Jiw2Od3H4l0rkq9+dn4t2ZQ==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #121212;
        color: #f0f0f0;
        line-height: 1.6;
    }

    /* Header */
    header {
        background-color: #1e1e1e;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border-bottom: 2px solid #28A745;
    }

    header h2 {
        font-size: 26px;
        font-weight: 700;
    }

    nav a {
        color: #fff;
        text-decoration: none;
        margin-left: 20px;
        font-weight: 500;
        padding: 8px 15px;
        border-radius: 8px;
        background-color: #2c2c2c;
        transition: 0.3s;
    }
    nav a:hover { background-color: #28A745; color: #fff; }

    /* Container */
    .container {
        max-width: 600px;
        margin: 50px auto;
        padding: 0 20px;
        background-color: #1e1e1e;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        padding: 30px;
    }

    h3 {
        text-align: center;
        font-size: 24px;
        font-weight: 600;
        color: #28A745;
        margin-bottom: 20px;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    input, textarea {
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 8px;
        border: none;
        background-color: #2c2c2c;
        color: #fff;
        font-size: 16px;
    }

    textarea { resize: vertical; min-height: 100px; }

    button {
        padding: 12px;
        border-radius: 8px;
        border: none;
        background-color: #28A745;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover { background-color: #1e7e34; }

    .success-message {
        text-align: center;
        color: #00d8ff;
        margin-bottom: 20px;
        font-weight: 600;
    }

    @media (max-width: 600px) {
        .container { margin: 30px 15px; padding: 20px; }
        input, textarea, button { font-size: 14px; padding: 10px; }
    }
</style>
</head>
<body>

<header>
    <h2>Create Event</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="create_event.php">Create Event</a>
        <a href="my_events.php">My Events</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>Create New Event</h3>
    <?php if($success) echo "<p class='success-message'>$success</p>"; ?>

    <form method="POST">
        <input type="text" name="title" placeholder="Event Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="date" name="event_date" required>
        <input type="time" name="event_time" required>
        <button type="submit">Create Event</button>
    </form>
</div>

</body>
</html>
