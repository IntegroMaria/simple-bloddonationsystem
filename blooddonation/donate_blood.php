<?php
session_start();
include('config.php');
//kani kay sa blood donation na ma sulod ang data sa sql
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $hospital_id = $_POST['hospital_id'];
    $blood_quantity = $_POST['blood_quantity'];
    $medical_history = $_POST['medical_history'];

    $sql = "INSERT INTO donation (user_id, hospital_id,  blood_quantity, medical_history)
            VALUES ('$user_id', '$hospital_id',  '$blood_quantity', '$medical_history')";
    if ($conn->query($sql) === TRUE) {
        echo "Blood donation request submitted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
{
    header("location: index.html");
    die;
}
?>
