<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodekecamatan = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM kecamatan WHERE kecamatan_KODE = '$kodekecamatan'");
    header('Location: kecamatan.php');
}
?>
