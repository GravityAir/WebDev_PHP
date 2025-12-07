<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "pariwisata";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Koneksi Failed: " . $conn->connect_error);
    }
?>