<?php
include 'config.php'; // Pastikan file config.php sudah ada

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    

    // Insert data Layanan ke database
    $query = "INSERT INTO Layanan (Nama_Layanan, Harga) 
              VALUES ('$nama', '$harga')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: tables.php"); // Redirect ke halaman utama setelah berhasil tambah data
    } else {
        die("Gagal menambahkan data: " . mysqli_error($koneksi));
    }
}
?>