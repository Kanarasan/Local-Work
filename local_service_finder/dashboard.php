<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome to Dashboard, <?php echo $user['username']; ?> (<?php echo ucfirst($_SESSION['role']); ?>)</h1>
    <?php if ($_SESSION['role'] == 'worker'): ?>
        <a href="add_service.php">Add Service</a><br><br>
        <h2>Your Services</h2>
        <?php
        $sql_services = "SELECT * FROM services WHERE worker_id = $user_id";
        $result_services = mysqli_query($conn, $sql_services);
        if (mysqli_num_rows($result_services) > 0) {
            while ($service = mysqli_fetch_assoc($result_services)) {
                echo "<div class='worker-card'>";
                echo "<h3>" . $service['service_name'] . "</h3>";
                echo "<p>" . $service['description'] . "</p>";
                echo "<span class='location'>📍 " . $service['location'] . "</span>";
                echo "</div>";
            }
        } else {
            echo "No services added yet.";
        }
        ?>
    <?php else: ?>
        <a href="welcome.php">Search Services</a><br><br>
        <h2>Recent Searches</h2>
        <p>Feature coming soon.</p>
    <?php endif; ?>
    <br><a href="logout.php">Logout</a>
</body>
</html>