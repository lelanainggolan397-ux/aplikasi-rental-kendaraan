
<?php
include "koneksi.php";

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>Rental Kendaraan</h2>
        <a href="index.php">Dashboard</a>
        <a href="kendaraan.php">Data Kendaraan</a>
        <a href="pelanggan.php">Data Pelanggan</a>
        <a href="penyewaan.php" class="active">Data Penyewaan</a>
    </aside>

    <main class="main">

        <div class="header">
            <h1>Data Penyewaan</h1>
            <p>Kelola transaksi penyewaan kendaraan.</p>
        </div>

        <div class="info">
            <h2>Daftar Penyewaan</h2>
            <br>

            <a href="tambah_penyewaan.php"
               style="background:#2563eb;color:white;padding:12px 18px;text-decoration:none;border-radius:7px;display:inline-block;">
                + Tambah Penyewaan
            </a>

            <br><br>

            <table width="100%" cellpadding="10" cellspacing="0">

                <tr bgcolor="#e5e7eb">
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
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

                    <td>
                        <?php if ($data['status_penyewaan'] == 'Berlangsung') { ?>

                            <a href="selesai_penyewaan.php?id=<?php echo $data['id_penyewaan']; ?>"
                               onclick="return confirm('Apakah kendaraan sudah dikembalikan dan penyewaan ingin diselesaikan?');"
                               style="background:#16a34a;color:white;padding:7px 12px;text-decoration:none;border-radius:5px;display:inline-block;">
                                Selesaikan
                            </a>

                        <?php } else { ?>

                            <span style="color:green;font-weight:bold;">
                                Selesai
                            </span>

                        <?php } ?>
                    </td>

                </tr>
                <?php } ?>

            </table>
        </div>

    </main>
</div>

</body>
</html>
