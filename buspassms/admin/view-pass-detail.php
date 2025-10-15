<?php  
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsaid']) == 0) {  
    header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus Pass Management System | Pass Details</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />

    <script type="text/javascript">     
        function PrintDiv() {    
            var divToPrint = document.getElementById('divToPrint');
            var popupWin = window.open('', '_blank', 'width=500,height=500');
            popupWin.document.open();
            popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
        }
    </script>
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/header.php'); ?>
        <?php include_once('includes/sidebar.php'); ?>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Pass Details</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row" id="divToPrint">
                                <div class="col-lg-12">
                                   <?php
                                   $vid = $_GET['viewid'];
                                   $sql = "SELECT * FROM tblpass WHERE ID = :vid";
                                   $query = $dbh->prepare($sql);
                                   $query->bindParam(':vid', $vid, PDO::PARAM_INT);
                                   $query->execute();
                                   $results = $query->fetchAll(PDO::FETCH_OBJ);
                                   if ($query->rowCount() > 0) {
                                       foreach ($results as $row) {
                                           $mobileNumber = htmlentities($row->ContactNumber);
                                   ?>
                                    <table border="1" class="table table-bordered"> 
                                        <tr align="center">
                                            <td colspan="6" style="font-size:20px;color:blue">
                                                Pass ID: <?php echo htmlentities($row->PassNumber); ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Category</th>
                                            <td colspan="3"><?php echo htmlentities($row->Category); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Full Name</th>
                                            <td colspan="3"><?php echo htmlentities($row->FullName); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Photo</th>
                                            <td colspan="3"><img src="images/<?php echo htmlentities($row->ProfileImage); ?>" width="50" height="50"></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile Number</th>
                                            <td><?php echo $mobileNumber; ?></td>
                                            <th>Email</th>
                                            <td><?php echo htmlentities($row->Email); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Address</th>
                                            <td><?php echo htmlentities($row->Address); ?></td>
                                            <th>Date of Birth</th>
                                            <td><?php echo htmlentities($row->DOB); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Source</th>
                                            <td><?php echo htmlentities($row->Source); ?></td>
                                            <th>Destination</th>
                                            <td><?php echo htmlentities($row->Destination); ?></td>
                                        </tr>
                                        <tr>
                                            <th>From Date</th>
                                            <td><?php echo htmlentities($row->FromDate); ?></td>
                                            <th>To Date</th>
                                            <td><?php echo htmlentities($row->ToDate); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Cost</th>
                                            <td><?php echo htmlentities($row->Cost); ?></td>
                                            <th>Pass Creation Date</th>
                                            <td><?php echo htmlentities($row->PasscreationDate); ?></td>
                                        </tr>

                                        <!-- QR Code Row (Generated Dynamically) -->
                                        <tr>
                                            <th>QR Code</th>
                                            <td colspan="3">
                                                <div id="qrcode"></div>
                                            </td>
                                        </tr>
                                    </table>
                                    <p style="text-align: center;font-size: 20px;color: red">
                                        <input type="button" value="Print" onclick="PrintDiv();" />
                                    </p>
                                   <?php } } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/plugins/jquery-1.10.2.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <script src="assets/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="assets/plugins/pace/pace.js"></script>
    <script src="assets/scripts/siminta.js"></script>

    <!-- QR Code JS Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <script>
        var mobileNumber = "<?php echo $mobileNumber; ?>";
        var qrcode = new QRCode(document.getElementById("qrcode"), {
            text: mobileNumber, // QR Code contains the mobile number
            width: 128,
            height: 128
        });
    </script>

</body>
</html>
<?php } ?>