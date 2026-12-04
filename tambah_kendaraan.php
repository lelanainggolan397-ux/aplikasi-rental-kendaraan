
<?php
include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama_kendaraan'];
    $jenis = $_POST['jenis'];
    $nomor = $_POST['nomor_polisi'];
    $harga = $_POST['harga_sewa_per_hari'];
    $status = $_POST['status'];

    $query = "INSERT INTO kendaraan
              (nama_kendaraan, jenis, nomor_polisi,
               harga_sewa_per_hari, status)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssds",
        $nama,
        $jenis,
        $nomor,
        $harga,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: kendaraan.php");
        exit;
    } else {
        $pesan = "Gagal menambahkan kendaraan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kendaraan</title>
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
            <h1>Tambah Kendaraan</h1>
            <p>Masukkan informasi kendaraan baru.</p>
        </div>

        <div class="info">

            <h2>Formulir Kendaraan</h2>
            <br>

            <?php if ($pesan != "") { ?>
                <p><?php echo $pesan; ?></p>
            <?php } ?>

            <form method="POST">

                <label>Nama Kendaraan</label><br>
                <input type="text" name="nama_kendaraan"
                       placeholder="Contoh: Honda Vario"
                       required><br><br>

                <label>Jenis Kendaraan</label><br>
                <select name="jenis" required>
                    <option value="">Pilih Jenis</option>
                    <option value="Mobil">Mobil</option>
                    <option value="Motor">Motor</option>
                </select><br><br>

                <label>Nomor Polisi</label><br>
                <input type="text" name="nomor_polisi"
                       placeholder="Contoh: DB 1234 CD"
                       required><br><br>

                <label>Harga Sewa Per Hari (Rp)</label><br>
                <input type="number" name="harga_sewa_per_hari"
                       min="1" step="0.01"
                       placeholder="Contoh: 150000"
                       required><br><br>

                <label>Status Kendaraan</label><br>
                <select name="status" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Disewa">Disewa</option>
                    <option value="Perawatan">Perawatan</option>
                </select><br><br>

                <button type="submit" name="simpan"
                        style="background:#2563eb;color:white;
                        padding:12px 22px;border:none;
                        border-radius:7px;cursor:pointer;">
                    Simpan Kendaraan
                </button>

                <a href="kendaraan.php"
                   style="margin-left:10px;color:#555;">
                    Kembali
                </a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
