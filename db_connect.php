<?php

$servername = "localhost";
$username   = "u307194280_lozanolpg";
$password   = "oPoNg12@@";
$database   = "u307194280_lpg"; 

$conn = mysqli_connect($servername, $username, $password, $database);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (!mysqli_set_charset($conn, "utf8mb4")) {
    die("Error loading character set utf8mb4: " . mysqli_error($conn));
}
?>
