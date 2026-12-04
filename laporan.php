
<?php
include "koneksi.php";

// Mengambil seluruh data penyewaan
$query = mysqli_query($conn, "
    SELECT
        penyewaan.*,
        pelanggan.nama,
        kendaraan.nama_kendaraan
    FROM penyewaan
    JOIN pelanggan
        ON penyewaan.id_pelanggan = pelanggan.id_pelanggan
    JOIN kendaraan
        ON penyewaan.id_kendaraan = kendaraan.id_kendaraan
    ORDER BY penyewaan.id_penyewaan DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

// Menghitung total pendapatan dari penyewaan yang selesai
$pendapatan = mysqli_query($conn, "
    SELECT SUM(total_harga) AS total_pendapatan
    FROM penyewaan
    WHERE status_penyewaan = 'Selesai'
");

if (!$pendapatan) {
    die("Perhitungan pendapatan gagal: " . mysqli_error($conn));
}

$hasil_pendapatan = mysqli_fetch_assoc($pendapatan);
$total_pendapatan = $hasil_pendapatan['total_pendapatan'] ?? 0;

// Menghitung jumlah transaksi
$jumlah_transaksi = mysqli_num_rows($query);

// Tanggal cetak
$tanggal_cetak = date('d-m-Y');

// Mengembalikan posisi data agar bisa dibaca kembali
mysqli_data_seek($query, 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyewaan</title>
    <link rel="stylesheet" href="assets/style.css">

    <style>
        .tombol-cetak {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
        }

        .ringkasan {
            background: #f0fdf4;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .ringkasan h1 {
            color: #16a34a;
            margin-top: 10px;
        }

        .tabel-laporan {
            width: 100%;
            border-collapse: collapse;
        }

        .tabel-laporan th,
        .tabel-laporan td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .tabel-laporan th {
            background: #e5e7eb;
        }

        .judul-cetak {
            display: none;
        }

        @media print {
            body {
                background: white;
            }

            .sidebar,
            .tombol-cetak,
            .header p {
                display: none !important;
            }

            .container {
                display: block;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .main {
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .info {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }

            .judul-cetak {
                display: block;
                text-align: center;
                margin-bottom: 25px;
            }

            .ringkasan {
                background: white;
                border: 1px solid #ddd;
            }

            .tabel-laporan {
                font-size: 11px;
            }

            .tabel-laporan th,
            .tabel-laporan td {
                padding: 7px;
            }

            @page {
                size: landscape;
                margin: 15mm;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <aside class="sidebar">
        <h2>Rental Kendaraan</h2>

        <a href="index.php">Dashboard</a>
        <a href="kendaraan.php">Data Kendaraan</a>
        <a href="pelanggan.php">Data Pelanggan</a>
        <a href="penyewaan.php">Data Penyewaan</a>
        <a href="laporan.php" class="active">Laporan Penyewaan</a>
    </aside>

    <main class="main">

        <div class="header">
            <h1>Laporan Penyewaan</h1>
            <p>Riwayat transaksi dan pendapatan rental kendaraan.</p>
        </div>

        <div class="info">

            <div class="judul-cetak">
                <h1>LAPORAN PENYEWAAN KENDARAAN</h1>
                <p>Rental Kendaraan</p>
                <p>Tanggal Cetak: <?php echo $tanggal_cetak; ?></p>
                <hr>
            </div>

            <button onclick="window.print()" class="tombol-cetak">
                Cetak Laporan
            </button>

            <br><br>

            <div class="ringkasan">

                <h2>Total Pendapatan</h2>

                <h1>
                    Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>
                </h1>

                <p>
                    Jumlah seluruh transaksi:
                    <strong><?php echo $jumlah_transaksi; ?> transaksi</strong>
                </p>

            </div>

            <h2>Riwayat Penyewaan</h2>

            <br>

            <table class="tabel-laporan">

                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>

                <?php while ($data = mysqli_fetch_assoc($query)) { ?>

                <tr align="center">

                    <td><?php echo $data['id_penyewaan']; ?></td>

                    <td><?php echo htmlspecialchars($data['nama']); ?></td>

                    <td><?php echo htmlspecialchars($data['nama_kendaraan']); ?></td>

                    <td><?php echo $data['tanggal_sewa']; ?></td>

                    <td><?php echo $data['tanggal_kembali']; ?></td>

                    <td>
                        Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['status_penyewaan']); ?>
                    </td>

                </tr>

                <?php } ?>

            </table>

            <br>

            <p style="text-align:right;">
                Dicetak pada: <?php echo $tanggal_cetak; ?>
            </p>

        </div>

    </main>

</div>

</body>
</html>
