<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blood_donation_system";

//connection sa atong server sa sql 
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
