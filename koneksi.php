
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "db_rental_kendaraan";

// Membuat koneksi ke database
$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
