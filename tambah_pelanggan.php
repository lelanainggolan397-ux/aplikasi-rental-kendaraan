
<?php
include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $no_identitas = trim($_POST['no_identitas']);
    $no_telepon = trim($_POST['no_telepon']);
    $alamat = trim($_POST['alamat']);

    if ($nama == "" || $no_identitas == "" || $no_telepon == "" || $alamat == "") {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $query = mysqli_prepare($conn, 
            "INSERT INTO pelanggan (nama, no_identitas, no_telepon, alamat)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $query, "ssss",
            $nama, $no_identitas, $no_telepon, $alamat
        );

        if (mysqli_stmt_execute($query)) {
            header("Location: pelanggan.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Data Pelanggan</h2>

    <?php if ($pesan != ""): ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Nomor Identitas</label><br>
        <input type="text" name="no_identitas" required><br><br>

        <label>Nomor Telepon</label><br>
        <input type="text" name="no_telepon" required><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" required></textarea><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="pelanggan.php">Kembali</a>
    </form>
</div>

</body>
</html>
