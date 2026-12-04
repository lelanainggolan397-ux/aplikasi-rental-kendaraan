
<?php
include "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID penyewaan tidak valid.");
}

$id = (int) $_GET['id'];

// Mengambil data penyewaan
$query = mysqli_prepare($conn,
    "SELECT id_kendaraan, status_penyewaan
     FROM penyewaan
     WHERE id_penyewaan = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data penyewaan tidak ditemukan.");
}

if ($data['status_penyewaan'] == 'Selesai') {
    die("Penyewaan ini sudah diselesaikan.");
}

$id_kendaraan = (int) $data['id_kendaraan'];

// Mulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Mengubah status penyewaan
    $update_penyewaan = mysqli_prepare($conn,
        "UPDATE penyewaan
         SET status_penyewaan = 'Selesai'
         WHERE id_penyewaan = ?"
    );

    mysqli_stmt_bind_param($update_penyewaan, "i", $id);
    mysqli_stmt_execute($update_penyewaan);

    // Mengubah status kendaraan
    $update_kendaraan = mysqli_prepare($conn,
        "UPDATE kendaraan
         SET status = 'Tersedia'
         WHERE id_kendaraan = ?"
    );

    mysqli_stmt_bind_param($update_kendaraan, "i", $id_kendaraan);
    mysqli_stmt_execute($update_kendaraan);

    mysqli_commit($conn);

    header("Location: penyewaan.php");
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);
    die("Gagal menyelesaikan penyewaan.");
}
?>
