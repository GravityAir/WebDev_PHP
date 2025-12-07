<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");

if (isset($_POST['Simpan'])) {
    $bookingJudul = $_POST['booking_JUDUL'];
    $bookingSub = $_POST['booking_SUB'];
    $bookingKat1 = $_POST['booking_KAT1'];
    $bookingIsi1 = $_POST['booking_ISI1'];
    $bookingKat2 = $_POST['booking_KAT2'];
    $bookingIsi2 = $_POST['booking_ISI2'];
    $bookingKat3 = $_POST['booking_KAT3'];
    $bookingIsi3 = $_POST['booking_ISI3'];
    $bookingTrip = $_POST['booking_TRIP'];
    $bookingTanggal = $_POST['booking_TANGGAL'];
    $bookingName = $_POST['booking_NAME'];
    $bookingKuota = $_POST['booking_KUOTA'];

    $bookingFoto = $_FILES['booking_FOTO']['name'];
    $fileTmp = $_FILES['booking_FOTO']['tmp_name'];
    $fileExt = pathinfo($bookingFoto, PATHINFO_EXTENSION);
    $formattedFoto = uniqid() . "." . $fileExt;

    move_uploaded_file($fileTmp, 'images/' . $formattedFoto);

    mysqli_query($conn, "INSERT INTO booking (booking_JUDUL, booking_SUB, booking_KAT1, booking_ISI1, booking_KAT2, booking_ISI2, booking_KAT3, booking_ISI3, booking_FOTO, booking_TRIP, booking_TANGGAL, booking_NAME, booking_KUOTA) 
        VALUES ('$bookingJudul', '$bookingSub', '$bookingKat1', '$bookingIsi1', '$bookingKat2', '$bookingIsi2', '$bookingKat3', '$bookingIsi3', '$formattedFoto', '$bookingTrip', '$bookingTanggal', '$bookingName', '$bookingKuota')");

    header("Location: booking.php");
}

if (isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($conn, "SELECT * FROM booking WHERE booking_JUDUL LIKE '%" . $search . "%'");
}

$bookingQuery = mysqli_query($conn, "SELECT * FROM booking");
?>

<?php include("includes/head.php") ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Booking</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Booking</li>
                    </ol>

                    <div class="row">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <label for="booking_JUDUL" class="col-sm-2 col-form-label">Judul Booking</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_JUDUL" name="booking_JUDUL" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_SUB" class="col-sm-2 col-form-label">Sub Judul</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_SUB" name="booking_SUB" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_KAT1" class="col-sm-2 col-form-label">Kategori 1</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_KAT1" name="booking_KAT1" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_ISI1" class="col-sm-2 col-form-label">Isi 1</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_ISI1" name="booking_ISI1" rows="3" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_KAT2" class="col-sm-2 col-form-label">Kategori 2</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_KAT2" name="booking_KAT2" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_ISI2" class="col-sm-2 col-form-label">Isi 2</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_ISI2" name="booking_ISI2" rows="3" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_KAT3" class="col-sm-2 col-form-label">Kategori 3</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_KAT3" name="booking_KAT3" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_ISI3" class="col-sm-2 col-form-label">Isi 3</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_ISI3" name="booking_ISI3" rows="3" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_FOTO" class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="booking_FOTO" name="booking_FOTO" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_TRIP" class="col-sm-2 col-form-label">Trip</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_TRIP" name="booking_TRIP" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_TANGGAL" class="col-sm-2 col-form-label">Tanggal</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_TANGGAL" name="booking_TANGGAL" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_NAME" class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="booking_NAME" name="booking_NAME" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="booking_KUOTA" class="col-sm-2 col-form-label">Kuota</label>
                                <div class="col-sm-10">
                                    <input type="number" class="form-control" id="booking_KUOTA" name="booking_KUOTA" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-10">
                                    <input type="submit" class="btn btn-success" value="Simpan" name="Simpan"></input>
                                    <input type="reset" class="btn btn-danger" value="Batal"></input>
                                </div>
                            </div>
                        </form>

                        <form method="POST">
                            <div class="form-group row mt-5">
                                <label for="search" class="col-sm-2">Cari Booking</label>
                                <div class="col-sm-6">
                                    <input type="text" name="search" class="form-control" id="search" placeholder="Cari Booking">
                                </div>
                                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
                            </div>
                        </form>

                        <table class="table table-striped table-success table-hover mt-5 text-center">
                            <tr class="info">
                                <th>Judul</th>
                                <th>Sub Judul</th>
                                <th>Kategori 1</th>
                                <th>Isi 1</th>
                                <th>Kategori 2</th>
                                <th>Isi 2</th>
                                <th>Kategori 3</th>
                                <th>Isi 3</th>
                                <th>Foto</th>
                                <th>Trip</th>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Kuota</th>
                                <th colspan="2">Aksi</th>
                            </tr>

                            <?php while ($row = mysqli_fetch_array($bookingQuery)) { ?>
                                <tr>
                                    <td><?= $row['booking_JUDUL'] ?></td>
                                    <td><?= $row['booking_SUB'] ?></td>
                                    <td><?= $row['booking_KAT1'] ?></td>
                                    <td><?= $row['booking_ISI1'] ?></td>
                                    <td><?= $row['booking_KAT2'] ?></td>
                                    <td><?= $row['booking_ISI2'] ?></td>
                                    <td><?= $row['booking_KAT3'] ?></td>
                                    <td><?= $row['booking_ISI3'] ?></td>
                                    <td><img src="images/<?= $row['booking_FOTO'] ?>" width="100" alt="Foto"></td>
                                    <td><?= $row['booking_TRIP'] ?></td>
                                    <td><?= $row['booking_TANGGAL'] ?></td>
                                    <td><?= $row['booking_NAME'] ?></td>
                                    <td><?= $row['booking_KUOTA'] ?></td>
                                    <td>
                                        <a href="booking_hapus.php?hapus=<?= $row["booking_JUDUL"] ?>" class="btn btn-danger btn-sm pb-2" title="HAPUS">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                                <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                            </svg>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="booking_edit.php?edit=<?= $row["booking_JUDUL"] ?>" class="btn btn-success btn-sm pb-2" title="EDIT">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                                <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
            </main>
        </div>
    </div>
</body>

</html>