<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $tanggal_pesanan = $_POST['tanggal_pesanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $harga = $_POST['harga'];

    if (empty($nama_lengkap) || empty($alamat) || empty($no_hp) || empty($email) || empty($tanggal_pesanan) || empty($nama_layanan) || empty($harga)) {
        die("Semua field harus diisi!");
    }

    // Dapatkan ID_Layanan berdasarkan Nama_Layanan
    $query_get_layanan = "SELECT ID_Layanan FROM Layanan WHERE Nama_Layanan = '$nama_layanan'";
    $result_get_layanan = mysqli_query($koneksi, $query_get_layanan);
    
    if (mysqli_num_rows($result_get_layanan) == 0) {
        die("Layanan tidak ditemukan!");
    }
    $row_layanan = mysqli_fetch_assoc($result_get_layanan);
    $id_layanan = $row_layanan['ID_Layanan'];

    // Cek apakah pelanggan sudah ada
    $query_cek_pelanggan = "SELECT ID_Pelanggan FROM Pelanggan 
                            WHERE Email = '$email' 
                            AND Nama_Lengkap = '$nama_lengkap' 
                            AND Alamat = '$alamat' 
                            AND No_HP = '$no_hp'";
    $result_cek_pelanggan = mysqli_query($koneksi, $query_cek_pelanggan);

    if (mysqli_num_rows($result_cek_pelanggan) > 0) {
        $row_pelanggan = mysqli_fetch_assoc($result_cek_pelanggan);
        $id_pelanggan = $row_pelanggan['ID_Pelanggan'];
    } else {
        $query_tambah_pelanggan = "INSERT INTO Pelanggan (Nama_Lengkap, Alamat, No_HP, Email) 
                                   VALUES ('$nama_lengkap', '$alamat', '$no_hp', '$email')";
        
        if (mysqli_query($koneksi, $query_tambah_pelanggan)) {
            $id_pelanggan = mysqli_insert_id($koneksi);
        } else {
            die("Error: Gagal menambahkan pelanggan baru. " . mysqli_error($koneksi));
        }
    }

    // Tambahkan pesanan baru dengan ID_Layanan
    $query_tambah_pesanan = "INSERT INTO Pesanan (ID_Pelanggan, ID_Layanan, Tanggal_Pesanan, Nama_Layanan, Harga, Status, Nama_Lengkap) 
                             VALUES ('$id_pelanggan', '$id_layanan', '$tanggal_pesanan', '$nama_layanan', '$harga', 'Menunggu', '$nama_lengkap')";

    if (mysqli_query($koneksi, $query_tambah_pesanan)) {
        header("Location: pesanan.php");
        exit();
    } else {
        die("Error: Gagal menambahkan pesanan. " . mysqli_error($koneksi));
    }
} else {
    header("Location: pesanan.php");
    exit();
}
?>