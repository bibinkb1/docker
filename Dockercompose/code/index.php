<?php
$mysqli = new mysqli("mysql", "myuser", "mypassword", "mydb");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
echo "Connected to MySQL 5.9 successfully!";
?>

