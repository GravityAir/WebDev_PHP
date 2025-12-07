<?php
if (!defined('aktif')) {
  die('Anda Tidak Bisa Mengakses Langsung File Ini');
} else {
  include("../backend/includes/config.php");
  $query = mysqli_query($conn, "SELECT * FROM y");
  $row = mysqli_fetch_array($query)
?>

  <section style="padding-top: 7rem;">
    <div class="bg-holder" style="background-image:url(assets/img/hero/hero-bg.svg);">
    </div>

    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-5 col-lg-6 order-0 order-md-1 text-end">
          <img class="img-fluid rounded" src="../backend/images/<?= $row['y_FOTO'] ?>"/>
        </div>
        <div class="col-md-7 col-lg-6 text-md-start text-center py-6">
          <h4 class="fw-bold text-danger mb-3"><?= $row['y_SUB']; ?></h4>
          <h1 class="hero-title"><?= $row['y_JUDUL']; ?></h1>
          <p class="mb-4 fw-medium"><?= $row['y_KET']; ?>
          <div class="text-center text-md-start"> 
            <a class="btn btn-primary btn-lg me-md-4 mb-3 mb-md-0 border-0 primary-btn-shadow" href="#!" role="button">Find out more</a>
            <div class="w-100 d-block d-md-none"></div>
            <a href="#!" role="button" data-bs-toggle="modal" data-bs-target="#popupVideo"><span class="btn btn-danger round-btn-lg rounded-circle me-3 danger-btn-shadow"> <img src="assets/img/hero/play.svg" width="15" alt="paly" /></span></a><span class="fw-medium">Play Demo</span>
            <div class="modal fade" id="popupVideo" tabindex="-1" aria-labelledby="popupVideo" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                  <iframe class="rounded" style="width:100%;max-height:500px;" height="500px" src="<?= $row['y_LINK']; ?>" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen="allowfullscreen"></iframe>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php } ?>