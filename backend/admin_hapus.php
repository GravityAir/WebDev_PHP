<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $adminID = $_GET["hapus"];

    mysqli_query($conn, "DELETE FROM admin WHERE admin_ID = '$adminID'");
    header('location:admin.php');
}
?>
