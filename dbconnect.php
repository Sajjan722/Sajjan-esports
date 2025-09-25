<?php
// dbconnect.php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "uk esports";
$port=3307;
$conn = new mysqli($host, $user, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>