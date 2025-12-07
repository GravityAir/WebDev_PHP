<?php
include("includes/config.php");

if (isset($_GET['edit'])) {
    $judul = $_GET['edit'];
    $query = mysqli_query($conn, "SELECT * FROM booking WHERE booking_JUDUL='$judul'");
    $data = mysqli_fetch_assoc($query);
}

if (isset($_POST['Update'])) {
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

    $fotoBaru = false;
    if (!empty($_FILES['booking_FOTO']['name'])) {
        $bookingFoto = $_FILES['booking_FOTO']['name'];
        $fileTmp = $_FILES['booking_FOTO']['tmp_name'];
        $fileExt = pathinfo($bookingFoto, PATHINFO_EXTENSION);
        $formattedFoto = uniqid() . "." . $fileExt;
        move_uploaded_file($fileTmp, 'images/' . $formattedFoto);
        $fotoBaru = true;
    }

    if ($fotoBaru) {
        $queryUpdate = "UPDATE booking SET 
            booking_JUDUL='$bookingJudul', booking_SUB='$bookingSub',
            booking_KAT1='$bookingKat1', booking_ISI1='$bookingIsi1',
            booking_KAT2='$bookingKat2', booking_ISI2='$bookingIsi2',
            booking_KAT3='$bookingKat3', booking_ISI3='$bookingIsi3',
            booking_FOTO='$formattedFoto', booking_TRIP='$bookingTrip',
            booking_TANGGAL='$bookingTanggal', booking_NAME='$bookingName',
            booking_KUOTA='$bookingKuota' WHERE booking_JUDUL='$judul'";
    } else {
        $queryUpdate = "UPDATE booking SET 
            booking_JUDUL='$bookingJudul', booking_SUB='$bookingSub',
            booking_KAT1='$bookingKat1', booking_ISI1='$bookingIsi1',
            booking_KAT2='$bookingKat2', booking_ISI2='$bookingIsi2',
            booking_KAT3='$bookingKat3', booking_ISI3='$bookingIsi3',
            booking_TRIP='$bookingTrip', booking_TANGGAL='$bookingTanggal',
            booking_NAME='$bookingName', booking_KUOTA='$bookingKuota'
            WHERE booking_JUDUL='$judul'";
    }

    mysqli_query($conn, $queryUpdate);
    header("Location: booking.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include("includes/head.php") ?>

<body>
    <?php include("includes/menunav.php"); ?>
    <div id="layoutSidenav">
        <?php include("includes/menu.php"); ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Edit Booking</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="booking.php">Booking</a></li>
                        <li class="breadcrumb-item active">Edit Booking</li>
                    </ol>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <label for="booking_JUDUL" class="col-sm-2 col-form-label">Judul</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_JUDUL" name="booking_JUDUL" value="<?= $data['booking_JUDUL'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_SUB" class="col-sm-2 col-form-label">Sub</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_SUB" name="booking_SUB" value="<?= $data['booking_JUDUL'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_KAT1" class="col-sm-2 col-form-label">Kategori 1</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_KAT1" name="booking_KAT1" value="<?= $data['booking_KAT1'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_ISI1" class="col-sm-2 col-form-label">Isi 1</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="booking_ISI1" name="booking_ISI1" rows="3" required><?= $data['booking_ISI1'] ?></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_KAT2" class="col-sm-2 col-form-label">Kategori 2</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_KAT2" name="booking_KAT2" value="<?= $data['booking_KAT2'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_ISI2" class="col-sm-2 col-form-label">Isi 2</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="booking_ISI2" name="booking_ISI2" rows="3" required><?= $data['booking_ISI2'] ?></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_KAT3" class="col-sm-2 col-form-label">Kategori 3</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_KAT3" name="booking_KAT3" value="<?= $data['booking_KAT3'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_ISI3" class="col-sm-2 col-form-label">Isi 3</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="booking_ISI3" name="booking_ISI3" rows="3" required><?= $data['booking_ISI3'] ?></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_TRIP" class="col-sm-2 col-form-label">Trip</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_TRIP" name="booking_TRIP" value="<?= $data['booking_TRIP'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_TANGGAL" class="col-sm-2 col-form-label">Tanggal</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="booking_TANGGAL" name="booking_TANGGAL" value="<?= $data['booking_TANGGAL'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_NAME" class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="booking_NAME" name="booking_NAME" value="<?= $data['booking_NAME'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="booking_KUOTA" class="col-sm-2 col-form-label">Kuota</label>
                            <div class="col-sm-10">
                                <input type="number" class="form-control" id="booking_KUOTA" name="booking_KUOTA" value="<?= $data['booking_KUOTA'] ?>" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-2"></div>
                            <div class="col-sm-10">
                                <input type="submit" class="btn btn-success" value="Update" name="Update">
                                <a href="booking.php" class="btn btn-danger">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>

</html>