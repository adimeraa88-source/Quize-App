<?php
$servername = "localhost";
$username = "root";
$password = "Adi@Man08";
$db_name = "Quize_App_Site";

// Create connection
$conn = new mysqli($servername, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    //echo "Connection Successfully!";
}
?>