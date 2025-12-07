<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodeDestinasi = $_GET["hapus"];

    $query = mysqli_query($conn, "SELECT destinasi_FOTO FROM destinasi WHERE destinasi_ID = '$kodeDestinasi'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $fileFoto = 'images/' . $data['destinasi_FOTO'];

        if (file_exists($fileFoto) && $data['destinasi_FOTO'] != "") {
            unlink($fileFoto);
        }

        mysqli_query($conn, "DELETE FROM destinasi WHERE destinasi_ID = '$kodeDestinasi'");

        echo "<script>alert('Destinasi berhasil dihapus'); document.location='destinasi.php'</script>";
    } else {
        echo "<script>alert('Destinasi tidak ditemukan');</script>";
    }
}
?>
