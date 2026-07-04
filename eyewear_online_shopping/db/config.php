<?php
$host = 'localhost';
$db   = 'eyewear_store';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_errno) {
    die('DB Connect Error: ' . $conn->connect_error);
}
// set charset
$conn->set_charset('utf8mb4');
?>
