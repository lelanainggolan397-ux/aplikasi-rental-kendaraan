
<?php
include "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID pelanggan tidak valid.");
}

$id = (int) $_GET['id'];

$query = mysqli_prepare($conn, 
    "SELECT * FROM pelanggan WHERE id_pelanggan = ?"
);
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pelanggan tidak ditemukan.");
}

$pesan = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $no_identitas = trim($_POST['no_identitas']);
    $no_telepon = trim($_POST['no_telepon']);
    $alamat = trim($_POST['alamat']);

    if ($nama == "" || $no_identitas == "" ||
        $no_telepon == "" || $alamat == "") {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $update = mysqli_prepare($conn,
            "UPDATE pelanggan
             SET nama = ?, no_identitas = ?,
                 no_telepon = ?, alamat = ?
             WHERE id_pelanggan = ?"
        );

        mysqli_stmt_bind_param(
            $update, "ssssi",
            $nama, $no_identitas, $no_telepon, $alamat, $id
        );

        if (mysqli_stmt_execute($update)) {
            header("Location: pelanggan.php");
            exit;
        } else {
            $pesan = "Gagal memperbarui data pelanggan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Data Pelanggan</h2>

    <?php if ($pesan != ""): ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama"
            value="<?php echo htmlspecialchars($data['nama']); ?>"
            required><br><br>

        <label>Nomor Identitas</label><br>
        <input type="text" name="no_identitas"
            value="<?php echo htmlspecialchars($data['no_identitas']); ?>"
            required><br><br>

        <label>Nomor Telepon</label><br>
        <input type="text" name="no_telepon"
            value="<?php echo htmlspecialchars($data['no_telepon']); ?>"
            required><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" required><?php
            echo htmlspecialchars($data['alamat']);
        ?></textarea><br><br>

        <button type="submit" name="update">Update</button>
        <a href="pelanggan.php">Kembali</a>
    </form>
</div>

</body>
</html>
