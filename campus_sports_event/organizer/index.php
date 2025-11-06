<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'organizer') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Organizer Dashboard - Campus Sports Event Organizer</title>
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

    .welcome {
        text-align: center;
        margin-bottom: 40px;
    }

    .welcome h3 {
        font-size: 26px;
        margin-bottom: 10px;
        color: #28A745;
    }

    .welcome p {
        font-size: 16px;
        color: #bbb;
    }

    /* Dashboard Cards */
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .card {
        background-color: #1e1e1e;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.5);
    }

    .card i {
        font-size: 40px;
        color: #28A745;
        margin-bottom: 15px;
    }

    .card h4 {
        margin-bottom: 10px;
        font-size: 20px;
        font-weight: 600;
    }

    @media (max-width: 600px) {
        header {
            flex-direction: column;
            align-items: flex-start;
        }

        nav a {
            margin-left: 0;
            margin-top: 10px;
        }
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
    <div class="welcome">
        <h3>Welcome, <?php echo $_SESSION['username']; ?></h3>
        <p>Use the dashboard below to manage your events.</p>
    </div>

    <div class="dashboard-cards">
        <div class="card">
            <i class="fas fa-plus-circle"></i>
            <h4>Create Event</h4>
            <p>Plan and create new sports events for the campus.</p>
        </div>

        <div class="card">
            <i class="fas fa-calendar-alt"></i>
            <h4>My Events</h4>
            <p>View, edit, or manage the events you have organized.</p>
        </div>
    </div>
</div>

</body>
</html>
