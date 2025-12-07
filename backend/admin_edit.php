<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$adminID = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM admin WHERE admin_ID = '$adminID'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['Ubah'])) {
    $adminID = $_POST['inputID'];
    $adminUSER = $_POST['inputUSER'];
    $adminPASS = $_POST['inputPASS'];

    if (!empty($adminPASS)) {
        $adminPASS = md5($adminPASS);
        mysqli_query($conn, "UPDATE admin SET 
            admin_USER = '$adminUSER',
            admin_PASS = '$adminPASS' 
            WHERE admin_ID = '$adminID'");
    } else {
        mysqli_query($conn, "UPDATE admin SET 
            admin_USER = '$adminUSER' 
            WHERE admin_ID = '$adminID'");
    }

    header("Location: admin.php");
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
                    <h1 class="mt-4">Edit Admin</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="admin.php">Admin</a></li>
                        <li class="breadcrumb-item active">Edit Admin</li>
                    </ol>

                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <form method="POST" class="mx-4">
                                <div class="row mb-3">
                                    <label for="inputID" class="col-sm-2 col-form-label">Kode Admin</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputID" name="inputID" 
                                            value="<?= $row_edit['admin_ID'] ?>" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputUSER" class="col-sm-2 col-form-label">Username Admin</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputUSER" name="inputUSER" 
                                            value="<?= $row_edit['admin_USER'] ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputPASS" class="col-sm-2 col-form-label">Password Admin</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="inputPASS" name="inputPASS">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-2"></div>
                                    <div class="col-sm-10">
                                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                                        <a href="admin.php" class="btn btn-danger">Batal</a>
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
