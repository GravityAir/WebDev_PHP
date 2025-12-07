<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$kodekabupaten = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM kabupaten WHERE kabupaten_KODE = '$kodekabupaten'");
$row_edit = mysqli_fetch_array($edit);

$dataprovinsi = mysqli_query($conn, "SELECT * FROM provinsi");

if (isset($_POST['Ubah'])) {
    $kodekabupaten = $_POST['inputKODE'];
    $kabupatenNAMA = $_POST['inputNAMA'];
    $provinsiKODE = $_POST['inputPROVINSI'];

    mysqli_query($conn, "UPDATE kabupaten SET kabupaten_NAMA = '$kabupatenNAMA', 
        provinsi_KODE = '$provinsiKODE' WHERE kabupaten_KODE = '$kodekabupaten'");

    header("Location: kabupaten.php");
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
                    <h1 class="mt-4">Edit Kabupaten</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="kabupaten.php">Kabupaten</a></li>
                        <li class="breadcrumb-item active">Edit Kabupaten</li>
                    </ol>
                </div>

                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="kodekabupaten" class="col-sm-2 col-form-label">Kode Kabupaten</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="kodekabupaten" name="inputKODE" value="<?= $row_edit["kabupaten_KODE"] ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kabupatenNAMA" class="col-sm-2 col-form-label">Nama Kabupaten</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="kabupatenNAMA" name="inputNAMA" value="<?= $row_edit["kabupaten_NAMA"] ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="provinsiKODE" class="col-sm-2 col-form-label">Provinsi</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="provinsiKODE" name="inputPROVINSI" required>
                                        <option value="<?= $row_edit["provinsi_KODE"] ?>"></option>
                                        <?php while ($row = mysqli_fetch_array($dataprovinsi)) { ?>
                                            <option value="<?= $row["provinsi_KODE"] ?>">
                                                <?= $row["provinsi_KODE"] ?> -
                                                <?= $row["provinsi_NAMA"] ?>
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