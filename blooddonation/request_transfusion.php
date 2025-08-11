<?php
session_start();
include('config.php');
//connection sa blood transfusion na musulod ang data sa sql
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $hospital_id = $_POST['hospital_id'];
    $blood_quantity = $_POST['blood_quantity'];
    $medical_history = $_POST['medical_history'];

    $sql = "INSERT INTO transfusee (user_id, hospital_id, blood_quantity, medical_history)
            VALUES ('$user_id', '$hospital_id', '$blood_quantity', '$medical_history')";
    if ($conn->query($sql) === TRUE) {
        echo "Blood transfusion request submitted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    {
        header("location: index.html");
        die;
    }
}

?>

