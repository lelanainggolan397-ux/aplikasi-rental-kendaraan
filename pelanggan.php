
<?php
include "koneksi.php";

// Mengambil seluruh data pelanggan
$query = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>Rental Kendaraan</h2>

        <a href="index.php">Dashboard</a>
        <a href="kendaraan.php">Data Kendaraan</a>
        <a href="pelanggan.php" class="active">Data Pelanggan</a>
        <a href="penyewaan.php">Data Penyewaan</a>
    </aside>

    <main class="main">

        <div class="header">
            <h1>Data Pelanggan</h1>
            <p>Kelola informasi pelanggan rental kendaraan.</p>
        </div>

        <div class="info">

            <h2>Daftar Pelanggan</h2>
            <br>

            <a href="tambah_pelanggan.php"
               style="background:#2563eb;color:white;
               padding:12px 18px;text-decoration:none;
               border-radius:7px;display:inline-block;">
               + Tambah Pelanggan
            </a>

            <br><br>

            <table width="100%" cellpadding="12" cellspacing="0">

                <tr bgcolor="#e5e7eb">
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>No. Identitas</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($data = mysqli_fetch_assoc($query)) { ?>

                <tr align="center">

                    <td><?php echo $data['id_pelanggan']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($data['nama']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['no_identitas']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['no_telepon']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['alamat']); ?>
                    </td>

                    <td>
                        <a href="edit_pelanggan.php?id=<?php echo $data['id_pelanggan']; ?>"
                           style="background:#2563eb;color:white;
                           padding:7px 12px;text-decoration:none;
                           border-radius:5px;display:inline-block;">
                           Edit
                        </a>

                        <a href="hapus_pelanggan.php?id=<?php echo $data['id_pelanggan']; ?>"
                           onclick="return confirm('Yakin ingin menghapus pelanggan ini?');"
                           style="background:#dc2626;color:white;
                           padding:7px 12px;text-decoration:none;
                           border-radius:5px;display:inline-block;">
                           Hapus
                        </a>
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </main>

</div>

</body>
</html>
