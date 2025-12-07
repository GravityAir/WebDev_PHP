<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodeProvinsi = $_GET["hapus"];

    mysqli_query($conn, "DELETE FROM provinsi WHERE provinsi_KODE = '$kodeProvinsi'");
    header('location:provinsi.php');
}

?>
