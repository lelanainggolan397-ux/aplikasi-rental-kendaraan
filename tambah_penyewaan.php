
<?php
include "koneksi.php";

$pesan = "";

// Mengambil data pelanggan
$pelanggan = mysqli_query($conn,
    "SELECT * FROM pelanggan ORDER BY nama ASC"
);

// Mengambil kendaraan yang tersedia
$kendaraan = mysqli_query($conn,
    "SELECT * FROM kendaraan
     WHERE status = 'Tersedia'
     ORDER BY nama_kendaraan ASC"
);

// Mengambil ID pengguna pertama
$user = mysqli_query($conn,
    "SELECT id_user FROM user LIMIT 1"
);
$data_user = mysqli_fetch_assoc($user);

if (isset($_POST['simpan'])) {

    $id_pelanggan = (int) $_POST['id_pelanggan'];
    $id_kendaraan = (int) $_POST['id_kendaraan'];
    $tanggal_sewa = $_POST['tanggal_sewa'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    if (!$data_user) {
        $pesan = "Data pengguna belum tersedia pada tabel user.";
    } elseif ($id_pelanggan <= 0 || $id_kendaraan <= 0) {
        $pesan = "Pilih pelanggan dan kendaraan terlebih dahulu.";
    } elseif ($tanggal_sewa == "" || $tanggal_kembali == "") {
        $pesan = "Tanggal sewa dan tanggal kembali wajib diisi.";
    } elseif ($tanggal_kembali < $tanggal_sewa) {
        $pesan = "Tanggal kembali tidak boleh sebelum tanggal sewa.";
    } else {

        // Menghitung lama penyewaan
        $mulai = new DateTime($tanggal_sewa);
        $selesai = new DateTime($tanggal_kembali);
        $lama = $mulai->diff($selesai)->days + 1;

        // Mengambil harga kendaraan
        $cek_kendaraan = mysqli_prepare($conn,
            "SELECT harga_sewa_per_hari, status
             FROM kendaraan
             WHERE id_kendaraan = ?"
        );

        mysqli_stmt_bind_param($cek_kendaraan, "i", $id_kendaraan);
        mysqli_stmt_execute($cek_kendaraan);
        $hasil_kendaraan = mysqli_stmt_get_result($cek_kendaraan);
        $data_kendaraan = mysqli_fetch_assoc($hasil_kendaraan);

        if (!$data_kendaraan) {
            $pesan = "Kendaraan tidak ditemukan.";
        } elseif ($data_kendaraan['status'] != 'Tersedia') {
            $pesan = "Kendaraan sudah tidak tersedia.";
        } else {

            $harga_per_hari = (float) $data_kendaraan['harga_sewa_per_hari'];
            $total_harga = $lama * $harga_per_hari;
            $id_user = (int) $data_user['id_user'];

            // Menyimpan transaksi penyewaan
            $simpan = mysqli_prepare($conn,
                "INSERT INTO penyewaan
                (id_pelanggan, id_kendaraan, id_user,
                 tanggal_sewa, tanggal_kembali,
                 total_harga, status_penyewaan)
                VALUES (?, ?, ?, ?, ?, ?, 'Berlangsung')"
            );

            mysqli_stmt_bind_param(
                $simpan,
                "iiissd",
                $id_pelanggan,
                $id_kendaraan,
                $id_user,
                $tanggal_sewa,
                $tanggal_kembali,
                $total_harga
            );

            if (mysqli_stmt_execute($simpan)) {

                // Mengubah status kendaraan menjadi Disewa
                $ubah_status = mysqli_prepare($conn,
                    "UPDATE kendaraan
                     SET status = 'Disewa'
                     WHERE id_kendaraan = ?"
                );

                mysqli_stmt_bind_param($ubah_status, "i", $id_kendaraan);
                mysqli_stmt_execute($ubah_status);

                header("Location: penyewaan.php");
                exit;

            } else {
                $pesan = "Gagal menyimpan penyewaan: " .
                         mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyewaan</title>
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
            <h1>Tambah Penyewaan</h1>
            <p>Masukkan informasi transaksi penyewaan kendaraan.</p>
        </div>

        <div class="info">

            <h2>Formulir Penyewaan</h2>

            <?php if ($pesan != ""): ?>
                <p style="color:red;">
                    <?php echo htmlspecialchars($pesan); ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <label>Nama Pelanggan</label><br>
                <select name="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>

                    <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                        <option value="<?php echo $p['id_pelanggan']; ?>">
                            <?php echo htmlspecialchars($p['nama']); ?>
                        </option>
                    <?php } ?>

                </select>

                <br><br>

                <label>Nama Kendaraan</label><br>
                <select name="id_kendaraan" required>
                    <option value="">-- Pilih Kendaraan --</option>

                    <?php while ($k = mysqli_fetch_assoc($kendaraan)) { ?>
                        <option value="<?php echo $k['id_kendaraan']; ?>">
                            <?php echo htmlspecialchars($k['nama_kendaraan']); ?>
                            - Rp <?php echo number_format($k['harga_sewa_per_hari'], 0, ',', '.'); ?>/hari
                        </option>
                    <?php } ?>

                </select>

                <br><br>

                <label>Tanggal Sewa</label><br>
                <input type="date" name="tanggal_sewa" required>

                <br><br>

                <label>Tanggal Kembali</label><br>
                <input type="date" name="tanggal_kembali" required>

                <br><br>

                <button type="submit" name="simpan">
                    Simpan Penyewaan
                </button>

                <a href="penyewaan.php">Kembali</a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
