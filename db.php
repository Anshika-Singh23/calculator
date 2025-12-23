<?php
error_reporting(E_ALL);
ini_set("display errors",1);
?>
<?php
$server = "localhost";
$user = "root";
$pass = "";

// CONNECT TO MYSQL
$conn = new mysqli($server, $user, $pass);

// CREATE DATABASE
$conn->query("CREATE DATABASE IF NOT EXISTS calcu");

// CONNECT TO DATABASE
$conn = new mysqli($server, $user, $pass, "calcu");

// CREATE TABLE FOR HISTORY
$conn->query("
CREATE TABLE IF NOT EXISTS history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expression VARCHAR(255),
    result VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
