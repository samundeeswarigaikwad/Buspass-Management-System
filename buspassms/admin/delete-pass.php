<?php
session_start();
include('includes/dbconnection.php');

if (isset($_GET['delid'])) {
    $id = intval($_GET['delid']); // Ensure it's an integer for security
    $sql = "DELETE FROM tblpass WHERE ID = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);

    if ($query->execute()) {
        header("Location: http://localhost/Buspassmanagementsystem/buspassms/admin/manage-pass.php"); // Redirect after deletion
        exit();
    } else {
        echo "Error: Could not delete record.";
    }
}
?>
