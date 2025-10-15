<?php
session_start();
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password

    // Check if username, email, or mobile already exists
    $sql = "SELECT * FROM tblusers WHERE UserName=:username OR Email=:email OR MobileNumber=:mobile";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        echo "<script>alert('Username, Email, or Mobile Number already exists!');</script>";
    } else {
        // Insert new user
        $sql = "INSERT INTO tblusers (FullName, UserName, MobileNumber, Email, Password) 
                VALUES (:fullname, :username, :mobile, :email, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fullname', $fullname, PDO::PARAM_STR);
        $query->bindParam(':username', $username, PDO::PARAM_STR);
        $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        
        if ($query->execute()) {
            echo "<script>alert('Registration successful! You can now login.');</script>";
            echo "<script>window.location.href ='login.php';</script>";
        } else {
            echo "<script>alert('Something went wrong. Try again!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Bus Pass Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h2>User Registration</h2>
    <form method="post">
        <label>Full Name</label>
        <input type="text" name="fullname" required>
        
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="submit">Register</button>
    </form>
</body>
</html>
