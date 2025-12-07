<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $judul = $_GET["hapus"];

    mysqli_query($conn, "DELETE FROM y WHERE y_JUDUL = '$judul'");
    header('location:y.php');
}
?>
