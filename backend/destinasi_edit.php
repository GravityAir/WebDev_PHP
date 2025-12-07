<?php
include("includes/config.php");

$kodeDestinasi = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM destinasi WHERE destinasi_ID = '$kodeDestinasi'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['Ubah'])) {
    $destinasiID = $_POST['inputID'];
    $destinasiNAMA = $_POST['inputNAMA'];
    $destinasiALAMAT = $_POST['inputALAMAT'];
    $destinasiTRIP = $_POST['inputTRIP'];
    $kategoriKODE = $_POST['kategoriID'];
    $kabupatenKODE = $_POST['kabupatenID'];

    $namafoto = $_FILES['fotodestinasi']['name'];
    $file_tmp = $_FILES["fotodestinasi"]["tmp_name"];

    $extension = pathinfo($namafoto, PATHINFO_EXTENSION);
    $formatted_filename = $destinasiID . "." . $extension;

    if ($namafoto == "") {
        mysqli_query($conn, "UPDATE destinasi SET destinasi_NAMA = '$destinasiNAMA', 
        destinasi_ALAMAT = '$destinasiALAMAT', 
        destinasi_TRIP = '$destinasiTRIP', 
        kategori_ID = '$kategoriKODE', 
        kabupaten_ID = '$kabupatenKODE' WHERE destinasi_ID = '$destinasiID'");
    } else {
        move_uploaded_file($file_tmp, 'images/' . $formatted_filename);
        mysqli_query($conn, "UPDATE destinasi SET destinasi_NAMA = '$destinasiNAMA', 
        destinasi_ALAMAT = '$destinasiALAMAT', 
        destinasi_TRIP = '$destinasiTRIP', 
        kategori_ID = '$kategoriKODE', 
        kabupaten_KODE = '$kabupatenKODE', 
        destinasi_FOTO = '$formatted_filename' WHERE destinasi_ID = '$destinasiID'");
    }
    header("location: destinasi.php");
}

$datakategori = mysqli_query($conn, "SELECT * FROM kategori");
$datakabupaten = mysqli_query($conn, "SELECT * FROM kabupaten");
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
                        <li class="breadcrumb-item active">Edit Destinasi</li>
                    </ol>
                </div>
                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="destinasiID" class="col-sm-2 col-form-label">Kode Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiID" name="inputID" value="<?= $row_edit["destinasi_ID"] ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiNAMA" class="col-sm-2 col-form-label">Nama Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiNAMA" name="inputNAMA" value="<?= $row_edit["destinasi_NAMA"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiALAMAT" class="col-sm-2 col-form-label">Alamat Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiALAMAT" name="inputALAMAT" value="<?= $row_edit["destinasi_ALAMAT"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiTRIP" class="col-sm-2 col-form-label">Trip Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiTRIP" name="inputTRIP" value="<?= $row_edit["destinasi_TRIP"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kategoriID" class="col-sm-2 col-form-label">Kode Kategori</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kategoriID" name="kategoriID">
                                        <option><?= $row_edit["kategori_ID"] ?></option>
                                        <?php while ($row = mysqli_fetch_array($datakategori)) { ?>
                                            <option value="<?= $row["kategori_ID"] ?>">
                                                <?= $row["kategori_ID"] ?> - <?= $row["kategori_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kabupatenID" class="col-sm-2 col-form-label">Kode Kabupaten</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kabupatenID" name="kabupatenID">
                                        <option><?= $row_edit["kabupaten_ID"] ?></option>
                                        <?php while ($row = mysqli_fetch_array($datakabupaten)) { ?>
                                            <option value="<?= $row["kabupaten_KODE"] ?>">
                                                <?= $row["kabupaten_KODE"] ?> - <?= $row["kabupaten_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="file" class="col-sm-2 col-form-label">Foto Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="file" name="fotodestinasi">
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