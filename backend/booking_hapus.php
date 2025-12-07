<?php
include("includes/config.php");

// Cek apakah parameter 'hapus' ada
if (isset($_GET['hapus'])) {
    $bookingNama = $_GET["hapus"];

    $query = mysqli_query($conn, "SELECT booking_FOTO FROM booking WHERE booking_JUDUL = '$bookingNama'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $fileFoto = 'images/' . $data['booking_FOTO'];

        if (file_exists($fileFoto) && $data['booking_FOTO'] != "") {
            unlink($fileFoto);
        }

        mysqli_query($conn, "DELETE FROM booking WHERE booking_JUDUL = '$bookingNama'");

        echo "<script>alert('Booking berhasil dihapus'); document.location='booking.php'</script>";
    } else {
        echo "<script>alert('Booking tidak ditemukan'); document.location='booking.php'</script>";
    }
} else {
    echo "<script>alert('Akses tidak valid'); document.location='booking.php'</script>";
}
?>
