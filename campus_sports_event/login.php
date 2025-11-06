<?php
session_start();
require_once "config/config.php";

// Redirect logged-in users to their dashboards
if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "/index.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // For simplicity; use password_hash in production

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: " . $user['role'] . "/index.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Campus Sports Event Organizer</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      integrity="sha512-pkH3aQslPjw2VYnVbkIhNN2+V0xEb7vP6z0vU3xOZfq6kT4pK9p+bf4Kjh3vX0Jiw2Od3H4l0rkq9+dn4t2ZQ==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    /* Reset some basic styles */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #1e1e1e, #121212);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        color: #f0f0f0;
    }

    .login-container {
        background-color: #1f1f1f;
        padding: 40px;
        border-radius: 15px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        text-align: center;
        transition: transform 0.3s;
    }

    .login-container:hover {
        transform: translateY(-5px);
    }

    .login-container i {
        font-size: 60px;
        color: #007BFF;
        margin-bottom: 20px;
    }

    .login-container h2 {
        margin-bottom: 30px;
        font-size: 28px;
        font-weight: 600;
    }

    form {
        text-align: left;
    }

    label {
        font-weight: 500;
        display: block;
        margin-bottom: 5px;
        color: #ccc;
    }

    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        border: none;
        background-color: #2c2c2c;
        color: #fff;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="text"]:focus, input[type="password"]:focus {
        outline: none;
        background-color: #353535;
    }

    button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #007BFF, #00C6FF);
        color: #fff;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: linear-gradient(135deg, #0056b3, #009edb);
    }

    .error-msg {
        color: #FF6B6B;
        margin-top: 10px;
        text-align: center;
        font-size: 14px;
    }

    .links {
        margin-top: 15px;
        text-align: center;
        font-size: 14px;
    }

    .links a {
        color: #00d8ff;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .links a:hover {
        text-decoration: underline;
    }

    .register-link {
        color: #28A745;
    }
</style>
</head>
<body>

<div class="login-container">
    <i class="fas fa-user-circle"></i>
    <h2>Login</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter your username" required>
        
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
        
        <button type="submit">Login</button>
    </form>

    <?php if($error): ?>
        <p class="error-msg"><?php echo $error; ?></p>
    <?php endif; ?>

    <div class="links">
        <p><a href="index.php">&larr; Back to Home</a></p>
        <p>Don't have an account? <a href="register.php" class="register-link">Register here</a></p>
    </div>
</div>

</body>
</html>
