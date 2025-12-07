<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$kodekecamatan = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM kecamatan WHERE kecamatan_KODE = '$kodekecamatan'");
$row_edit = mysqli_fetch_array($edit);

$datakabupaten = mysqli_query($conn, "SELECT * FROM kabupaten");

if (isset($_POST['Ubah'])) {
    $kodekecamatan = $_POST['inputKODE'];
    $kecamatanNAMA = $_POST['inputNAMA'];
    $kabupatenKODE = $_POST['inputKABUPATEN'];

    mysqli_query($conn, "UPDATE kecamatan SET kecamatan_NAMA = '$kecamatanNAMA', 
        kabupaten_KODE = '$kabupatenKODE' WHERE kecamatan_KODE = '$kodekecamatan'");

    header("Location: kecamatan.php");
}
?>

<?php include("includes/head.php") ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Edit Kecamatan</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="kecamatan.php">Kecamatan</a></li>
                        <li class="breadcrumb-item active">Edit Kecamatan</li>
                    </ol>
                </div>

                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="kodekecamatan" class="col-sm-2 col-form-label">Kode Kecamatan</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="kodekecamatan" name="inputKODE" value="<?= $row_edit["kecamatan_KODE"] ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kecamatanNAMA" class="col-sm-2 col-form-label">Nama Kecamatan</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="kecamatanNAMA" name="inputNAMA" value="<?= $row_edit["kecamatan_NAMA"] ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kabupatenKODE" class="col-sm-2 col-form-label">Kabupaten</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kabupatenKODE" name="inputKABUPATEN" required>
                                        <option value="<?= $row_edit["kabupaten_KODE"] ?>"></option>
                                        <?php while ($row = mysqli_fetch_array($datakabupaten)) { ?>
                                            <option value="<?= $row["kabupaten_KODE"] ?>">
                                                <?= $row["kabupaten_KODE"] ?> -
                                                <?= $row["kabupaten_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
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