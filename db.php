


<?php
$host = "localhost";
$user = "root";
$pass = "";             
$db   = "dynamic_forms";
$port = 3307;            

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>
