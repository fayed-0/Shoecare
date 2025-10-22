<?php
include 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id']; // Ambil ID_Layanan dari form
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];

    // Update data layanan
    $query = "UPDATE Layanan SET 
              Nama_Layanan = '$nama', 
              Harga = '$harga'
              WHERE ID_Layanan = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: layanan.php"); // Redirect ke halaman layanan setelah berhasil edit
    } else {
        die("Gagal mengupdate data: " . mysqli_error($koneksi));
    }
}
?>