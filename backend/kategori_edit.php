<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$kodeKategori = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM kategori WHERE kategori_ID = '$kodeKategori'");
$row_edit = mysqli_fetch_array($edit);


if (isset($_POST['Ubah'])) {
    $kategoriID = $_POST['inputID'];
    $kategoriNAMA = $_POST['inputNAMA'];
    $kategoriKET = $_POST['inputKETERANGAN'];

    mysqli_query($conn, "UPDATE kategori SET 
        kategori_NAMA = '$kategoriNAMA', 
        kategori_KET = '$kategoriKET' 
        WHERE kategori_ID = '$kategoriID'");
    
    header("Location: kategori.php");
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
                    <h1 class="mt-4">Edit Kategori</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="kategori.php">Kategori</a></li>
                        <li class="breadcrumb-item active">Edit Kategori</li>
                    </ol>

                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <!-- Form untuk Edit Kategori -->
                            <form method="POST" class="mx-4">
                                <div class="row mb-3">
                                    <label for="inputID" class="col-sm-2 col-form-label">Kode Kategori</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputID" name="inputID" 
                                            value="<?= $row_edit['kategori_ID'] ?>" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNAMA" class="col-sm-2 col-form-label">Nama Kategori</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputNAMA" name="inputNAMA" 
                                            value="<?= $row_edit['kategori_NAMA'] ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputKETERANGAN" class="col-sm-2 col-form-label">Keterangan</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputKETERANGAN" name="inputKETERANGAN" 
                                            value="<?= $row_edit['kategori_KET'] ?>" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-2"></div>
                                    <div class="col-sm-10">
                                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                                        <a href="kategori.php" class="btn btn-danger">Batal</a>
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
