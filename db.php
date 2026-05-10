<?php
$conn = new mysqli("localhost", "root", "", "mysite");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>