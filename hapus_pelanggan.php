
<?php
include "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID pelanggan tidak valid.");
}

$id = (int) $_GET['id'];

// Periksa apakah pelanggan masih memiliki data penyewaan
$cek = mysqli_prepare($conn,
    "SELECT id_penyewaan FROM penyewaan WHERE id_pelanggan = ?"
);
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
$hasil = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($hasil) > 0) {
    echo "<script>
        alert('Pelanggan tidak dapat dihapus karena masih memiliki data penyewaan!');
        window.location='pelanggan.php';
    </script>";
    exit;
}

// Hapus pelanggan
$hapus = mysqli_prepare($conn,
    "DELETE FROM pelanggan WHERE id_pelanggan = ?"
);
mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus)) {
    header("Location: pelanggan.php");
    exit;
} else {
    echo "Gagal menghapus data pelanggan.";
}
?>
