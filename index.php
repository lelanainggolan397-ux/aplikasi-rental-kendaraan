
<?php
include "koneksi.php";

// Mengambil jumlah kendaraan
$query_kendaraan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM kendaraan");
$data_kendaraan = mysqli_fetch_assoc($query_kendaraan);

// Mengambil jumlah pelanggan
$query_pelanggan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan");
$data_pelanggan = mysqli_fetch_assoc($query_pelanggan);

// Mengambil jumlah penyewaan
$query_penyewaan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penyewaan");
$data_penyewaan = mysqli_fetch_assoc($query_penyewaan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rental Kendaraan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>Rental Kendaraan</h2>

        <a href="index.php" class="active">Dashboard</a>
        <a href="kendaraan.php">Data Kendaraan</a>
<a href="pelanggan.php">Data Pelanggan</a>
<a href="penyewaan.php">Data Penyewaan</a>
    </aside>

    <main class="main">

        <div class="header">
            <h1>Dashboard</h1>
            <p>Selamat datang di Sistem Informasi Rental Kendaraan.</p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Kendaraan</h3>
                <h2>
                    <?php echo $data_kendaraan['total']; ?>
                </h2>
            </div>

            <div class="card">
                <h3>Total Pelanggan</h3>
                <h2>
                    <?php echo $data_pelanggan['total']; ?>
                </h2>
            </div>

            <div class="card">
                <h3>Total Penyewaan</h3>
                <h2>
                    <?php echo $data_penyewaan['total']; ?>
                </h2>
            </div>

        </div>

        <div class="info">
            <h2>Informasi Aplikasi</h2>
            <p>
                Sistem ini digunakan untuk mengelola data kendaraan,
                pelanggan, dan transaksi penyewaan kendaraan.
            </p>
        </div>

    </main>

</div>

</body>
</html>
