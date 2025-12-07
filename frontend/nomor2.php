<?php
include('../backend/includes/config.php');
$query = mysqli_query($conn, "SELECT * FROM celvin");
?>

<?php include("head.php") ?>

<body>
    <div class="container-xxl w-50" style="margin-bottom: 100px;">
        <div class="text-center">
            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
            <img src="../backend/images/<?= $row['foto']; ?>" width="100px" class="img-fluid my-2 rounded-circle my-4">
            <p><?= $row['isi']; ?></p>
            <h3><?= $row['Ycelvin']; ?></h3>
            <p><?= $row['Y825230066']; ?></p>
            <?php } ?>
        </div>
    </div>
</body>

</html>