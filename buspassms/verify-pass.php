<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsaid']) == 0) {
    header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bus Pass Management System | Verify Pass</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />

    <!-- Include QR Code Scanner Library -->
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/header.php'); ?>
        <?php include_once('includes/sidebar.php'); ?>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Verify Pass</h1>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <h4>Scan the QR Code</h4>
                            <div id="reader" style="width: 300px;"></div>
                            <br>
                            <form method="post">
                                <div class="form-group">
                                    <label>Pass Number</label>
                                    <input type="text" name="passnumber" id="passnumber" class="form-control" required readonly>
                                </div>
                                <button type="submit" class="btn btn-primary" name="verify">Verify</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_POST['verify'])) {
                $passnum = $_POST['passnumber'];
                $sql = "SELECT * FROM tblpass WHERE PassNumber = :passnum";
                $query = $dbh->prepare($sql);
                $query->bindParam(':passnum', $passnum, PDO::PARAM_STR);
                $query->execute();
                $result = $query->fetch(PDO::FETCH_OBJ);

                if ($result) {
            ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <h4>Pass Details</h4>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Full Name</th>
                                            <td><?php echo htmlentities($result->FullName); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Category</th>
                                            <td><?php echo htmlentities($result->Category); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Source</th>
                                            <td><?php echo htmlentities($result->Source); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Destination</th>
                                            <td><?php echo htmlentities($result->Destination); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Valid From</th>
                                            <td><?php echo htmlentities($result->FromDate); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Valid Until</th>
                                            <td><?php echo htmlentities($result->ToDate); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Cost</th>
                                            <td><?php echo htmlentities($result->Cost); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                } else {
                    echo '<div class="alert alert-danger">Invalid or Expired Pass!</div>';
                }
            }
            ?>

        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/plugins/jquery-1.10.2.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <script src="assets/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="assets/plugins/pace/pace.js"></script>
    <script src="assets/scripts/siminta.js"></script>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            document.getElementById("passnumber").value = decodedText;
        }

        function onScanFailure(error) {
            console.warn(`QR Code scan error: ${error}`);
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: 250 }
        );
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
</body>

</html>
<?php } ?>
