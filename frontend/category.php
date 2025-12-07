<?php
if(!defined('aktif')) {
    die('Anda Tidak Bisa Mengakses Langsung File Ini');
} else {
    include("../backend/includes/config.php");

    $queryKategori = mysqli_query($conn, "SELECT * FROM kategori");
    $kategoriList = [];
    while ($rowKategori = mysqli_fetch_assoc($queryKategori)) {
        $kategoriList[] = $rowKategori;
    }

    $selectedKategori = $kategoriList[array_rand($kategoriList)];
    $kategoriNama = $selectedKategori['kategori_NAMA'];
    $kategoriId = $selectedKategori['kategori_ID'];

    $queryDestinasi = mysqli_query($conn, "SELECT * FROM destinasi, kabupaten WHERE destinasi.kabupaten_ID = kabupaten.kabupaten_KODE AND destinasi.kategori_ID = '$kategoriId'");
?>

<?php include("head.php") ?>

<section class="pt-5 pt-md-9" id="service">
    <div class="container">
        <div class="position-absolute z-index--1 end-0 d-none d-lg-block">
            <img src="assets/img/category/shape.svg" style="max-width: 200px" alt="service" />
        </div>
        <div class="mb-7 text-center title-container">
            <h5 class="text-secondary">CATEGORY</h5>
            <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?= htmlspecialchars($kategoriNama) ?></h3>
        </div>
        <div class="row">
            <?php while ($rowDestinasi = mysqli_fetch_assoc($queryDestinasi)) { ?>
            <div class="col-lg-3 col-sm-6 mb-6">
                <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                    <div class="card-body p-xxl-5 p-4">
                        <a href="destination.php?destinasi=<?= $rowDestinasi['destinasi_ID']; ?>">
                            <img src="../backend/images/<?= ($rowDestinasi['destinasi_FOTO']) ?>" 
                                 alt="<?= ($rowDestinasi['destinasi_NAMA']) ?>"
                                 class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: cover;">
                            <h3 class="mb-3"><?= ($rowDestinasi['destinasi_NAMA']) ?></h3>
                            <p><?= ($rowDestinasi['destinasi_ALAMAT']) ?></p>
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
</body>
</html>
<?php } ?>
