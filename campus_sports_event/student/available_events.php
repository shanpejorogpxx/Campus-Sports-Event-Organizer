<?php
session_start();
require_once "../config/config.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$events = $conn->query("SELECT e.*, u.username AS organizer 
                        FROM events e JOIN users u ON e.organizer_id=u.id");

if(isset($_GET['register'])) {
    $event_id = $_GET['register'];
    $conn->query("INSERT INTO registrations (student_id,event_id) VALUES (".$_SESSION['user_id'].", $event_id)");
    $msg = "Registered successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Events - Student Dashboard</title>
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

    header {
        background-color: #1e1e1e;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border-bottom: 2px solid #FF9800;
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

    nav a:hover { background-color: #FF9800; color: #fff; }

    .container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    h3 {
        font-size: 26px;
        text-align: center;
        margin-bottom: 20px;
        color: #FF9800;
    }

    .msg {
        text-align: center;
        margin-bottom: 20px;
        color: #4CAF50;
        font-weight: 600;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        background-color: #1e1e1e;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #2c2c2c;
    }

    th {
        background-color: #2c2c2c;
        font-weight: 600;
        color: #fff;
    }

    tr:nth-child(even) { background-color: #1a1a1a; }
    tr:hover { background-color: #353535; }

    a.register-btn {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        background-color: #FF9800;
        color: #fff;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    a.register-btn:hover { background-color: #e67e00; }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }

        tr { margin-bottom: 15px; }

        th, td {
            padding: 12px;
            text-align: right;
            position: relative;
        }

        td::before {
            content: attr(data-label);
            position: absolute;
            left: 10px;
            font-weight: 600;
            color: #aaa;
            text-align: left;
        }

        th { display: none; }
    }
</style>
</head>
<body>

<header>
    <h2>Student Dashboard</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="available_events.php">Available Events</a>
        <a href="my_registered.php">My Registrations</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>Available Events</h3>

    <?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Date</th>
                <th>Time</th>
                <th>Organizer</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row=$events->fetch_assoc()){ ?>
            <tr>
                <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
                <td data-label="Description"><?php echo htmlspecialchars($row['description']); ?></td>
                <td data-label="Date"><?php echo $row['event_date']; ?></td>
                <td data-label="Time"><?php echo $row['event_time']; ?></td>
                <td data-label="Organizer"><?php echo htmlspecialchars($row['organizer']); ?></td>
                <td data-label="Action">
                    <a class="register-btn" href="?register=<?php echo $row['id']; ?>">Register</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
