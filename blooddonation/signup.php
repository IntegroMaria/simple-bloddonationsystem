<?php
session_start();
include('config.php');
//intro ni para maka access ka sa among dbms or sa system
//need mo sign up para maka donate and transfusee a blood(wrong grammar)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $role = $_POST['role'];
    $bloodtype = $_POST['bloodtype'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(!empty($email) && !empty($password) && !is_numeric($email))
    {

    $sql = "INSERT INTO users (fname, lname, contact_number, address, gender, role, bloodtype, email, password) 
            VALUES ('$fname', '$lname', '$contact_number', '$address', '$gender', '$role', '$bloodtype', '$email', '$password')";

mysqli_query ($conn, $sql);
echo "<script type= 'text/jacascript'> alert ('Successfully registered')</script>";
}
else{
 echo "<script type= 'text/jacascript'> alert ('Please Enter Valid Data')</script>";
}
header('login.php');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<form action="" method="POST">
    <input type="text" name="fname" placeholder="First Name" required><br>
    <input type="text" name="lname" placeholder="Last Name" required><br>
    <input type="text" name="contact_number" placeholder="Contact_Number" required><br>
    <input type="text" name="address" placeholder="Address" required><br>
    <select name="gender" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select><br>
    <select name="role" required>
        <option value="donor">Donor</option>
        <option value="transfusee">Transfusee</option>
    </select><br>
    <select name="bloodtype" required><br>
    <option value="a">a</option>
    <option value="b">b</option>
    <option value="a-">a-</option>
    <option value="a+">a+</option>
    <option value="b-">b-</option>
    <option value="b+">b+</option>
    <option value="ab">ab</option>
    <option value="ab-">ab-</option>
    <option value="ab+">ab+</option>
    <option value="o">o</option>
    <option value="o-">o-</option>
    <option value="o+">o+</option>
    </select>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Sign Up</button>
</form>
<p class="ab">---------or---------</p>
<p class="ab">Already had an Account? <a href="login.php">LogIn Here</a></p>
    </div>
</body>
</html>