<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch donations for donors
function fetch_donations($conn, $user_id) {
    $sql = "SELECT donation.transaction_no, hospital.hospital_name, donation.status, donation.blood_quantity 
            FROM donation 
            JOIN hospital ON donation.hospital_id = hospital.hospital_id 
            WHERE donation.user_id = '$user_id'";
    return $conn->query($sql);
}

// Fetch transfusions for transfusees
function fetch_transfusions($conn, $user_id) {
    $sql = "SELECT transfusee.transaction_no, hospital.hospital_name, transfusee.status, transfusee.blood_quantity 
            FROM transfusee 
            JOIN hospital ON transfusee.hospital_id = hospital.hospital_id 
            WHERE transfusee.user_id = '$user_id'";
    return $conn->query($sql);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<?php if ($role == 'donor') : ?>
    
      
    </table>

    <h3>Request to Donate Blood</h3>
    <form method="POST" action="donate_blood.php">
        <label for="hospital_id">Select Hospital:</label><br>
        <select name="hospital_id" required>
            <?php
            // Fetch hospitals to allow the donor to choose where to donate naa dri katong mamili kag hospital chuchu
            $sql = "SELECT hospital_id, hospital_name FROM hospital";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['hospital_id'] . "'>" . $row['hospital_name'] . "</option>";
            }
            ?>
            
        </select><br>
        <label for="blood_quantity">Blood Quantity (in units):</label><br>
        <input type="number" name="blood_quantity" required><br>
        <label for="medical_history">Medical History:</label><br>
        <textarea name="medical_history"></textarea><br>
        <button type="submit" name="donate_blood">Donate Blood</button>
    </form>

<?php elseif ($role == 'transfusee') : ?>
    
       
    </table>

    <h3>Request a Blood Transfusion</h3>
    <form method="POST" action="request_transfusion.php">
        <label for="hospital_id">Select Hospital:</label><br>
        <select name="hospital_id" required>
            <?php
            // Fetch hospitals to allow the transfusee to choose a hospital for transfusion
            $sql = "SELECT hospital_id, hospital_name FROM hospital";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['hospital_id'] . "'>" . $row['hospital_name'] . "</option>";
            }
            ?>
        </select><br>
        <label for="blood_quantity">Blood Quantity (in units):</label><br>
        <input type="number" name="blood_quantity" required><br>
        <label for="medical_history">Medical History:</label><br>
        <textarea name="medical_history"></textarea><br>
        <button type="submit" name="request_transfusion">Request Transfusion</button>
    </form>

<?php else : ?>
    <!-- If the role is neither donor nor transfusee, redirect to login -->
    <p>You do not have access to this page. Please log in again.</p>
    <a href="login.php">Login</a>
<?php endif; ?>


</body>
</html>
