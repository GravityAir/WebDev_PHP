<!DOCTYPE html>
<html>

<?php
include("includes/config.php");

$datakategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['Simpan'])) {
    $beritaID = $_POST['inputID'];
    $beritaJUDUL = $_POST['inputJUDUL'];
    $beritaISI = $_POST['inputISI'];
    $beritaSUMBER = $_POST['inputSUMBER'];
    $kategoriKODE = $_POST['kategoriID'];

    $namafoto = $_FILES['fotoberita']['name'];
    $file_tmp = $_FILES["fotoberita"]["tmp_name"];

    $extension = pathinfo($namafoto, PATHINFO_EXTENSION);

    $formatted_filename = $beritaID . "." . $extension;

    move_uploaded_file($file_tmp, 'images/' . $formatted_filename);

    mysqli_query($conn, "INSERT INTO berita VALUES('$beritaID', '$beritaJUDUL', '$beritaISI', '$beritaSUMBER', '$kategoriKODE', '$formatted_filename')");
    header("location: berita.php");
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($conn, "SELECT * FROM kategori, berita WHERE kategori.kategori_ID = berita.kategori_ID and berita_JUDUL LIKE '%" . $search . "%'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM kategori, berita WHERE kategori.kategori_ID = berita.kategori_ID");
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
                    <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Berita</li>
                    </ol>
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <form method="POST" enctype="multipart/form-data" class="mx-4">
                                <div class="row mb-3 mt-5">
                                    <label for="beritaID" class="col-sm-2 col-form-label">Kode Berita</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="beritaID" name="inputID" placeholder="Kode Berita Wisata">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="beritaJUDUL" class="col-sm-2 col-form-label">Judul Berita Wisata</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="beritaJUDUL" name="inputJUDUL" placeholder="Judul Berita Wisata">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="beritaISI" class="col-sm-2 col-form-label">Isi Berita Wisata</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="beritaISI" name="inputISI" placeholder="Isi Berita Wisata">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="beritaSUMBER" class="col-sm-2 col-form-label">Sumber Berita</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="beritaSUMBER" name="inputSUMBER" placeholder="Sumber Berita Wisata">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="kategoriID" class="col-sm-2 col-form-label">Kode Kategori</label>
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

                                <div class="form-group row mb-3">
                                    <label for="file" class="col-sm-2 col-form-label">Foto Berita</label>
                                    <div class="col-sm-10">
                                        <input type="file" class="form-control" id="file" name="fotoberita">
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
                                    <label for="search" class="col-sm-2">Cari Judul Berita</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="search" class="form-control" id="search" placeholder="Cari judul berita">
                                    </div>
                                    <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
                                </div>
                            </form>

                            <table class="table table-striped table-success table-hover mt-5">
                                <tr class="info">
                                    <th>Kode</th>
                                    <th>Judul Berita</th>
                                    <th>Isi Berita</th>
                                    <th>Sumber Berita</th>
                                    <th>Kode Kategori</th>
                                    <th>Nama Kategori</th>
                                    <th>Foto Berita</th>
                                    <th colspan="2">Aksi</th>
                                </tr>

                                <?php while ($row = mysqli_fetch_array($query)) { ?>
                                    <tr class="danger">
                                        <td><?= $row['berita_ID']; ?> </td>
                                        <td><?= $row['berita_JUDUL']; ?> </td>
                                        <td><?= $row['berita_ISI']; ?> </td>
                                        <td><?= $row['berita_SUMBER']; ?> </td>
                                        <td><?= $row['kategori_ID']; ?> </td>
                                        <td><?= $row['kategori_NAMA']; ?> </td>
                                        <td>
                                            <?php if ($row['berita_FOTO'] == "") {
                                                echo "<img src='images/error.webp' width='88' />";
                                            } else { ?>
                                                <img src="images/<?= $row['berita_FOTO']; ?>" width="88" class="img-responsive" />
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <a href="berita_hapus.php?hapus=<?= $row["berita_ID"] ?>" class="btn btn-danger btn-sm pb-2" title="HAPUS">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                                    <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                                </svg>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="berita_edit.php?edit=<?= $row["berita_ID"] ?>" class="btn btn-success btn-sm pb-2" title="EDIT">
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
                </div>
            </main>
            <?php include "includes/footer.php" ?>
        </div>
    </div>
    <?php include "includes/jsscript.php" ?>
</body>

</html>