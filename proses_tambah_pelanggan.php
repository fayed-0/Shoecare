<?php
include 'config.php'; // Pastikan file config.php sudah ada

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    // Insert data pelanggan ke database
    $query = "INSERT INTO Pelanggan (Nama_Lengkap, Email, No_HP, Alamat) 
              VALUES ('$nama', '$email', '$telepon', '$alamat')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: tables.php"); // Redirect ke halaman utama setelah berhasil tambah data
    } else {
        die("Gagal menambahkan data: " . mysqli_error($koneksi));
    }
}
?>