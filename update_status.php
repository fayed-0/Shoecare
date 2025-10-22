<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idPesanan = $_POST['id'];
    $status = $_POST['status'];

    // Update status pesanan
    $query = "UPDATE Pesanan SET Status = ? WHERE ID_Pesanan = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("si", $status, $idPesanan);
    $stmt->execute();

    // Jika status diubah menjadi "Selesai", pindahkan ke tabel pembayaran
    if ($status == "Selesai") {
        // Ambil data pesanan
        $queryPesanan = "SELECT * FROM Pesanan WHERE ID_Pesanan = ?";
        $stmtPesanan = $koneksi->prepare($queryPesanan);
        $stmtPesanan->bind_param("i", $idPesanan);
        $stmtPesanan->execute();
        $resultPesanan = $stmtPesanan->get_result();
        $pesanan = $resultPesanan->fetch_assoc();

        // Masukkan data ke tabel pembayaran
        $queryPembayaran = "INSERT INTO Pembayaran (ID_Pesanan, ID_Pelanggan, Tanggal_Pesanan, Nama_Layanan, Harga, Nama_Lengkap) VALUES (?, ?, ?, ?, ?, ?)";
        $stmtPembayaran = $koneksi->prepare($queryPembayaran);
        $stmtPembayaran->bind_param("iissss", $pesanan['ID_Pesanan'], $pesanan['ID_Pelanggan'], $pesanan['Tanggal_Pesanan'], $pesanan['Nama_Layanan'], $pesanan['Harga'], $pesanan['Nama_Lengkap']);
        $stmtPembayaran->execute();

        // Update kolom is_paid menjadi TRUE
        $queryUpdatePaid = "UPDATE Pesanan SET is_paid = TRUE WHERE ID_Pesanan = ?";
        $stmtUpdatePaid = $koneksi->prepare($queryUpdatePaid);
        $stmtUpdatePaid->bind_param("i", $idPesanan);
        $stmtUpdatePaid->execute();
    }

    echo "Status berhasil diupdate!";
} else {
    echo "Invalid request!";
}
?>