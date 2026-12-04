
<?php
include "koneksi.php";

$pesan = "";

// Proses hapus kendaraan
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['id_kendaraan'];

    // Memeriksa apakah kendaraan sedang digunakan dalam penyewaan
    $cek = mysqli_prepare(
        $conn,
        "SELECT COUNT(*) AS total FROM penyewaan WHERE id_kendaraan = ?"
    );

    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);
    $jumlah = mysqli_fetch_assoc($hasil)['total'];

    if ($jumlah > 0) {
        $pesan = "Kendaraan tidak dapat dihapus karena sudah memiliki riwayat penyewaan.";
    } else {

        $hapus = mysqli_prepare(
            $conn,
            "DELETE FROM kendaraan WHERE id_kendaraan = ?"
        );

        mysqli_stmt_bind_param($hapus, "i", $id);

        if (mysqli_stmt_execute($hapus)) {
            header("Location: kendaraan.php");
            exit;
        } else {
            $pesan = "Gagal menghapus kendaraan.";
        }
    }
}

// Mengambil semua data kendaraan
$query = mysqli_query($conn, "SELECT * FROM kendaraan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>Rental Kendaraan</h2>

        <a href="index.php">Dashboard</a>
        <a href="kendaraan.php" class="active">Data Kendaraan</a>
        <a href="pelanggan.php">Data Pelanggan</a>
        <a href="penyewaan.php">Data Penyewaan</a>
    </aside>

    <main class="main">

        <div class="header">
            <h1>Data Kendaraan</h1>
            <p>Kelola informasi kendaraan yang tersedia untuk disewakan.</p>
        </div>

        <div class="info">

            <h2>Daftar Kendaraan</h2>
            <br>

            <a href="tambah_kendaraan.php"
               style="background:#2563eb;color:white;
               padding:12px 18px;text-decoration:none;
               border-radius:7px;display:inline-block;">
               + Tambah Kendaraan
            </a>

            <br><br>

            <?php if ($pesan != "") { ?>
                <p style="color:red;">
                    <?php echo htmlspecialchars($pesan); ?>
                </p>
                <br>
            <?php } ?>

            <table width="100%" cellpadding="12" cellspacing="0">

                <tr bgcolor="#e5e7eb">
                    <th>ID</th>
                    <th>Nama Kendaraan</th>
                    <th>Jenis</th>
                    <th>Nomor Polisi</th>
                    <th>Harga per Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($data = mysqli_fetch_assoc($query)) { ?>

                <tr align="center">

                    <td>
                        <?php echo $data['id_kendaraan']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['nama_kendaraan']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['jenis']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['nomor_polisi']); ?>
                    </td>

                    <td>
                        Rp <?php echo number_format($data['harga_sewa_per_hari'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['status']); ?>
                    </td>

                    <td>

                        <a href="edit_kendaraan.php?id=<?php echo $data['id_kendaraan']; ?>"
                           style="background:#2563eb;color:white;
                           padding:7px 12px;text-decoration:none;
                           border-radius:5px;display:inline-block;">
                           Edit
                        </a>

                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus kendaraan ini?');">

                            <input type="hidden" name="id_kendaraan"
                                   value="<?php echo $data['id_kendaraan']; ?>">

                            <button type="submit" name="hapus"
                                    style="background:#dc2626;color:white;
                                    padding:7px 12px;border:none;
                                    border-radius:5px;cursor:pointer;">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </main>

</div>

</body>
</html>
