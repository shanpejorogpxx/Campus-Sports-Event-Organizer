<?php
session_start();
require_once "../config/config.php";

// Optional: Fetch counts for badges
$total_users = $conn->query("SELECT id FROM users")->num_rows;
$total_events = $conn->query("SELECT id FROM events")->num_rows;

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Campus Sports Event Organizer</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      integrity="sha512-pkH3aQslPjw2VYnVbkIhNN2+V0xEb7vP6z0vU3xOZfq6kT4pK9p+bf4Kjh3vX0Jiw2Od3H4l0rkq9+dn4t2ZQ==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #121212;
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
        transition: 0.3s;
        background-color: #2c2c2c;
    }

    nav a:hover { background-color: #007BFF; color: #fff; }

    .container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    /* Welcome Section */
    .welcome {
        background-color: #1e1e1e;
        padding: 30px 20px;
        border-radius: 15px;
        text-align: center;
        margin-bottom: 40px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    }

    .welcome h3 { font-size: 28px; margin-bottom: 10px; }
    .welcome p { color: #bbb; font-size: 16px; }

    /* Dashboard Cards Section */
    .dashboard-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .card {
        background-color: #1e1e1e;
        border-radius: 15px;
        padding: 25px 20px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }

    .card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.5);
    }

    .card i { font-size: 50px; color: #007BFF; margin-bottom: 20px; }

    .card h4 { font-size: 22px; margin-bottom: 10px; font-weight: 600; }
    .card p { color: #bbb; font-size: 14px; margin-bottom: 20px; }

    .card a {
        text-decoration: none;
        background: #007BFF;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.3s;
    }

    .card a:hover { background-color: #0056b3; }

    /* Badge */
    .badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: #28A745;
        color: #fff;
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
        header { flex-direction: column; align-items: flex-start; }
        nav a { margin-left: 0; margin-top: 10px; }
        .welcome h3 { font-size: 24px; }
        .dashboard-section { gap: 20px; }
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
    <div class="welcome">
        <h3>Welcome, <?php echo $_SESSION['username']; ?></h3>
        <p>Use the dashboard below to manage users and events efficiently.</p>
    </div>

    <div class="dashboard-section">
        <div class="card">
            <i class="fas fa-users"></i>
            <h4>Manage Users</h4>
            <span class="badge"><?php echo $total_users; ?> Users</span>
            <p>Add, edit, or remove users from the system.</p>
            <a href="manage_users.php">Go</a>
        </div>

        <div class="card">
            <i class="fas fa-calendar-alt"></i>
            <h4>Manage Events</h4>
            <span class="badge"><?php echo $total_events; ?> Events</span>
            <p>Create and manage sports events for the campus.</p>
            <a href="manage_events.php">Go</a>
        </div>
    </div>
</div>

</body>
</html>
