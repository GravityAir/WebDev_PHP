<?php
    include('../backend/includes/config.php');
    $query = mysqli_query($conn, "SELECT testimoni.*, kecamatan.kecamatan_NAMA, kabupaten.kabupaten_NAMA
    FROM testimoni 
    INNER JOIN kecamatan ON testimoni.kecamatan_ID = kecamatan.kecamatan_KODE
    INNER JOIN kabupaten ON testimoni.kabupaten_ID = kabupaten.kabupaten_KODE");

    $data = mysqli_fetch_assoc($query);
?>

<?php include("head.php") ?>

<main class="main" id="top">
    <?php include("menu.php") ?>
    <section id="testimonial">
        <div class="container" style="margin-top:100px">
            <div class="row">
                <div class="col-lg-5">
                    <div class="mb-8 text-start">
                        <h5 class="text-secondary">Testimonials</h5>
                        <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">What people say about Us.</h3>
                    </div>
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-6">
                    <div class="pe-7 ps-5 ps-lg-0">
                        <div class="carousel slide carousel-fade position-static" id="testimonialIndicator" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php
                                $i = 0;
                                mysqli_data_seek($query, 0);
                                while ($row = mysqli_fetch_array($query)) { ?>
                                    <button type="button" data-bs-target="#testimonialIndicator" data-bs-slide-to="<?= $i ?>" class="<?= ($i == 0) ? 'active' : ''; ?>" aria-current="true" aria-label="Testimonial <?= $i ?>"></button>
                                <?php $i++;
                                } ?>
                            </div>

                            <div class="carousel-inner">
                                <?php
                                $i = 0;
                                mysqli_data_seek($query, 0);
                                while ($row = mysqli_fetch_array($query)) { ?>
                                    <div class="carousel-item <?= ($i == 0) ? 'active' : ''; ?> position-relative">
                                        <div class="card shadow" style="border-radius:10px;">
                                            <div class="position-absolute start-0 top-0 translate-middle">
                                                <img src="../backend/images/<?= $row['testimoni_FOTO']; ?>" width="65" height="65" class="img-responsive rounded-circle fit-cover" alt="Testimonial Image" />
                                            </div>
                                            <div class="card-body p-4">
                                                <p class="fw-medium mb-4"><?= $row['testimoni_ISI']; ?></p>
                                                <h5 class="text-secondary"><?= $row['testimoni_NAMA']; ?></h5>
                                                <p class="fw-medium fs--1 mb-0"><?= $row['kecamatan_NAMA']; ?>, <?= $row['kabupaten_NAMA']; ?></p>
                                            </div>
                                        </div>
                                        <div class="card shadow-sm position-absolute top-0 z-index--1 mb-3 w-100 h-100" style="border-radius:10px;transform:translate(25px, 25px)"> </div>
                                    </div>
                                <?php $i++;
                                } ?>
                            </div>

                            <div class="carousel-navigation d-flex flex-column flex-between-center position-absolute end-0 top-lg-50 bottom-0 translate-middle-y z-index-1 me-3 me-lg-0" style="height:60px;width:20px;">
                                <button class="carousel-control-prev position-static" type="button" data-bs-target="#testimonialIndicator" data-bs-slide="prev">
                                    <img src="assets/img/icons/up.svg" width="16" alt="Previous Testimonial" />
                                </button>
                                <button class="carousel-control-next position-static" type="button" data-bs-target="#testimonialIndicator" data-bs-slide="next">
                                    <img src="assets/img/icons/down.svg" width="16" alt="Next Testimonial" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>