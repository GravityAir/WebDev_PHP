<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodedestinasiwisata = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM destinasiwisata WHERE destinasi_KODE = '$kodedestinasiwisata'");
    header('Location: destinasiwisata.php');
}
?>
