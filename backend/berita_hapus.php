<?php
include("includes/config.php");

if (isset($_GET['hapus'])) {
    $kodeberita = $_GET["hapus"];

    $query = mysqli_query($conn, "SELECT berita_FOTO FROM berita WHERE berita_ID = '$kodeberita'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $fileFoto = 'images/' . $data['berita_FOTO'];

        if (file_exists($fileFoto) && $data['berita_FOTO'] != "") {
            unlink($fileFoto);
        }

        mysqli_query($conn, "DELETE FROM berita WHERE berita_ID = '$kodeberita'");
        echo "<script>alert('DATA BERHASIL DIHAPUS'); document.location='berita.php'</script>";
    } else {
        echo "<script>alert('Data tidak ditemukan');</script>";
    }
}
?>
