<?php
session_start();
require_once "../config/config.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'organizer') {
    header("Location: ../login.php");
    exit;
}

// Handle remove action safely
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // Delete related registrations first to avoid foreign key constraint
    $conn->query("DELETE FROM registrations WHERE event_id = $delete_id");

    // Then delete the event
    $conn->query("DELETE FROM events WHERE id = $delete_id AND organizer_id=".$_SESSION['user_id']);

    header("Location: my_events.php");
    exit;
}

$events = $conn->query("SELECT * FROM events WHERE organizer_id=".$_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Events - Organizer Dashboard</title>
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
        max-width: 1000px;
        margin: 50px auto;
        padding: 0 20px;
    }

    h3 {
        text-align: center;
        font-size: 24px;
        font-weight: 600;
        color: #28A745;
        margin-bottom: 30px;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        background-color: #1e1e1e;
    }

    thead {
        background-color: #2c2c2c;
    }

    th, td {
        padding: 15px;
        text-align: left;
    }

    th {
        font-weight: 600;
        color: #fff;
    }

    tr:nth-child(even) { background-color: #1a1a1a; }

    tr:hover { background-color: #353535; }

    td { color: #ddd; }

    /* Remove button */
    .remove-btn {
        color: #fff;
        background-color: #FF4C4C;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .remove-btn:hover { background-color: #ff1a1a; }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr { display: block; }

        tr { margin-bottom: 15px; border-bottom: 2px solid #2c2c2c; }

        th { display: none; }

        td {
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

        td:nth-of-type(1)::before { content: "Title"; }
        td:nth-of-type(2)::before { content: "Description"; }
        td:nth-of-type(3)::before { content: "Date"; }
        td:nth-of-type(4)::before { content: "Time"; }
        td:nth-of-type(5)::before { content: "Action"; }
    }
</style>
</head>
<body>

<header>
    <h2>Organizer Dashboard</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="create_event.php">Create Event</a>
        <a href="my_events.php">My Events</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>My Created Events</h3>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Date</th>
                <th>Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $events->fetch_assoc()) { ?>
            <tr>
                <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
                <td data-label="Description"><?php echo htmlspecialchars($row['description']); ?></td>
                <td data-label="Date"><?php echo $row['event_date']; ?></td>
                <td data-label="Time"><?php echo $row['event_time']; ?></td>
                <td data-label="Action">
                    <a class="remove-btn" href="my_events.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to remove this event?');">Remove</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
