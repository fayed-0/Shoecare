<?php
include 'config.php'; // Pastikan koneksi database sudah benar

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data
    $query = "DELETE FROM Layanan WHERE ID_Layanan = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        // Redirect kembali ke halaman layanan setelah berhasil menghapus
        header("Location: layanan.php");
        exit();
    } else {
        die("Gagal menghapus data: " . mysqli_error($koneksi));
    }
} else {
    die("ID tidak ditemukan");
}
?>