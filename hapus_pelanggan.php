<?php
include 'config.php'; // Pastikan file config.php sudah ada

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data pelanggan berdasarkan ID
    $query = "DELETE FROM Pelanggan WHERE ID_Pelanggan = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: tables.php"); // Redirect ke halaman utama setelah berhasil hapus
    } else {
        die("Gagal menghapus data: " . mysqli_error($koneksi));
    }
} else {
    die("ID tidak ditemukan.");
}
?>