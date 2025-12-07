<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodekabupaten = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM kabupaten WHERE kabupaten_KODE = '$kodekabupaten'");
    header('Location: kabupaten.php');
}
?>
