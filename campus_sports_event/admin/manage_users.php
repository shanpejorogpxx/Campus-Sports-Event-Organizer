<?php
session_start();
require_once "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch users excluding the currently logged-in admin
$users = $conn->query("SELECT * FROM users WHERE id != " . intval($_SESSION['user_id']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Admin Dashboard</title>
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

    .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }

    h3 { font-size: 24px; font-weight: 600; margin-bottom: 30px; text-align: center; color: #00d8ff; }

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

    .delete-btn {
        color: #fff;
        background-color: #dc3545;
        padding: 5px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .delete-btn:hover { background-color: #a71d2a; }

    @media (max-width: 768px) {
        th, td { padding: 12px; font-size: 14px; }
        header { flex-direction: column; align-items: flex-start; }
        nav a { margin-left: 0; margin-top: 10px; }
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
    <h3>All Users</h3>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $users->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo ucfirst(htmlspecialchars($row['role'])); ?></td>
                <td>
                    <a class="delete-btn" href="?delete_id=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this user?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
