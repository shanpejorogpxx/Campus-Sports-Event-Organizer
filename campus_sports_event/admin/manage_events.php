<?php
session_start();
require_once "../config/config.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$events = $conn->query("SELECT e.*, u.username AS organizer FROM events e JOIN users u ON e.organizer_id = u.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Events - Admin Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      integrity="sha512-pkH3aQslPjw2VYnVbkIhNN2+V0xEb7vP6z0vU3xOZfq6kT4pK9p+bf4Kjh3vX0Jiw2Od3H4l0rkq9+dn4t2ZQ==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #121212;
        color: #f0f0f0;
    }

    /* Header */
    header {
        background-color: #1e1e1e;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border-bottom: 2px solid #007BFF;
    }

    header h2 { font-size: 26px; font-weight: 700; }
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
    nav a:hover { background-color: #007BFF; color: #fff; }

    /* Container */
    .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }

    h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 30px;
        text-align: center;
        color: #00d8ff;
    }

    /* Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        background-color: #1e1e1e;
    }

    thead { background-color: #2c2c2c; }
    th, td { padding: 15px; text-align: left; }
    th { font-weight: 600; color: #fff; }
    tr:nth-child(even) { background-color: #1a1a1a; }
    tr:hover { background-color: #353535; }
    td { color: #ddd; }

    /* Optional: organizer badge */
    .badge {
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        display: inline-block;
        color: #fff;
        background-color: #007BFF;
    }

    /* Responsive */
    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr { display: block; }
        tr { margin-bottom: 15px; }
        th, td {
            padding: 10px;
            text-align: right;
            position: relative;
        }
        td::before {
            position: absolute;
            left: 10px;
            text-align: left;
            font-weight: 600;
            color: #aaa;
        }
        td[data-label="Title"]::before { content: "Title"; }
        td[data-label="Description"]::before { content: "Description"; }
        td[data-label="Date"]::before { content: "Date"; }
        td[data-label="Time"]::before { content: "Time"; }
        td[data-label="Organizer"]::before { content: "Organizer"; }
        thead { display: none; }
    }
</style>
</head>
<body>

<header>
    <h2>Admin Dashboard</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_events.php">Manage Events</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>All Events</h3>
    <table>
        <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Date</th>
            <th>Time</th>
            <th>Organizer</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $events->fetch_assoc()) { ?>
        <tr>
            <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
            <td data-label="Description"><?php echo htmlspecialchars($row['description']); ?></td>
            <td data-label="Date"><?php echo htmlspecialchars($row['event_date']); ?></td>
            <td data-label="Time"><?php echo htmlspecialchars($row['event_time']); ?></td>
            <td data-label="Organizer"><span class="badge"><?php echo htmlspecialchars($row['organizer']); ?></span></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
