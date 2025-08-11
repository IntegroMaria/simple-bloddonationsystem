<?php
session_start();
include('config.php');
// mao ni diri makita sa mga users na approved or declined ba sila sa donation or transfusion
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
    }

    $user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if (isset($_POST['delete_donation'])) {
    $transaction_no = $_POST['transaction_no'];
    $stmt = $conn->prepare("DELETE FROM donation WHERE transaction_no = ?");
    $stmt->bind_param("s", $transaction_no);
    if ($stmt->execute()) {
        echo "<script>alert('Donation record deleted successfully.');</script>";
    } else {
        echo "<script>alert('Error deleting donation record.');</script>";
    }
}

if (isset($_POST['delete_transfusee'])) {
    $transaction_no = $_POST['transaction_no'];
    $stmt = $conn->prepare("DELETE FROM transfusee WHERE transaction_no = ?");
    $stmt->bind_param("s", $transaction_no);
    if ($stmt->execute()) {
        echo "<script>alert('Transfusee record deleted successfully.');</script>";
    } else {
        echo "<script>alert('Error deleting transfusee record.');</script>";
    }
}

function fetch_donations($conn, $user_id) {
    $sql = "SELECT donation.transaction_no, hospital.hospital_name, donation.status, donation.blood_quantity, users.bloodtype, donation.medical_history, hospital.hospital_address, donation.date, donation.time, users.user_id, hospital.hospital_address
            FROM donation 
           JOIN users ON donation.user_id = users.user_id 
            JOIN hospital ON donation.hospital_id = hospital.hospital_id
            WHERE donation.user_id = '$user_id' "
            ;
    return $conn->query($sql);
}

function fetch_transfusions($conn, $user_id) {
    $sql = "SELECT transfusee.transaction_no, hospital.hospital_name, transfusee.status, transfusee.blood_quantity, transfusee.bloodtype_received, users.bloodtype, transfusee.medical_history, hospital.hospital_address, transfusee.date, transfusee.time, users.user_id, hospital.hospital_address
            FROM transfusee 
             JOIN users ON transfusee.user_id = users.user_id 
            JOIN hospital ON transfusee.hospital_id = hospital.hospital_id 
            WHERE transfusee.user_id = '$user_id' "
            ;
    return $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="userrs.css">
</head>
<body>
    

<?php if ($role == 'donor') : ?>
    <table border="1">
        <tr>
            <th>Transaction No</th>
            <th>User Id</th>
            <th>Hospital Name</th>
            <th>Hospital Address</th>
            <th>Blood Quantity</th>
            <th>Blood Type</th>
            <th>Medical History</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
            
        </tr>
        <?php
        $donations = fetch_donations($conn, $user_id);
        while ($row = $donations->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['transaction_no']}</td>
                    <td>{$row['user_id']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['hospital_address']}</td>
                    <td>{$row['blood_quantity']}</td>
                    <td>{$row['bloodtype']}</td>
                    <td>{$row['medical_history']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['status']}</td>

                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <button type='submit' name='delete_donation'>Delete</button>
                        </form>
                        
                    </td>
                  </tr>";
        }
        
        ?>
         <?php elseif ($role == 'transfusee') :
        
        ?>
    </table>
    <table border="1">
        <tr>
            <th>Transaction No</th>
            <th>User Id</th>
            <th>Hospital Name</th>
            <th>Hospital Address</th>
            <th>Blood Quantity</th>
            <th>Blood Type</th>
            <th>Medical History</th>
            <th>Bloodtype Received </th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
            
        </tr>
        <?php
        $transfusions = fetch_transfusions($conn, $user_id);
        while ($row = $transfusions->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['transaction_no']}</td>
                    <td>{$row['user_id']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['hospital_address']}</td>
                    <td>{$row['blood_quantity']}</td>
                    <td>{$row['bloodtype']}</td>
                    <td>{$row['medical_history']}</td>
                    <td>{$row['bloodtype_received']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['status']}</td>

                      <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <button type='submit' name='delete_transfusee'>Delete</button>
                        </form>
                    
                    </td>
                  </tr>";
        }
        
        ?>
        </table>
        
        <?php endif; ?>
        </body>
        </html>