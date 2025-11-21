<?php
$servername = "quickloan.c182eu6wc7j1.eu-west-2.rds.amazonaws.com";
$username = "admin";
$password = "rootRoot123";
$dbname = "quickloan_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>