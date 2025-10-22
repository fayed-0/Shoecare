<?php
// Sambungkan ke database
include 'config.php';

// Cek apakah parameter ID ada
if (isset($_GET['id'])) {
    $id_pesanan = $_GET['id'];

    // Query untuk menghapus pesanan berdasarkan ID_Pesanan
    $query_hapus_pesanan = "DELETE FROM Pesanan WHERE ID_Pesanan = '$id_pesanan'";

    // Eksekusi query
    if (mysqli_query($koneksi, $query_hapus_pesanan)) {
        // Jika berhasil, redirect ke halaman pesanan.php
        header("Location: pesanan.php");
        exit();
    } else {
        // Jika gagal, tampilkan pesan error
        die("Error: Gagal menghapus pesanan. " . mysqli_error($koneksi));
    }
} else {
    // Jika parameter ID tidak ada, redirect ke halaman pesanan.php
    header("Location: pesanan.php");
    exit();
}
?>