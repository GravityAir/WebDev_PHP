<?php
include("../backend/includes/config.php");

$destinasiID = $_GET["destinasi"];

$query = "SELECT destinasi.*, kategori.kategori_NAMA, kabupaten.kabupaten_NAMA
    FROM destinasi INNER JOIN kategori ON destinasi.kategori_ID = kategori.kategori_ID
    INNER JOIN kabupaten ON destinasi.kabupaten_ID = kabupaten.kabupaten_KODE WHERE destinasi.destinasi_ID = '$destinasiID'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

?>

<?php include("head.php"); ?>

<body>
    <main class="main" id="top">
        <?php include("menu.php"); ?>
        <section class="pt-5 mt-5">
            <div class="container" style="margin-top: 50px;">
                <div class="mb-7 text-center">
                    <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?= $data['kategori_NAMA']; ?></h3>
                </div>
                <div class="card mb-3 w-100">
                    <div class="row">
                        <div class="col-md-4">
                            <img class="img-fluid rounded" width="500px" src="../backend/images/<?= $data['destinasi_FOTO']; ?>" />
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-0">
                                <h1 class="card-title"><?= $data['destinasi_NAMA']; ?></h1>
                                <h4 class="text-secondary"><?= $data['destinasi_ALAMAT']; ?>, <?= $data['kabupaten_NAMA']; ?></h4>
                                <p class="card-text"><?= $data['destinasi_TRIP']; ?></p>
                                <div class="d-flex align-items-center">
                                    <img src="assets/img/dest/navigation.svg" style="margin-right: 14px" width="20" alt="navigation" />
                                    <span class="fs-0 fw-medium"><?= $data['kategori_NAMA']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include("jsscript.php"); ?>
</body>