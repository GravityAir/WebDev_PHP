<?php
    include('../backend/includes/config.php');
    $query = mysqli_query($conn, "SELECT * FROM kategori");
?>

<?php include("head.php") ?>

<body>
  <div class="container-xxl">
    <div class="row d-flex justify-content-between border-bottom gap-4">
      <div class="col">
        <h3 class="border-bottom">PesonaJawa.com</h3>
        <p>Wisata Jawa Mempesona</p>
        <h3 class="border-bottom">Pariwisata Solo</h3>
        <h3 class="border-bottom">Download SLPP-App</h3>
      </div>
      <div class="col mx-4">
        <h3 class="border-bottom">Travel & Hotel Information</h3>
        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
            <p><?= $row['kategori_NAMA']; ?></p>
        <?php } ?>
      </div>
      <div class="col">
          <h3 class="border-bottom">Contact Us</h3>
          <p>admin@pesonajawa.com</p>
      </div>
    </div>
  </div>
</body>
</html>


