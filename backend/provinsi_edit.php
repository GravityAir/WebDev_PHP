<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$kodeProvinsi = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM provinsi WHERE provinsi_KODE = '$kodeProvinsi'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['Ubah'])) {
    $provinsiKODE = $_POST['inputKODE'];
    $provinsiNAMA = $_POST['inputNAMA'];

    mysqli_query($conn, "UPDATE provinsi SET 
        provinsi_NAMA = '$provinsiNAMA' 
        WHERE provinsi_KODE = '$provinsiKODE'");
    
    header("Location: provinsi.php");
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
                    <h1 class="mt-4">Edit Provinsi</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="provinsi.php">Provinsi</a></li>
                        <li class="breadcrumb-item active">Edit Provinsi</li>
                    </ol>

                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <form method="POST" class="mx-4">
                                <div class="row mb-3">
                                    <label for="inputKODE" class="col-sm-2 col-form-label">Kode Provinsi</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputKODE" name="inputKODE" 
                                            value="<?= $row_edit['provinsi_KODE'] ?>" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNAMA" class="col-sm-2 col-form-label">Nama Provinsi</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputNAMA" name="inputNAMA" 
                                            value="<?= $row_edit['provinsi_NAMA'] ?>" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-2"></div>
                                    <div class="col-sm-10">
                                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                                        <a href="provinsi.php" class="btn btn-danger">Batal</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-1"></div>
                    </div>
                </div>
            </main>
            <?php include "includes/footer.php" ?>
        </div>
    </div>
    <?php include "includes/jsscript.php" ?>
</body>
</html>
