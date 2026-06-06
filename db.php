<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "medcare";

$conn = new mysqli("localhost", "root", "", "medcare");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>