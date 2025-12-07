<?php
include('../backend/includes/config.php');
$query = mysqli_query($conn, "SELECT * from destinasi LIMIT 4");
?>

<?php include("head.php"); ?>

<section class="pt-5" id="destination">
    <div class="container">
        <div class="position-absolute start-100 bottom-0 translate-middle-x d-none d-xl-block ms-xl-n4"><img src="assets/img/dest/shape.svg" alt="destination" /></div>
        <div class="mb-7 text-center">
            <h5 class="text-secondary">Top Selling </h5>
            <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">Top Destinations</h3>
        </div>

        <div class="row">
            <?php while ($row = mysqli_fetch_array($query)) { ?>
                <div class="col">
                    <div class="card overflow-hidden shadow">
                        <img class="card-img-top" src="../backend/images/<?php echo $row["destinasi_FOTO"] ?>" alt="Cek Lagi" style="object-fit: cover; height: 400px; width: 100%;"/>
                        <div class="card-body">
                            <div class="d-flex flex-column flex-lg-row justify-content-between mb-3">
                                <h4 class="text-secondary fw-medium">
                                    <a class="link-900 text-decoration-none stretched-link"><?php echo $row["destinasi_NAMA"] ?></a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>


    </div>
</section>