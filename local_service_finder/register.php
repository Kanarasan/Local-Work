<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $role = $_POST['role']; // worker or customer
    $contact = $_POST['contact'];

    // Check if email already exists
    $check_email_sql = "SELECT id FROM users WHERE email = '$email'";
    $check_email_result = mysqli_query($conn, $check_email_sql);
    if (mysqli_num_rows($check_email_result) > 0) {
        $error = "Already registered with this email.";
    } else {
        // Check if username already exists
        $check_username_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_username_result = mysqli_query($conn, $check_username_sql);
        if (mysqli_num_rows($check_username_result) > 0) {
            $error = "Username already taken.";
        } else {
            $sql = "INSERT INTO users (username, password, email, role, contact) VALUES ('$username', '$password', '$email', '$role', '$contact')";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Local Service Finder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <a href="welcome.php">Local Service Finder</a>
        </div>
        <nav>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <section class="register-section">
        <div class="register-container">
            <h1>Create Account</h1>
            <?php if(isset($error)) { 
                echo "<p class='error-msg'>$error</p>";
                echo "<button class='return-btn' onclick=\"window.location.href='welcome.php'\">Return to Welcome Page</button>";
            } ?>
            <form method="post" class="register-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input type="text" id="contact" name="contact" required>
                </div>
                <div class="form-group">
                    <label for="role">I am a</label>
                    <select id="role" name="role">
                        <option value="customer">Customer</option>
                        <option value="worker">Worker</option>
                    </select>
                </div>
                <button type="submit" class="register-btn">Register</button>
            </form>
            <p class="login-link">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </section>
</body>
</html>