<?php
session_start();
include('config.php');

if ($_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}
// ang admin ang mo update sa status and bloodtype recieved sa donor ug transfusee

// Handle delete requests
if (isset($_POST['delete_donation'])) {
    $transaction_no = $_POST['transaction_no'];
    $stmt = $conn->prepare("DELETE FROM donation WHERE transaction_no = ?");
    $stmt->bind_param("s", $transaction_no);
    if ($stmt->execute()) {
        echo "<script>alert('Donation record deleted successfully.');</script>";
    } else {
        echo "<script>alert('Deleting record unsuccessful.');</script>";
    }
}
// handle delete button sa transfusee
if (isset($_POST['delete_transfusee'])) {
    $transaction_no = $_POST['transaction_no'];
    $stmt = $conn->prepare("DELETE FROM transfusee WHERE transaction_no = ?");
    $stmt->bind_param("s", $transaction_no);
    if ($stmt->execute()) {
        echo "<script>alert('Transfusee record deleted successfully.');</script>";
    } else {
        echo "<script>alert('Deleting record unsuccessful.');</script>";
    }
}

// donation status update button para ma connect sa sql
if (isset($_POST['update_donation_status'])) {
    $transaction_no = $_POST['transaction_no'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE donation SET status = ? WHERE transaction_no = ?");
    $stmt->bind_param("ss", $status, $transaction_no);
    if ($stmt->execute()) {
        echo "<script>alert('Donation status updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating donation status.');</script>";
    }
}
if (isset($_POST['update_donation_date'])) {
    $transaction_no = $_POST['transaction_no'];
    $date = $_POST['date']; // Correct variable name
    
    $stmt = $conn->prepare("UPDATE donation SET date = ? WHERE transaction_no = ?");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error); // Debugging
    }

    $stmt->bind_param("ss", $date, $transaction_no);

    if ($stmt->execute()) {
        echo "<script>alert('Donation date updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating donation date: " . $conn->error . "');</script>";
    }
}
if (isset($_POST['update_donation_time'])) {
    $transaction_no = $_POST['transaction_no'];
    $time = $_POST['time']; // Correct variable name
    
    $stmt = $conn->prepare("UPDATE donation SET time = ? WHERE transaction_no = ?");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error); // Debugging
    }

    $stmt->bind_param("ss", $time, $transaction_no);

    if ($stmt->execute()) {
        echo "<script>alert('Donation time updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating donation time: " . $conn->error . "');</script>";
    }
}
if (isset($_POST['update_transfusee_time'])) {
    $transaction_no = $_POST['transaction_no'];
    $time = $_POST['time']; // Correct variable name
    
    $stmt = $conn->prepare("UPDATE transfusee SET time = ? WHERE transaction_no = ?");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error); // Debugging
    }

    $stmt->bind_param("ss", $time, $transaction_no);

    if ($stmt->execute()) {
        echo "<script>alert('transfusion time updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating transfusion time: " . $conn->error . "');</script>";
    }
}
if (isset($_POST['update_transfusee_date'])) {
    $transaction_no = $_POST['transaction_no'];
    $date = $_POST['date']; // Correct variable name
    
    $stmt = $conn->prepare("UPDATE transfusee SET date = ? WHERE transaction_no = ?");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error); // Debugging
    }

    $stmt->bind_param("ss", $date, $transaction_no);

    if ($stmt->execute()) {
        echo "<script>alert('transfusion date updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating transfusion date: " . $conn->error . "');</script>";
    }
}
//transfusee status update button para ma connect sa sql
if (isset($_POST['update_transfusee_status'])) {
    $transaction_no = $_POST['transaction_no'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE transfusee SET status = ?, bloodtype_received = ? WHERE transaction_no = ?");
    $stmt->bind_param("sis", $status, $bloodtype_received, $transaction_no);
    if ($stmt->execute()) {
        echo "<script>alert('Transfusee record updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating transfusee record.');</script>";
    }
}
//kani kay sa bloodtype recieved sa transfusee na update button para ma connect sa sql
if (isset($_POST['update_transfusee_bloodtype_received'])) {
    $transaction_no = $_POST['transaction_no'];
    $bloodtype_received = $_POST['bloodtype_received']; // Correct variable name
    
    $stmt = $conn->prepare("UPDATE transfusee SET bloodtype_received = ? WHERE transaction_no = ?");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error); // Debugging
    }

    $stmt->bind_param("ss", $bloodtype_received, $transaction_no);

    if ($stmt->execute()) {
        echo "<script>alert('transfusion bloodtype received updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating transfusion bloodtype received: " . $conn->error . "');</script>";
    }
}




// Function to fetch all donation records or otherwise ma butang ang data sa sql
function fetch_donations($conn) {
    $sql = "SELECT donation.transaction_no, donation.user_id, users.fname, users.lname, users.contact_number, users.bloodtype,
                   donation.hospital_id, hospital.hospital_name, donation.status, donation.blood_quantity, donation.medical_history, donation.date, donation.time
            FROM donation 
            JOIN users ON donation.user_id = users.user_id 
            JOIN hospital ON donation.hospital_id = hospital.hospital_id";
    return $conn->query($sql);
}

// Function to fetch all transfusion records or otherwise ma butang ang data sa sql
function fetch_transfusions($conn) {
    $sql = "SELECT transfusee.transaction_no, transfusee.user_id, users.fname, users.lname, users.contact_number, users.bloodtype,
                   transfusee.hospital_id, hospital.hospital_name, transfusee.status, transfusee.blood_quantity, transfusee.bloodtype_received, transfusee.medical_history, transfusee.date, transfusee.time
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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<nav><ul><li><a href="updatedinfo.php">UPDATED INFO</a></li></ul></nav>
<body>
    <h1>Donation List</h1>
    <table border="1">
        <tr>
            <th>Transaction No</th>
            <th>User Name</th>
            <th>Contact</th>
            <th>Blood Type</th>
            <th>Hospital</th>
            <th>Quantity</th>
            <th>Medical History</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $donations = fetch_donations($conn);
        while ($row = $donations->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['transaction_no']}</td>
                    <td>{$row['fname']} {$row['lname']}</td>
                    <td>{$row['contact_number']}</td>
                    <td>{$row['bloodtype']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['blood_quantity']}</td>
                    <td>{$row['medical_history']}</td>
                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='date' name='transaction_no' value='{$row['transaction_no']}'>
                        
                        
                             <button type='submit' name='update_donation_date'>Update</button>
                        </form>
                         
                    </td>
                     <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <select name='time'>
                                <option value='7am-10am' " . ($row['time'] == '7am-10am' ? 'selected' : '') . ">7am-10am</option>
                                <option value='10am-1pm' " . ($row['time'] == '10am-1pm' ? 'selected' : '') . ">10am-1pm</option>
                                <option value='1pm-3pm' " . ($row['time'] == '1pm-3pm' ? 'selected' : '') . ">1pm-3pm</option>
                                <option value='3pm-5pm' " . ($row['time'] == '3pm-5pm' ? 'selected' : '') . ">3pm-5pm</option>
                                <option value='5pm-8pm' " . ($row['time'] == '5pm-8pm' ? 'selected' : '') . ">5pm-8pm</option>

                               
                            </select>
                        
                             <button type='submit' name='update_donation_time'>Update</button>
                        </form>
                         
                    </td>
                     <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <select name='status'>
                                <option value='Approved' " . ($row['status'] == 'Approved' ? 'selected' : '') . ">Approved</option>
                                <option value='Declined' " . ($row['status'] == 'Declined' ? 'selected' : '') . ">Declined</option>
                            </select>
                             <button type='submit' name='update_donation_status'>Update</button>
                        </form>
                         
                    </td>
                   
                    

                    
                    
                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <button type='submit' name='delete_donation'>Delete</button>
                        </form>
                        
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <h1>Transfusee List</h1>
    <table border="1">
        <tr>
            <th>Transaction No</th>
            <th>User Name</th>
            <th>Contact</th>
            <th>Blood Type</th>
            <th>Hospital</th>
            <th>Quantity</th>
            <th>Medical History</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Bloodtype Received</th>
            <th>Action</th>
        </tr>
        <?php
        $transfusions = fetch_transfusions($conn);
        while ($row = $transfusions->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['transaction_no']}</td>
                    <td>{$row['fname']} {$row['lname']}</td>
                    <td>{$row['contact_number']}</td>
                    <td>{$row['bloodtype']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['blood_quantity']}</td>
                    <td>{$row['medical_history']}</td>
                     <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <select name='date'>
                                <option value='December 11 2024' " . ($row['date'] == 'December 11 2024' ? 'selected' : '') . ">December 11 2024</option>
                                <option value='December 12 2024' " . ($row['date'] == 'December 12 2024' ? 'selected' : '') . ">December 12 2024</option>
                                <option value='December 13 2024' " . ($row['date'] == 'December 13 2024' ? 'selected' : '') . ">December 13 2024</option>
                                <option value='December 14 2024' " . ($row['date'] == 'December 14 2024' ? 'selected' : '') . ">December 14 2024</option>
                                <option value='December 15 2024' " . ($row['date'] == 'December 15 2024' ? 'selected' : '') . ">December 15 2024</option>
                                <option value='December 16 2024' " . ($row['date'] == 'December 16 2024' ? 'selected' : '') . ">December 16 2024</option>
                                <option value='December 17 2024' " . ($row['date'] == 'December 17 2024' ? 'selected' : '') . ">December 17 2024</option>
                                <option value='December 18 2024' " . ($row['date'] == 'December 18 2024' ? 'selected' : '') . ">December 18 2024</option>
                            
                            </select>
                        
                             <button type='submit' name='update_transfusee_date'>Update</button>
                        </form>
                         
                    </td>
                     <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <select name='time'>
                                <option value='7am-10am' " . ($row['time'] == '7am-10am' ? 'selected' : '') . ">7am-10am</option>
                                <option value='10am-1pm' " . ($row['time'] == '10am-1pm' ? 'selected' : '') . ">10am-1pm</option>
                                <option value='1pm-3pm' " . ($row['time'] == '1pm-3pm' ? 'selected' : '') . ">1pm-3pm</option>
                                <option value='3pm-5pm' " . ($row['time'] == '3pm-5pm' ? 'selected' : '') . ">3pm-5pm</option>
                                <option value='5pm-8pm' " . ($row['time'] == '5pm-8pm' ? 'selected' : '') . ">5pm-8pm</option>

                               
                            </select>
                        
                             <button type='submit' name='update_transfusee_time'>Update</button>
                        </form>
                         
                    </td>

                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                            <select name='status'>
                                <option value='Approved' " . ($row['status'] == 'Approved' ? 'selected' : '') . ">Approved</option>
                                <option value='Declined' " . ($row['status'] == 'Declined' ? 'selected' : '') . ">Declined</option>
                            </select>
                             <button type='submit' name='update_transfusee_status'>Update</button>
                            </form>
                           
                        </td>
                       
                   
                     <td>
                         <form method='POST' style='display:inline;'>
                            <input type='hidden' name='transaction_no' value='{$row['transaction_no']}'>
                             <select name='bloodtype_received'>
                            <option value='a' " . ($row['bloodtype_received'] == 'a' ? 'selected' : '') . ">a</option>
                            <option value='b' " . ($row['bloodtype_received'] == 'b' ? 'selected' : '') . ">b</option>
                            <option value='a-' " . ($row['bloodtype_received'] == 'a-' ? 'selected' : '') . ">a-</option>
                            <option value='a+' " . ($row['bloodtype_received'] == 'a+' ? 'selected' : '') . ">a+</option>
                            <option value='b-' " . ($row['bloodtype_received'] == 'b-' ? 'selected' : '') . ">b-</option>
                            <option value='b+' " . ($row['bloodtype_received'] == 'b+' ? 'selected' : '') . ">b+</option>
                            <option value='ab' " . ($row['bloodtype_received'] == 'ab' ? 'selected' : '') . ">ab</option>
                            <option value='ab-' " . ($row['bloodtype_received'] == 'ab-' ? 'selected' : '') . ">ab-</option>
                            <option value='ab+' " . ($row['bloodtype_received'] == 'ab+' ? 'selected' : '') . ">ab+</option>
                            <option value='o' " . ($row['bloodtype_received'] == 'o' ? 'selected' : '') . ">o</option>
                            <option value='o-' " . ($row['bloodtype_received'] == 'o-' ? 'selected' : '') . ">o-</option>
                            <option value='o+' " . ($row['bloodtype_received'] == 'o+' ? 'selected' : '') . ">o+</option>
                                                              
                            </select>
                            <button type='submit' name='update_transfusee_bloodtype_received'>Update</button>

                            
                            </form>
                          


                    </td>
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
</body>
</html>
