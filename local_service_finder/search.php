<?php
include 'db_connect.php';

$service = $_GET['service'];
$location = $_GET['location'];

$sql = "SELECT * FROM services WHERE service_name LIKE '%$service%' AND location LIKE '%$location%'";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Search Results</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<h2 class="result-title">Available Workers</h2>

<div class="worker-container">

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<div class="worker-card">

<h3><?php echo $row['service_name']; ?></h3>

<p><?php echo $row['description']; ?></p>

<span class="location">
📍 <?php echo $row['location']; ?>
</span>

<p>Contact: <?php echo $row['contact']; ?></p>

<br><br>

<button class="contact-btn">Contact Worker</button>

</div>

<?php
}
?>

</div>

</body>
</html>