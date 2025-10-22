<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $tanggal_pesanan = $_POST['tanggal_pesanan'];
    $id_layanan = $_POST['id_layanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $harga = $_POST['harga'];

    if (empty($nama_lengkap) || empty($alamat) || empty($no_hp) || empty($email) || 
        empty($tanggal_pesanan) || empty($id_layanan) || empty($nama_layanan) || empty($harga)) {
        die("Semua field harus diisi!");
    }

    // Cek apakah pelanggan sudah ada berdasarkan email, nama, alamat, dan no HP
    $query_cek_pelanggan = "SELECT ID_Pelanggan FROM Pelanggan 
                            WHERE Email = '$email' 
                            AND Nama_Lengkap = '$nama_lengkap' 
                            AND Alamat = '$alamat' 
                            AND No_HP = '$no_hp'";
    $result_cek_pelanggan = mysqli_query($koneksi, $query_cek_pelanggan);

    if (mysqli_num_rows($result_cek_pelanggan) > 0) {
        // Jika pelanggan sudah ada, gunakan ID pelanggan yang sudah ada
        $row_pelanggan = mysqli_fetch_assoc($result_cek_pelanggan);
        $id_pelanggan = $row_pelanggan['ID_Pelanggan'];
    } else {
        // Jika pelanggan belum ada, tambahkan pelanggan baru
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
        header("Location: landingpage.php?success=1");
        exit();
    } else {
        die("Error: Gagal menambahkan pesanan. " . mysqli_error($koneksi));
    }
} else {
    header("Location: landingpage.php");
    exit();
}
?>