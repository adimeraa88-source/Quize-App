<?php
session_start();
include "Database.php";

// Only admin
if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM Question WHERE ID=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: admin.php");
    } else {
        echo "Error deleting!";
    }
}
?>