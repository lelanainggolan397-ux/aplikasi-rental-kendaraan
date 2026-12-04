
<?php
include "koneksi.php";

// Mengambil ID kendaraan dari URL
$id = $_GET['id'] ?? '';

if (!ctype_digit((string)$id) || (int)$id < 1) {
    die("ID kendaraan tidak valid.");
}

$id = (int)$id;

// Mengambil data kendaraan berdasarkan ID
$stmt = mysqli_prepare($conn, "SELECT * FROM kendaraan WHERE id_kendaraan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data kendaraan tidak ditemukan.");
}

$pesan = "";

// Proses menyimpan perubahan
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama_kendaraan']);
    $jenis = $_POST['jenis'];
    $nomor = trim($_POST['nomor_polisi']);
    $harga = $_POST['harga_sewa_per_hari'];
    $status = $_POST['status'];

    if (
        $nama === "" ||
        $nomor === "" ||
        !in_array($jenis, ['Mobil', 'Motor'], true) ||
        !in_array($status, ['Tersedia', 'Disewa', 'Perawatan'], true) ||
        !is_numeric($harga) ||
        (float)$harga <= 0
    ) {
        $pesan = "Periksa kembali data yang dimasukkan.";
    } else {

        $sql = "UPDATE kendaraan SET
                nama_kendaraan = ?,
                jenis = ?,
                nomor_polisi = ?,
                harga_sewa_per_hari = ?,
                status = ?
                WHERE id_kendaraan = ?";

        $update = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $update,
            "sssdsi",
            $nama,
            $jenis,
            $nomor,
            $harga,
            $status,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            header("Location: kendaraan.php");
            exit;
        } else {
            $pesan = "Gagal memperbarui data kendaraan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kendaraan</title>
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
            <h1>Edit Kendaraan</h1>
            <p>Perbarui informasi kendaraan.</p>
        </div>

        <div class="info">

            <h2>Formulir Edit Kendaraan</h2>
            <br>

            <?php if ($pesan != "") { ?>
                <p><?php echo htmlspecialchars($pesan); ?></p>
                <br>
            <?php } ?>

            <form method="POST">

                <label>Nama Kendaraan</label><br>
                <input type="text" name="nama_kendaraan"
                value="<?php echo htmlspecialchars($data['nama_kendaraan']); ?>"
                required><br><br>

                <label>Jenis Kendaraan</label><br>
                <select name="jenis" required>
                    <option value="Mobil"
                    <?php if ($data['jenis'] == 'Mobil') echo 'selected'; ?>>
                    Mobil</option>

                    <option value="Motor"
                    <?php if ($data['jenis'] == 'Motor') echo 'selected'; ?>>
                    Motor</option>
                </select><br><br>

                <label>Nomor Polisi</label><br>
                <input type="text" name="nomor_polisi"
                value="<?php echo htmlspecialchars($data['nomor_polisi']); ?>"
                required><br><br>

                <label>Harga Sewa Per Hari</label><br>
                <input type="number" name="harga_sewa_per_hari"
                value="<?php echo htmlspecialchars($data['harga_sewa_per_hari']); ?>"
                min="1" step="0.01" required><br><br>

                <label>Status Kendaraan</label><br>
                <select name="status" required>
                    <?php
                    $status_list = ['Tersedia', 'Disewa', 'Perawatan'];

                    foreach ($status_list as $s) {
                        $selected = ($data['status'] == $s) ? 'selected' : '';
                        echo "<option value='$s' $selected>$s</option>";
                    }
                    ?>
                </select><br><br>

                <button type="submit" name="update"
                style="background:#2563eb;color:white;
                padding:12px 22px;border:none;
                border-radius:7px;cursor:pointer;">
                    Update Kendaraan
                </button>

                <a href="kendaraan.php">Kembali</a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
