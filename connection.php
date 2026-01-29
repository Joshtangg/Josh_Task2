<?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "ibabao_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM usertbl";
$result = $conn->query($sql);
?>