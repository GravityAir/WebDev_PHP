<!DOCTYPE html>
<html lang="en">

<?php
include("includes/config.php");
ob_start();
session_start();
if (!isset($_SESSION['admin_USER'])) {
    header("Location: login.php");
}
?>
    
<?php include "includes/head.php" ?>

<body class="sb-nav-fixed">
    <?php include "includes/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "includes/menu.php" ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </main>
            <?php include "includes/footer.php" ?>
        </div>
    </div>
    <?php include "includes/jsscript.php" ?>
</body>

<?php
mysqli_close($conn);
ob_end_flush();
?>

</html>