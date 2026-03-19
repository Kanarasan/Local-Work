<?php
$conn = mysqli_connect("localhost","root","","service_finder");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>