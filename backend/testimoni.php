<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

if (isset($_POST['Simpan'])) {
    $testimoniID = $_POST['inputID'];
    $testimoniNama = $_POST['inputNAMA'];
    $testimoniIsi = $_POST['inputISI'];
    $kecamatanID = $_POST['inputKEC'];
    $kabupatenID = $_POST['inputKAB'];

    $testimoniFoto = $_FILES['inputFOTO']['name'];
    $fileTmp = $_FILES['inputFOTO']['tmp_name'];
    $fileExt = pathinfo($testimoniFoto, PATHINFO_EXTENSION);
    $formattedFoto = $testimoniID . "." . $fileExt;

    move_uploaded_file($fileTmp, 'images/' . $formattedFoto);

    mysqli_query($conn, "INSERT INTO testimoni (testimoni_ID, testimoni_FOTO, testimoni_ISI, testimoni_NAMA, kecamatan_ID, kabupaten_ID) VALUES ('$testimoniID', '$formattedFoto', '$testimoniIsi', '$testimoniNama', '$kecamatanID', '$kabupatenID')");

    header("Location: testimoni.php");
}

$testimoniQuery = mysqli_query($conn, "SELECT *
    FROM testimoni t
    JOIN kecamatan kec ON t.kecamatan_ID = kec.kecamatan_KODE
    JOIN kabupaten kab ON t.kabupaten_ID = kab.kabupaten_KODE");

$kecamatanQuery = mysqli_query($conn, "SELECT * FROM kecamatan");
$kabupatenQuery = mysqli_query($conn, "SELECT * FROM kabupaten");
?>


<?php include("includes/head.php") ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Testimoni</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Testimoni</li>
                    </ol>

                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <form method="POST" enctype="multipart/form-data" class="mx-4">
                                <div class="row mb-3">
                                    <label for="inputID" class="col-sm-2 col-form-label">ID Testimoni</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputID" name="inputID" placeholder="ID Testimoni" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNAMA" class="col-sm-2 col-form-label">Nama</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputNAMA" name="inputNAMA" placeholder="Nama" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputISI" class="col-sm-2 col-form-label">Isi Testimoni</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="inputISI" name="inputISI" rows="4" placeholder="Isi Testimoni" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputKEC" class="col-sm-2 col-form-label">Kecamatan</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="inputKEC" name="inputKEC" required>
                                            <option value="" selected disabled>Pilih Kecamatan</option>
                                            <?php while ($row = mysqli_fetch_array($kecamatanQuery)) { ?>
                                                <option value="<?= htmlspecialchars($row['kecamatan_ID']) ?>">
                                                    <?= htmlspecialchars($row['kecamatan_NAMA']) ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputKAB" class="col-sm-2 col-form-label">Kabupaten</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="inputKAB" name="inputKAB" required>
                                            <option value="" selected disabled>Pilih Kabupaten</option>
                                            <?php while ($row = mysqli_fetch_array($kabupatenQuery)) { ?>
                                                <option value="<?= $row['kabupaten_ID'] ?>">
                                                    <?= $row['kabupaten_NAMA'] ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputFOTO" class="col-sm-2 col-form-label">Foto</label>
                                    <div class="col-sm-10">
                                        <input type="file" class="form-control" id="inputFOTO" name="inputFOTO" required>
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
                        </div>
                        <div class="col-1"></div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12">
                            <table class="table table-bordered table-hover">
                                <thead class="table-success text-center">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Isi</th>
                                        <th>Kecamatan</th>
                                        <th>Kabupaten</th>
                                        <th>Foto</th>
                                        <th colspan="2">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_array($testimoniQuery)) { ?>
                                        <tr>
                                            <td><?= $row['testimoni_ID'] ?></td>
                                            <td><?= $row['testimoni_NAMA'] ?></td>
                                            <td><?= $row['testimoni_ISI'] ?></td>
                                            <td><?= $row['kecamatan_NAMA'] ?></td>
                                            <td><?= $row['kabupaten_NAMA'] ?></td>
                                            <td><img src="images/<?= $row['testimoni_FOTO'] ?>" width="100" alt="Foto"></td>
                                            <td>
                                                <a href="testimoni_edit.php?edit=<?= $row['testimoni_ID'] ?>" class="btn btn-success btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                                        <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                                    </svg>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="testimoni_hapus.php?hapus=<?= $row['testimoni_ID'] ?>" class="btn btn-danger btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                                        <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                                    </svg>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
            <?php include "includes/footer.php" ?>
        </div>
    </div>
    <?php include "includes/jsscript.php" ?>
</body>

</html>