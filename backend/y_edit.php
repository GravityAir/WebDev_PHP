<!DOCTYPE html>
<html>

<?php
include("includes/config.php");

if (isset($_GET['edit'])) {
    $yJUDUL = $_GET['edit'];
    $query = mysqli_query($conn, "SELECT * FROM y WHERE y_JUDUL='$yJUDUL'");
    $data = mysqli_fetch_assoc($query);
}

if (isset($_POST['Update'])) {
    $newJUDUL = $_POST['inputJUDUL'];
    $newSUB = $_POST['inputSUB'];
    $newKET = $_POST['inputKET'];
    $newLINK = $_POST['inputLINK'];

    // Update foto jika ada yang diunggah
    if (!empty($_FILES['fotoy']['name'])) {
        $namafoto = $_FILES['fotoy']['name'];
        $file_tmp = $_FILES["fotoy"]["tmp_name"];
        $extension = pathinfo($namafoto, PATHINFO_EXTENSION);
        $formatted_filename = $newJUDUL . "." . $extension;

        move_uploaded_file($file_tmp, 'images/' . $formatted_filename);

        // Update semua data termasuk foto
        $query = "UPDATE y SET 
                    y_JUDUL='$newJUDUL', 
                    y_SUB='$newSUB', 
                    y_KET='$newKET', 
                    y_LINK='$newLINK', 
                    y_FOTO='$formatted_filename' 
                  WHERE y_JUDUL='$yJUDUL'";
    } else {
        // Update data tanpa mengganti foto
        $query = "UPDATE y SET 
                    y_JUDUL='$newJUDUL', 
                    y_SUB='$newSUB', 
                    y_KET='$newKET', 
                    y_LINK='$newLINK' 
                  WHERE y_JUDUL='$yJUDUL'";
    }

    mysqli_query($conn, $query);
    header("location: y.php");
}
?>

<?php include "includes/head.php" ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Edit Data</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="y.php">Tabel Y</a></li>
                        <li class="breadcrumb-item active">Edit Data</li>
                    </ol>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <label for="yJUDUL" class="col-sm-2 col-form-label">Judul</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="yJUDUL" name="inputJUDUL" value="<?= $data['y_JUDUL'] ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="ySUB" class="col-sm-2 col-form-label">Sub Judul</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="ySUB" name="inputSUB" value="<?= $data['y_SUB'] ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="yKET" class="col-sm-2 col-form-label">Keterangan</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="yKET" name="inputKET" required><?= $data['y_KET'] ?></textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="yLINK" class="col-sm-2 col-form-label">Link</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="yLINK" name="inputLINK" value="<?= $data['y_LINK'] ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="file" class="col-sm-2 col-form-label">Foto</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" id="file" name="fotoy">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-2"></div>
                            <div class="col-sm-10">
                                <input type="submit" class="btn btn-success" value="Update" name="Update">
                                <a href="y.php" class="btn btn-danger">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
            <?php include "includes/footer.php" ?>
        </div>
    </div>
    <?php include "includes/jsscript.php" ?>
</body>

</html>
