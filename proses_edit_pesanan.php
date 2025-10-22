<?php
include 'config.php'; // Pastikan path-nya benar

// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id_pesanan = $_POST['id'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal_pesanan = $_POST['tanggal_pesanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $nama_lengkap = $_POST['nama_lengkap'];

    // Query untuk mengupdate data pesanan
    $query = "UPDATE Pesanan 
              SET ID_Pelanggan = '$id_pelanggan', 
                  Tanggal_Pesanan = '$tanggal_pesanan', 
                  Nama_Layanan = '$nama_layanan', 
                  Harga = '$harga', 
                  Status = '$status' 
              WHERE ID_Pesanan = '$id_pesanan'";

    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        // Jika query berhasil, redirect ke halaman pesanan.php
        header("Location: pesanan.php");
        exit();
    } else {
        // Jika query gagal, tampilkan pesan error
        die("Query error: " . mysqli_error($koneksi));
    }
} else {
    // Jika data tidak dikirim melalui metode POST, redirect ke halaman pesanan.php
    header("Location: pesanan.php");
    exit();
}
?>