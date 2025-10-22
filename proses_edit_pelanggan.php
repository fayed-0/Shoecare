<?php
include 'config.php'; // Pastikan file config.php sudah ada

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debug data yang dikirim
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    // Update data pelanggan
    $query = "UPDATE Pelanggan SET 
              Nama_Lengkap = '$nama', 
              Email = '$email', 
              No_HP = '$telepon', 
              Alamat = '$alamat' 
              WHERE ID_Pelanggan = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: tables.php"); // Redirect ke halaman utama setelah berhasil edit
    } else {
        die("Gagal mengupdate data: " . mysqli_error($koneksi));
    }
}
?>