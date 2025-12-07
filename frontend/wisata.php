<?php
include("../backend/includes/config.php");

$kategoriNama = $_GET["id"];

$query = mysqli_query($conn, "SELECT destinasi.*, kategori.kategori_NAMA, kabupaten.kabupaten_NAMA
    FROM destinasi INNER JOIN kategori ON destinasi.kategori_ID = kategori.kategori_ID
    INNER JOIN kabupaten ON destinasi.kabupaten_ID = kabupaten.kabupaten_KODE
    WHERE kategori.kategori_NAMA = '$kategoriNama'");
?>

<?php include("head.php"); ?>

<body>
    <main class="main" id="top">
        <?php include("menu.php"); ?>
        <section class="pt-5 mt-4">
            <div class="container" style="margin-top: 50px;">
                <div class="mb-7 text-center">
                    <h5 class="text-secondary">Kategori Wisata</h5>
                    <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?= $kategoriNama ?></h3>
                </div>
                <div class="card mb-3 w-100">
                    <?php while ($row = mysqli_fetch_array($query)) { ?>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <img class="img-fluid rounded" width="500px" src="../backend/images/<?= $row['destinasi_FOTO']; ?>" />
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-0">
                                <h1 class="card-title"><?= $row['destinasi_NAMA']; ?></h1>
                                <h4 class="text-secondary"><?= $row['destinasi_ALAMAT']; ?>, <?= $row['kabupaten_NAMA']; ?></h4>
                                <p class="card-text"><?= $row['destinasi_TRIP']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

    <?php include("jsscript.php"); ?>
</body>