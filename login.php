<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $user_password = $_POST['user_password'];

    // Find user by name
    $sql = "SELECT * FROM tbluser WHERE full_name = '$full_name'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($user_password, $row['user_password'])) {
            $_SESSION['full_name'] = $full_name;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="login.php">Log In</a></li>
        </ul>
    </nav>
    
    <div class="login">
        <h2>Log In</h2>
        <form method="POST" action="login.php">
            <input type="text" name="full_name" placeholder="Username" required>
            <input type="password" name="user_password" placeholder="Password" required>
            <button type="submit" class="btn">Log In</button>
        </form>
        <p><a href="signup.php">Don't have an account? Sign Up</a></p>
    </div>
    <footer>
        <p>&copy; 2025 Movie List</p>
    </footer>
</body>
</html>