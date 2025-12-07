<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodeKategori = $_GET["hapus"];

    mysqli_query($conn, "DELETE FROM kategori WHERE kategori_ID = '$kodeKategori'");
    header('location:kategori.php');
}

?>
