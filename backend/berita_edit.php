<!DOCTYPE html>
<html>

<?php
include("includes/config.php");

$kodeberita = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM berita WHERE berita_ID = '$kodeberita'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['Ubah'])) {
    $beritaID = $_POST['inputID'];
    $beritaJUDUL = $_POST['inputJUDUL'];
    $beritaISI = $_POST['inputISI'];
    $beritaSUMBER = $_POST['inputSUMBER'];
    $kategoriKODE = $_POST['kategoriID'];

    $namafoto = $_FILES['fotoberita']['name'];
    $file_tmp = $_FILES["fotoberita"]["tmp_name"];

    $extension = pathinfo($namafoto, PATHINFO_EXTENSION);
    $formatted_filename = $beritaID . "." . $extension;

    if ($namafoto == "") {
        mysqli_query($conn, "UPDATE berita SET berita_JUDUL = '$beritaJUDUL', 
        berita_ISI = '$beritaISI', 
        berita_SUMBER = '$beritaSUMBER', 
        kategori_ID = '$kategoriKODE' WHERE berita_ID = '$beritaID'");
    } else {
        move_uploaded_file($file_tmp, 'images/' . $formatted_filename);
        mysqli_query($conn, "UPDATE berita SET berita_JUDUL = '$beritaJUDUL', 
        berita_ISI = '$beritaISI', 
        berita_SUMBER = '$beritaSUMBER', 
        kategori_ID = '$kategoriKODE', 
        berita_FOTO = '$formatted_filename' WHERE berita_ID = '$beritaID'");
    }
    header("location: berita.php");
}

$datakategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<?php include("includes/head.php") ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Edit Berita</li>
                    </ol>
                </div>
                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="beritaID" class="col-sm-2 col-form-label">Kode Berita</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="beritaID" name="inputID" value="<?= $row_edit["berita_ID"] ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="beritaJUDUL" class="col-sm-2 col-form-label">Judul Berita Wisata</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="beritaJUDUL" name="inputJUDUL" value="<?= $row_edit["berita_JUDUL"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="beritaISI" class="col-sm-2 col-form-label">Isi Berita Wisata</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="beritaISI" name="inputISI" value="<?= $row_edit["berita_ISI"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="beritaSUMBER" class="col-sm-2 col-form-label">Sumber Berita</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="beritaSUMBER" name="inputSUMBER" value="<?= $row_edit["berita_SUMBER"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kategoriID" class="col-sm-2 col-form-label">Kode Kategori</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kategoriID" name="kategoriID">
                                        <option><?= $row_edit["kategori_ID"] ?></option>
                                        <?php while ($row = mysqli_fetch_array($datakategori)) { ?>
                                            <option value="<?= $row["kategori_ID"] ?>">
                                                <?= $row["kategori_ID"] ?>
                                                <?= $row["kategori_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="file" class="col-sm-2 col-form-label">Foto Berita</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="file" name="fotoberita">
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-10">
                                    <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                                    <input type="reset" class="btn btn-danger" value="Batal">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-1"></div>
                </div>
            </main>
            <?php include "includes/footer.php" ?>
        </div>
    </div>
    <?php include "includes/jsscript.php" ?>
</body>

</html>