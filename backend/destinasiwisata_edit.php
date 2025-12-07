<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$destinasiKODE = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM destinasiwisata WHERE destinasi_KODE = '$destinasiKODE'");
$row_edit = mysqli_fetch_array($edit);

$datakecamatan = mysqli_query($conn, "SELECT * FROM kecamatan");

if (isset($_POST['Ubah'])) {
    $destinasiKODE = $_POST['inputKODE'];
    $destinasiNAMA = $_POST['inputNAMA'];
    $destinasiALAMAT = $_POST['inputALAMAT'];
    $destinasiKET = $_POST['inputKETERANGAN'];
    $kecamatanKODE = $_POST['inputKecamatan'];

    mysqli_query($conn, "UPDATE destinasiwisata SET destinasi_NAMA = '$destinasiNAMA', destinasi_ALAMAT = '$destinasiALAMAT', 
    destinasi_KET = '$destinasiKET', 
    kecamatan_KODE = '$kecamatanKODE' WHERE destinasi_KODE = '$destinasiKODE'");

    header("Location: destinasiwisata.php");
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
                    <h1 class="mt-4">Edit Destinasi Wisata</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="destinasiwisata.php">Destinasi Wisata</a></li>
                        <li class="breadcrumb-item active">Edit Destinasi Wisata</li>
                    </ol>
                </div>

                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="destinasiKODE" class="col-sm-2 col-form-label">Kode Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiKODE" name="inputKODE" value="<?= $row_edit["destinasi_KODE"] ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiNAMA" class="col-sm-2 col-form-label">Nama Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiNAMA" name="inputNAMA" value="<?= $row_edit["destinasi_NAMA"] ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiALAMAT" class="col-sm-2 col-form-label">Alamat Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiALAMAT" name="inputALAMAT" value="<?= $row_edit["destinasi_ALAMAT"] ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiKET" class="col-sm-2 col-form-label">Keterangan</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiKET" name="inputKETERANGAN" value="<?= $row_edit["destinasi_KET"] ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kecamatanKODE" class="col-sm-2 col-form-label">Kecamatan</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kecamatanKODE" name="inputKecamatan" required>
                                        <option value="<?= $row_edit["kecamatan_KODE"] ?>"></option>
                                        <?php while ($row = mysqli_fetch_array($datakecamatan)) { ?>
                                            <option value="<?= $row["kecamatan_KODE"] ?>">
                                                <?= $row["kecamatan_NAMA"] ?>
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
