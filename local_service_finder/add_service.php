<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT role FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'worker') {
    echo "Access denied.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_name = $_POST['service_name'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO services (worker_id, service_name, location, description, contact) VALUES ($user_id, '$service_name', '$location', '$description', '$contact')";
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Service</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add New Service</h1>
    <form method="post">
        Service Name: <input type="text" name="service_name" required><br>
        Location: <input type="text" name="location" required><br>
        Description: <textarea name="description" required></textarea><br>
        Contact: <input type="text" name="contact" required><br>
        <input type="submit" value="Add Service">
    </form>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>