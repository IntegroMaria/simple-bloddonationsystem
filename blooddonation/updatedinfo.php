<?php
session_start();
include('config.php');

function fetch_donations($conn) {
    $sql = "SELECT donation.transaction_no, donation.user_id, users.fname, users.lname, users.contact_number, users.bloodtype,
                   donation.hospital_id, hospital.hospital_name, donation.status, donation.blood_quantity, donation.medical_history, donation.date, donation.time, hospital.hospital_address
            FROM donation 
            JOIN users ON donation.user_id = users.user_id 
            JOIN hospital ON donation.hospital_id = hospital.hospital_id";
    return $conn->query($sql);
}

function fetch_transfusions($conn) {
    $sql = "SELECT transfusee.transaction_no, transfusee.user_id, users.fname, users.lname, users.contact_number, users.bloodtype,
                   transfusee.hospital_id, hospital.hospital_name, transfusee.status, transfusee.blood_quantity, transfusee.bloodtype_received, transfusee.medical_history, transfusee.date, transfusee.time, hospital.hospital_address
            FROM transfusee 
            JOIN users ON transfusee.user_id = users.user_id 
            JOIN hospital ON transfusee.hospital_id = hospital.hospital_id";
    return $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Updated Info</title>
</head>
<body>
<h1>Donation List</h1>
    <table border="1">
        <tr>
            <th>Transaction No</th>
            <th>User Id</th>
            <th>User Name</th>
            <th>Contact</th>
            <th>Blood Type</th>
            <th>Hospital</th>
            <th>Hospital Address</th>
            <th>Blood Quantity</th>
            <th>Medical History</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
        </tr>
        <?php
        $donations = fetch_donations($conn);
        while ($row = $donations->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['transaction_no']}</td>
                    <td>{$row['user_id']}</td>
                    <td>{$row['fname']} {$row['lname']}</td>
                    <td>{$row['contact_number']}</td>
                    <td>{$row['bloodtype']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['hospital_address']}</td>
                    <td>{$row['blood_quantity']}</td>
                    <td>{$row['medical_history']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['status']}</td>
                    </tr>";
                }
                ?>
    </table>
    <h1>Transfusion List</h1>
    <table border="1">
        <tr>
            <th>Transaction No</th>
            <th>User Id</th>
            <th>User Name</th>
            <th>Contact</th>
            <th>Blood Type</th>
            <th>Hospital</th>
            <th>Hospital Address</th>
            <th>Blood Quantity</th>
            <th>Medical History</th>
            <th>Date</th>
            <th>Time</th>
            <th>Bloodtype Received</th>
            <th>Status</th>
        </tr>
        <?php
        $transfusions = fetch_transfusions($conn);
        while ($row = $transfusions->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['transaction_no']}</td>
                    <td>{$row['user_id']}</td>
                    <td>{$row['fname']} {$row['lname']}</td>
                    <td>{$row['contact_number']}</td>
                    <td>{$row['bloodtype']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['hospital_address']}</td>
                    <td>{$row['blood_quantity']}</td>
                    <td>{$row['medical_history']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['bloodtype_received']}</td>
                    <td>{$row['status']}</td>
                    </tr>";
                }
                ?>
    </table>
                    
</body>
</html>