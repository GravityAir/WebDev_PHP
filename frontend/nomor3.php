<?php
include('../backend/includes/config.php');
$query = mysqli_query($conn, "SELECT * from destinasi, kabupaten WHERE destinasi.kabupaten_ID = kabupaten.kabupaten_KODE LIMIT 3");
?>

<?php include("head.php"); ?>

<section class="pt-5" id="destination">
    <div class="container">
        <div class="mb-7 text-center">
            <h1 class="text-secondary">PLAN YOUR TRIP NOW</h1>
        </div>

        <div class="row">
            <?php while ($row = mysqli_fetch_array($query)) { ?>
                <div class="col">
                    <div class=" overflow-hidden shadow">
                        <img src="../backend/images/<?= $row["destinasi_FOTO"] ?>" style="object-fit: cover; height: 200px; width: 100%;" />
                        <div class="card-body">
                            <div class="d-flex flex-column justify-content-between mb-3 text-center">
                                <h4 class="text-secondary fw-medium text-center">
                                    <h5><?= $row["kabupaten_NAMA"] ?></h5>
                                    <h2 class="text-decoration-none stretched-link"><?= $row["destinasi_NAMA"] ?></h2>
                                    <div class="d-flex justify-content-center my-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                                        </svg>
                                    </div>
                                    <p><?= $row["destinasi_ALAMAT"] ?></p> 

                                    <p class=""><?= $row["destinasi_TRIP"] ?></p>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>


    </div>
</section>