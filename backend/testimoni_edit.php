<?php
include("includes/config.php");

// Ambil testimoni_ID dari URL
$kodeTestimoni = $_GET["edit"];
$edit = mysqli_query($conn, "SELECT * FROM testimoni WHERE testimoni_ID = '$kodeTestimoni'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['Ubah'])) {
    $testimoniID = $_POST['inputID'];
    $testimoniISI = $_POST['inputISI'];
    $testimoniNAMA = $_POST['inputNAMA'];
    $kecamatanID = $_POST['kecamatanID'];
    $kabupatenID = $_POST['kabupatenID'];

    $namafoto = $_FILES['fototestimoni']['name'];
    $file_tmp = $_FILES["fototestimoni"]["tmp_name"];

    $extension = pathinfo($namafoto, PATHINFO_EXTENSION);
    $formatted_filename = $testimoniID . "." . $extension;

    if ($namafoto == "") {
        // Update tanpa mengganti foto
        mysqli_query($conn, "UPDATE testimoni SET 
            testimoni_ISI = '$testimoniISI', 
            testimoni_NAMA = '$testimoniNAMA', 
            kecamatan_ID = '$kecamatanID', 
            kabupaten_ID = '$kabupatenID' 
            WHERE testimoni_ID = '$testimoniID'");
    } else {
        // Hapus foto lama jika ada
        $oldFotoQuery = mysqli_query($conn, "SELECT testimoni_FOTO FROM testimoni WHERE testimoni_ID = '$testimoniID'");
        $oldFotoData = mysqli_fetch_array($oldFotoQuery);
        if ($oldFotoData && file_exists('images/' . $oldFotoData['testimoni_FOTO'])) {
            unlink('images/' . $oldFotoData['testimoni_FOTO']);
        }

        // Upload foto baru
        move_uploaded_file($file_tmp, 'images/' . $formatted_filename);

        // Update dengan foto baru
        mysqli_query($conn, "UPDATE testimoni SET 
            testimoni_ISI = '$testimoniISI', 
            testimoni_NAMA = '$testimoniNAMA', 
            kecamatan_ID = '$kecamatanID', 
            kabupaten_ID = '$kabupatenID', 
            testimoni_FOTO = '$formatted_filename' 
            WHERE testimoni_ID = '$testimoniID'");
    }
    header("location: testimoni.php");
}

// Ambil data kecamatan dan kabupaten untuk dropdown
$dataKecamatan = mysqli_query($conn, "SELECT * FROM kecamatan");
$dataKabupaten = mysqli_query($conn, "SELECT * FROM kabupaten");
?>

<?php include("includes/head.php") ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Edit Testimoni</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="testimoni.php">Testimoni</a></li>
                        <li class="breadcrumb-item active">Edit Testimoni</li>
                    </ol>
                </div>
                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="testimoniID" class="col-sm-2 col-form-label">ID Testimoni</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="testimoniID" name="inputID" 
                                        value="<?= $row_edit["testimoni_ID"] ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="testimoniISI" class="col-sm-2 col-form-label">Isi Testimoni</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" id="testimoniISI" name="inputISI" rows="4"><?= $row_edit["testimoni_ISI"] ?></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="testimoniNAMA" class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="testimoniNAMA" name="inputNAMA" 
                                        value="<?= $row_edit["testimoni_NAMA"] ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kecamatanID" class="col-sm-2 col-form-label">Kecamatan</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kecamatanID" name="kecamatanID">
                                        <option value="<?= $row_edit["kecamatan_ID"] ?>" selected>
                                            <?= $row_edit["kecamatan_ID"] ?>
                                        </option>
                                        <?php while ($row = mysqli_fetch_array($dataKecamatan)) { ?>
                                            <option value="<?= $row["kecamatan_ID"] ?>">
                                                <?= $row["kecamatan_ID"] ?> - <?= $row["kecamatan_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kabupatenID" class="col-sm-2 col-form-label">Kabupaten</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kabupatenID" name="kabupatenID">
                                        <option value="<?= $row_edit["kabupaten_ID"] ?>" selected>
                                            <?= $row_edit["kabupaten_ID"] ?>
                                        </option>
                                        <?php while ($row = mysqli_fetch_array($dataKabupaten)) { ?>
                                            <option value="<?= $row["kabupaten_KODE"] ?>">
                                                <?= $row["kabupaten_KODE"] ?> - <?= $row["kabupaten_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="file" class="col-sm-2 col-form-label">Foto Testimoni</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="file" name="fototestimoni">
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-10">
                                    <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                                    <a href="testimoni.php" class="btn btn-danger">Batal</a>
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
