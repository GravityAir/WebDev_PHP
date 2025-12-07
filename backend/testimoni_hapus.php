<?php
include("includes/config.php");

// Cek apakah parameter 'hapus' ada
if (isset($_GET['hapus'])) {
    $testimoniID = $_GET["hapus"];

    $query = mysqli_query($conn, "SELECT testimoni_FOTO FROM testimoni WHERE testimoni_ID = '$testimoniID'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $fileFoto = 'images/' . $data['testimoni_FOTO'];

        if (file_exists($fileFoto) && $data['testimoni_FOTO'] != "") {
            unlink($fileFoto);
        }

        mysqli_query($conn, "DELETE FROM testimoni WHERE testimoni_ID = '$testimoniID'");

        echo "<script>alert('Testimoni berhasil dihapus'); document.location='testimoni.php'</script>";
    } else {
        echo "<script>alert('Testimoni tidak ditemukan');</script>";
    }
} else {
    echo "<script>alert('Akses tidak valid'); document.location='testimoni.php'</script>";
}
?>
