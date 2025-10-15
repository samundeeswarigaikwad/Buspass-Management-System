<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsaid']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {

        $fname = $_POST['fullname'];
        $cnum = $_POST['cnumber'];
        $email = $_POST['email'];
        $itype = $_POST['identitytype'];
        $icnum = $_POST['icnum'];
        $cat = $_POST['category'];
        $source = $_POST['source'];
        $des = $_POST['destination'];
        $fdate = $_POST['fromdate'];
        $tdate = $_POST['todate'];
        $cost = $_POST['cost'];
        $address = $_POST['address'];
        $dob = $_POST['dob'];
        $schoolName = $_POST['schoolname'];
        $organization = $_POST['organization'];

        // If school name is "Government School", set cost to 0
        if ($cat == "Student Bus Pass" && strtolower($schoolName) == "government school") {
            $cost = 0;
        }

        $passnum = mt_rand(100000000, 999999999);
        
        // Profile image upload
        if (!empty($_FILES["propic"]["name"])) {
            $propic = $_FILES["propic"]["name"];
            $extension = strtolower(pathinfo($propic, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "gif");

            if (!in_array($extension, $allowed_extensions)) {
                echo "<script>alert('Invalid format! Only jpg / jpeg / png / gif allowed');</script>";
                exit;
            } else {
                $propic = md5($propic) . time() . "." . $extension;
                move_uploaded_file($_FILES["propic"]["tmp_name"], "images/" . $propic);
            }
        } else {
            $propic = "default.png";  // Set default image if no file uploaded
        }

        $sql = "INSERT INTO tblpass (PassNumber, FullName, ProfileImage, ContactNumber, Email, IdentityType, IdentityCardno, Category, Source, Destination, FromDate, ToDate, Cost, Address, DOB, SchoolName, Organization) 
                VALUES (:passnum, :fname, :propic, :cnum, :email, :itype, :icnum, :cat, :source, :des, :fdate, :tdate, :cost, :address, :dob, :schoolName, :organization)";

        $query = $dbh->prepare($sql);
        $query->bindParam(':passnum', $passnum, PDO::PARAM_STR);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':propic', $propic, PDO::PARAM_STR);
        $query->bindParam(':cnum', $cnum, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':itype', $itype, PDO::PARAM_STR);
        $query->bindParam(':icnum', $icnum, PDO::PARAM_STR);
        $query->bindParam(':cat', $cat, PDO::PARAM_STR);
        $query->bindParam(':source', $source, PDO::PARAM_STR);
        $query->bindParam(':des', $des, PDO::PARAM_STR);
        $query->bindParam(':fdate', $fdate, PDO::PARAM_STR);
        $query->bindParam(':tdate', $tdate, PDO::PARAM_STR);
        $query->bindParam(':cost', $cost, PDO::PARAM_STR);
        $query->bindParam(':address', $address, PDO::PARAM_STR);
        $query->bindParam(':dob', $dob, PDO::PARAM_STR);
        $query->bindParam(':schoolName', $schoolName, PDO::PARAM_STR);
        $query->bindParam(':organization', $organization, PDO::PARAM_STR);

        if ($query->execute()) {
            echo '<script>alert("Pass added successfully!");</script>';
            echo "<script>window.location.href ='add-pass.php'</script>";
        } else {
            echo '<script>alert("Something went wrong. Try again!");</script>';
            print_r($query->errorInfo()); // Print error info if query fails
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bus Pass Management System | Add Pass</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/header.php'); ?>
        <?php include_once('includes/sidebar.php'); ?>
        
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Add Pass</h1>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <form method="post" enctype="multipart/form-data">
                                <div class="form-group"><label>Full Name</label> <input type="text" name="fullname" class="form-control" required></div>
                                <div class="form-group"><label>Profile Image</label> <input type="file" name="propic" class="form-control"></div>
                                <div class="form-group"><label>Contact Number</label> <input type="text" name="cnumber" class="form-control" required></div>
                                <div class="form-group"><label>Email</label> <input type="email" name="email" class="form-control" required></div>
                                <div class="form-group"><label>Address</label> <input type="text" name="address" class="form-control" required></div>
                                <div class="form-group"><label>Date of Birth</label> <input type="date" name="dob" class="form-control" required></div>
                                
                                <div class="form-group"><label>Source</label> <input type="text" name="source" class="form-control" required></div>
                                <div class="form-group"><label>Destination</label> <input type="text" name="destination" class="form-control" required></div>
                                <div class="form-group"><label>From Date</label> <input type="date" name="fromdate" class="form-control" required></div>
                                <div class="form-group"><label>To Date</label> <input type="date" name="todate" class="form-control" required></div>

                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category" id="category" class="form-control" required>
                                        <option value="">Choose Category</option>
                                        <option value="Student Bus Pass">Student Bus Pass</option>
                                        <option value="Route Bus Pass">Route Bus Pass</option>
                                    </select>
                                </div>

                                <div class="form-group" id="schoolField" style="display: none;">
                                    <label>Name of School</label>
                                    <input type="text" name="schoolname" class="form-control">
                                </div>

                                <div class="form-group" id="orgField" style="display: none;">
                                    <label>Working Organization</label>
                                    <input type="text" name="organization" class="form-control">
                                </div>

                                <div class="form-group"><label>Cost</label> <input type="text" name="cost" class="form-control" required></div>

                                <button type="submit" class="btn btn-primary" name="submit">Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("category").addEventListener("change", function() {
            document.getElementById("schoolField").style.display = (this.value === "Student Bus Pass") ? "block" : "none";
            document.getElementById("orgField").style.display = (this.value === "Route Bus Pass") ? "block" : "none";
        });
    </script>
</body>
</html>
