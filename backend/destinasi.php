<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

$datakategori = mysqli_query($conn, "SELECT * FROM kategori");
$datakabupaten = mysqli_query($conn, "SELECT * FROM kabupaten");

if (isset($_POST['Simpan'])) {
    $destinasiID = $_POST['inputID'];
    $kategoriID = $_POST['kategoriID'];
    $kabupatenKODE = $_POST['kabupatenKODE'];
    $destinasiNAMA = $_POST['destinasiNAMA'];
    $destinasiALAMAT = $_POST['destinasiALAMAT'];
    $destinasiTRIP = $_POST['destinasiTRIP'];

    $namafoto = $_FILES['destinasiFOTO']['name'];
    $file_tmp = $_FILES["destinasiFOTO"]["tmp_name"];

    $extension = pathinfo($namafoto, PATHINFO_EXTENSION);

    $formatted_filename = $destinasiID . "." . $extension;

    move_uploaded_file($file_tmp, 'images/' . $formatted_filename);

    mysqli_query($conn, "INSERT INTO destinasi VALUES ('$destinasiID', '$kategoriID', '$kabupatenKODE', '$destinasiNAMA', '$destinasiALAMAT', '$formatted_filename', '$destinasiTRIP')");
    header("Location: destinasi.php");
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($conn, "SELECT destinasi.*, kategori.kategori_NAMA, kabupaten.kabupaten_NAMA
    FROM destinasi INNER JOIN kategori ON destinasi.kategori_ID = kategori.kategori_ID
    INNER JOIN kabupaten ON destinasi.kabupaten_ID = kabupaten.kabupaten_KODE WHERE destinasi_NAMA LIKE '%" . $search . "%'");
} else {
    $query = mysqli_query($conn, "SELECT destinasi.*, kategori.kategori_NAMA, kabupaten.kabupaten_NAMA
    FROM destinasi INNER JOIN kategori ON destinasi.kategori_ID = kategori.kategori_ID
    INNER JOIN kabupaten ON destinasi.kabupaten_ID = kabupaten.kabupaten_KODE ");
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
                    <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Destinasi Wisata</li>
                    </ol>
                </div>

                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3 mt-5">
                                <label for="destinasiID" class="col-sm-2 col-form-label">Kode Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiID" name="inputID" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kategoriID" class="col-sm-2 col-form-label">Kategori</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kategoriID" name="kategoriID">
                                        <option>Kode Kategori</option>
                                        <?php while ($row = mysqli_fetch_array($datakategori)) { ?>
                                            <option value="<?= $row["kategori_ID"] ?>">
                                                <?= $row["kategori_ID"] ?>
                                                <?= $row["kategori_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kabupatenKODE" class="col-sm-2 col-form-label">Kabupaten</label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="kabupatenKODE" name="kabupatenKODE" required>
                                        <option>Kode Kabupaten</option>
                                        <?php while ($row = mysqli_fetch_array($datakabupaten)) { ?>
                                            <option value="<?= $row["kabupaten_KODE"] ?>">
                                                <?= $row["kabupaten_NAMA"] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiNAMA" class="col-sm-2 col-form-label">Nama Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiNAMA" name="destinasiNAMA" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiALAMAT" class="col-sm-2 col-form-label">Alamat Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiALAMAT" name="destinasiALAMAT" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiTRIP" class="col-sm-2 col-form-label">Jenis Trip</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="destinasiTRIP" name="destinasiTRIP" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="destinasiFOTO" class="col-sm-2 col-form-label">Foto Destinasi</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="destinasiFOTO" name="destinasiFOTO">
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-10">
                                    <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                                    <input type="reset" class="btn btn-danger" value="Batal">
                                </div>
                            </div>
                        </form>

                        <form method="POST">
                            <div class="form-group row mt-5">
                                <label for="search" class="col-sm-2">Cari Nama Destinasi</label>
                                <div class="col-sm-6">
                                    <input type="text" name="search" class="form-control" id="search" placeholder="Cari nama destinasi">
                                </div>
                                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
                            </div>
                        </form>

                        <table class="table table-striped table-success table-hover mt-5">
                            <tr class="info">
                                <th>Kode</th>
                                <th>Nama Kategori</th>
                                <th>Nama Kabupaten</th>
                                <th>Nama Destinasi</th>
                                <th>Alamat Destinasi</th>
                                <th>Trip Destinasi</th>
                                <th>Foto Destinasi</th>
                                <th colspan="2">Aksi</th>
                            </tr>

                            <?php while ($row = mysqli_fetch_array($query)) { ?>
                                <tr class="danger">
                                    <td><?= $row['destinasi_ID']; ?> </td>
                                    <td><?= $row['kategori_NAMA']; ?> </td>
                                    <td><?= $row['kabupaten_NAMA']; ?> </td>
                                    <td><?= $row['destinasi_NAMA']; ?> </td>
                                    <td><?= $row['destinasi_ALAMAT']; ?> </td>
                                    <td><?= $row['destinasi_TRIP']; ?> </td>
                                    <td>
                                        <?php if ($row['destinasi_FOTO'] == "") {
                                            echo "<img src='images/error.webp' width='88' />";
                                        } else { ?>
                                            <img src="images/<?= $row['destinasi_FOTO']; ?>" width="88" class="img-responsive" />
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <a href="destinasi_hapus.php?hapus=<?= $row["destinasi_ID"] ?>" class="btn btn-danger btn-sm pb-2" title="HAPUS">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                                <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                            </svg>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="destinasi_edit.php?edit=<?= $row["destinasi_ID"] ?>" class="btn btn-success btn-sm pb-2" title="EDIT">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                                <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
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