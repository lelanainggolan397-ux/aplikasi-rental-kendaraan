
<?php
include "koneksi.php";

// Mengambil ID kendaraan dari URL
$id = $_GET['id'] ?? '';

if (!ctype_digit((string)$id) || (int)$id < 1) {
    die("ID kendaraan tidak valid.");
}

$id = (int)$id;

// Memeriksa apakah kendaraan sedang digunakan dalam transaksi penyewaan
$cek = mysqli_prepare(
    $conn,
    "SELECT id_penyewaan FROM penyewaan WHERE id_kendaraan = ? LIMIT 1"
);

mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);

$hasil = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($hasil) > 0) {
    echo "<script>
        alert('Kendaraan tidak dapat dihapus karena sudah memiliki data penyewaan.');
        window.location='kendaraan.php';
    </script>";
    exit;
}

// Menghapus kendaraan
$hapus = mysqli_prepare(
    $conn,
    "DELETE FROM kendaraan WHERE id_kendaraan = ?"
);

mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus)) {
    echo "<script>
        alert('Data kendaraan berhasil dihapus.');
        window.location='kendaraan.php';
    </script>";
    exit;
} else {
    echo "<script>
        alert('Gagal menghapus data kendaraan.');
        window.location='kendaraan.php';
    </script>";
    exit;
}
?>
