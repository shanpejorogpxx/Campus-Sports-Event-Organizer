<?php
require_once "config/config.php";

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // For simplicity; use password_hash in production
    $role = $conn->real_escape_string($_POST['role']);

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $message = "Username already exists!";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if ($conn->query($sql)) {
            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Campus Sports Event Organizer</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      integrity="sha512-pkH3aQslPjw2VYnVbkIhNN2+V0xEb7vP6z0vU3xOZfq6kT4pK9p+bf4Kjh3vX0Jiw2Od3H4l0rkq9+dn4t2ZQ==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    /* Basic reset */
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

    .register-card {
        background-color: #1e1e1e;
        padding: 40px;
        border-radius: 15px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        text-align: center;
        transition: transform 0.3s;
    }

    .register-card:hover {
        transform: translateY(-5px);
    }

    .register-icon {
        font-size: 60px;
        color: #007BFF;
        margin-bottom: 15px;
    }

    h2 {
        margin-bottom: 25px;
        font-size: 28px;
        font-weight: 600;
    }

    form {
        text-align: left;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        font-weight: 500;
        display: block;
        margin-bottom: 5px;
        color: #ccc;
    }

    input[type="text"], input[type="password"], select {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        border: none;
        background-color: #2c2c2c;
        color: #fff;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="text"]:focus, input[type="password"]:focus, select:focus {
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
        margin-top: 10px;
    }

    button:hover {
        background: linear-gradient(135deg, #0056b3, #009edb);
    }

    .message {
        margin-top: 15px;
        font-size: 14px;
        color: #FF6B6B;
        text-align: center;
    }

    .message a {
        color: #00d8ff;
        text-decoration: none;
        font-weight: 500;
    }

    .links {
        margin-top: 20px;
        font-size: 14px;
        text-align: center;
    }

    .links a {
        color: #28A745;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .links a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="register-card">
    <div class="register-icon"><i class="fas fa-user-plus"></i></div>
    <h2>Create Account</h2>

    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="organizer">Organizer</option>
            </select>
        </div>

        <button type="submit">Register</button>
    </form>

    <?php if($message): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <div class="links">
        <p>Already have an account? <a href="login.php">Login here</a></p>
        <p><a href="index.php">&larr; Back to Home</a></p>
    </div>
</div>

</body>
</html>
