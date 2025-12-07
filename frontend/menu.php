<?php
  include('../backend/includes/config.php');
  $datakategori = mysqli_query($conn, "SELECT * FROM kategori");
  $datadestinasi = mysqli_query($conn, "SELECT * FROM destinasi")
?>

  <nav class="navbar navbar-expand-lg navbar-light fixed-top py-5 d-block" data-navbar-on-scroll="data-navbar-on-scroll">
    <div class="container"><a class="navbar-brand" href="index.php"><img src="assets/img/logo.svg" height="34" alt="logo" /></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"> </span></button>
      <div class="collapse navbar-collapse border-top border-lg-0 mt-4 mt-lg-0" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto pt-2 pt-lg-0 font-base align-items-lg-center align-items-start">

          <li class="nav-item dropdown px-3">
            <a class="d-inline-block ps-0 py-2 pe-3 text-decoration-none dropdown-toggle fw-medium"
              href="#"
              id="navbarDropdown"
              role="button"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              Kategori
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg"
              style="border-radius: 0.3rem;"
              aria-labelledby="navbarDropdown">
              <?php if (mysqli_num_rows($datakategori) > 0) { ?>
                <?php while ($row = mysqli_fetch_array($datakategori)) { ?>
                  <li>
                    <a class="dropdown-item"
                      href="wisata.php?id=<?= $row['kategori_NAMA']; ?>">
                      <?= $row['kategori_NAMA']; ?>
                    </a>
                  </li>
                <?php } ?>
              <?php } ?>
            </ul>
          </li>


          <li class="nav-item dropdown px-3">
            <a class="d-inline-block ps-0 py-2 pe-3 text-decoration-none dropdown-toggle fw-medium"
              href="#"
              id="navbarDropdown"
              role="button"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              Destination
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg"
              style="border-radius: 0.3rem;"
              aria-labelledby="navbarDropdown">
              <?php if (mysqli_num_rows($datadestinasi) > 0) { ?>
                <?php while ($row = mysqli_fetch_array($datadestinasi)) { ?>
                  <li>
                    <a class="dropdown-item"
                      href="destination.php?destinasi=<?= $row['destinasi_ID']; ?>">
                      <?= $row['destinasi_NAMA']; ?>
                    </a>
                  </li>
                <?php } ?>
              <?php } ?>
            </ul>
          </li>

          <li class="nav-item px-3 px-xl-4"><a class="nav-link fw-medium" aria-current="page" href="booking2.php">Booking</a></li>
          <li class="nav-item px-3 px-xl-4"><a class="nav-link fw-medium" aria-current="page" href="testimoni2.php">Testimonial</a></li>
          <li class="nav-item px-3 px-xl-4"><a class="nav-link fw-medium" aria-current="page" href="#!">Login</a></li>
          <li class="nav-item px-3 px-xl-4"><a class="btn btn-outline-dark order-1 order-lg-0 fw-medium" href="#!">Sign Up</a></li>
          <li class="nav-item dropdown px-3 px-lg-0"> <a class="d-inline-block ps-0 py-2 pe-3 text-decoration-none dropdown-toggle fw-medium" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">EN</a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius:0.3rem;" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#!">EN</a></li>
              <li><a class="dropdown-item" href="#!">BN</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>