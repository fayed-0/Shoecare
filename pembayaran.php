<?php
include 'config.php';

// Hapus data yang statusnya sudah tidak "Selesai"
$query_hapus = "DELETE FROM Pembayaran 
                WHERE ID_Pesanan IN (
                    SELECT ID_Pesanan FROM Pesanan WHERE Status != 'Selesai'
                )";
mysqli_query($koneksi, $query_hapus);

// Query untuk mengambil data pembayaran dengan status "Selesai"
$query = "SELECT Pembayaran.*, Pesanan.Tanggal_Pesanan, Pesanan.Nama_Layanan, Pesanan.Harga, Pelanggan.Nama_Lengkap, Pelanggan.No_HP 
          FROM Pembayaran 
          INNER JOIN Pesanan ON Pembayaran.ID_Pesanan = Pesanan.ID_Pesanan
          INNER JOIN Pelanggan ON Pembayaran.ID_Pelanggan = Pelanggan.ID_Pelanggan
          WHERE Pesanan.Status = 'Selesai'";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Shoecare</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-feather"></i>
                </div>
                <div class="sidebar-brand-text mx-2">Shoecare<sup></sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-layer-group"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="charts.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Charts</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="tables.php">
                    <i class="fas fa-users"></i>
                    <span>Pelanggan</span></a>
            </li>
            
            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="layanan.php">
                <i class="fas fa-cogs"></i>
                    <span>Layanan</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="pesanan.php">
                <i class="fas fa-clipboard-list"></i>
                    <span>Pesanan</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item active">
                <a class="nav-link" href="pembayaran.php">
                <i class="fas fa-credit-card"></i>
                    <span>Pembayaran</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <form class="form-inline">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </form>

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg" alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg" alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg" alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60" alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin 1</span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Table Layanan -->
                    <div class="card shadow mb-4">
                        
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Data Pembayaran</h6>

                        </div>

                        <!-- Modal Tambah Layanan -->
                        <div class="modal fade" id="tambahLayananModal" tabindex="-1" role="dialog" aria-labelledby="tambahLayananModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="tambahLayananModalLabel">Tambah Layanan</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="formTambahLayanan" method="POST" action="proses_tambah_layanan.php">
                                            <div class="form-group">
                                                <label for="nama">Layanan:</label>
                                                <input type="text" class="form-control" id="nama" name="nama" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="harga">Harga:</label>
                                                <input type="harga" class="form-control" id="harga" name="harga" required>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                        <button type="submit" form="formTambahLayanan" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Modal Tambah Layanan -->

                        <!-- Modal Edit Layanan -->
                        <div class="modal fade" id="editLayananModal" tabindex="-1" role="dialog" aria-labelledby="editLayananModalLabel" aria-hidden="true">                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editLayananModalLabel">Edit Layanan</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                    <form id="formEditLayanan" method="POST" action="proses_edit_layanan.php">
                                        <input type="hidden" id="edit_id" name="id">
                                        <div class="form-group">
                                            <label for="edit_nama">Layanan:</label>
                                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_harga">Harga:</label>
                                            <input type="text" class="form-control" id="edit_harga" name="harga" required>
                                        </div>
                                    </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                        <button type="submit" form="formEditLayanan" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Modal Edit Layanan -->

                     <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                            <!-- Modal Resi -->
                            <div class="modal fade" id="resiModal" tabindex="-1" role="dialog" aria-labelledby="resiModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="resiModalLabel">Struk Pembayaran</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="receipt-container" style="font-family: Arial, sans-serif; max-width: 300px; margin: 0 auto; border: 1px solid #ddd; padding: 15px;">
                                                <div class="receipt-header text-center mb-3">
                                                    <h4 style="margin: 0; color: #2E86C1;">Shoecare</h4>
                                                    <p style="margin: 5px 0; font-size: 12px; color: #555;">Jl. Contoh No. 123, Kota</p>
                                                    <p style="margin: 5px 0; font-size: 12px; color: #555;">Telp: 08123456789</p>
                                                    <hr style="border-top: 1px dashed #aaa; margin: 10px 0;">
                                                </div>
                                                
                                                <div class="receipt-body">
                                                    <div class="receipt-item mb-2">
                                                        <p style="margin: 3px 0; font-size: 13px;"><strong>No. Pesanan:</strong> <span id="modal-id-pesanan">-</span></p>
                                                        <p style="margin: 3px 0; font-size: 13px;"><strong>Tanggal:</strong> <span id="modal-tanggal-pesanan">-</span></p>
                                                        <p style="margin: 3px 0; font-size: 13px;"><strong>Pelanggan:</strong> <span id="modal-nama-pelanggan">-</span></p>
                                                        <hr style="border-top: 1px dashed #aaa; margin: 10px 0;">
                                                    </div>
                                                    
                                                    <div class="receipt-details mb-3">
                                                        <p style="margin: 5px 0; font-size: 14px;"><strong>Layanan:</strong></p>
                                                        <p style="margin: 3px 0; font-size: 13px;"><span id="modal-nama-layanan">-</span></p>
                                                        
                                                        <div style="display: flex; justify-content: space-between;">
                                                            <p style="margin: 3px 0; font-size: 13px;"><strong>Harga:</strong></p>
                                                            <p style="margin: 3px 0; font-size: 13px;">Rp <span id="modal-harga">-</span></p>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <div class="receipt-footer text-center mt-3">
                                                    <hr style="border-top: 1px dashed #aaa; margin: 10px 0;">
                                                    <p style="margin: 5px 0; font-size: 12px; color: #555;">Terima kasih telah mempercayai</p>
                                                    <p style="margin: 5px 0; font-size: 12px; color: #555;">layanan kami!</p>
                                                    <p style="margin: 5px 0; font-size: 10px; color: #888;">*Struk ini sebagai bukti pembayaran</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                            <button type="button" class="btn btn-success" id="btn-kirim-detail">
                                                <i class="fas fa-paper-plane"></i> Kirim ke WhatsApp
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal Table -->
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Tanggal Pesanan</th>
                                    <th>Nama Layanan</th>
                                    <th>Harga</th>
                                    <th>No HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $no . "</td>";
                                        echo "<td>" . htmlspecialchars($row["Nama_Lengkap"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["Tanggal_Pesanan"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["Nama_Layanan"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["Harga"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["No_HP"]) . "</td>";
                                        echo "<td>
                                                <button class='btn btn-info btn-sm btn-lihat-detail' 
                                                        data-id='" . $row["ID_Pesanan"] . "' 
                                                        data-nohp='" . htmlspecialchars($row["No_HP"]) . "' 
                                                        data-nama='" . htmlspecialchars($row["Nama_Lengkap"]) . "'
                                                        data-tanggal='" . htmlspecialchars($row["Tanggal_Pesanan"]) . "'
                                                        data-layanan='" . htmlspecialchars($row["Nama_Layanan"]) . "'
                                                        data-harga='" . htmlspecialchars($row["Harga"]) . "'
                                                        data-metode='" . htmlspecialchars($row["Metode_Pembayaran"]) . "'
                                                        data-tanggalbayar='" . htmlspecialchars($row["Tanggal_Pembayaran"]) . "'
                                                        data-toggle='modal' 
                                                        data-target='#resiModal'>
                                                    <i class='fas fa-eye'></i> Lihat Detail
                                                </button>
                                            </td>";
                                        echo "</tr>";
                                        $no++;
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>Tidak ada data</td></tr>";
                                }
                                ?>
                            </tbody>
                            </table>
                        </div>
                    </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="http://localhost/Shoecare/login.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var editButtons = document.querySelectorAll('.edit-btn');

        editButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var id = button.getAttribute('data-id');
                var nama = button.getAttribute('data-namalayanan');
                var harga = button.getAttribute('data-harga');

                // Isi data ke form edit
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama').value = nama;
                document.getElementById('edit_harga').value = harga;
            });
        });
    });
</script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tangani klik tombol hapus
            var deleteButtons = document.querySelectorAll('.delete-btn');

            deleteButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault(); // Hentikan perilaku default (navigasi ke href)

                    // Tampilkan konfirmasi
                    var confirmDelete = confirm("Apakah Anda yakin ingin menghapus data ini?");
                    if (confirmDelete) {
                        // Jika pengguna mengonfirmasi, lanjutkan ke halaman hapus
                        window.location.href = button.getAttribute('href');
                    }
                });
            });
        });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tangani klik tombol Lihat Detail
    var lihatDetailButtons = document.querySelectorAll('.btn-lihat-detail');

    lihatDetailButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            // Ambil data dari atribut data-*
            document.getElementById('modal-id-pesanan').textContent = button.getAttribute('data-id');
            document.getElementById('modal-nama-pelanggan').textContent = button.getAttribute('data-nama');
            document.getElementById('modal-tanggal-pesanan').textContent = formatDate(button.getAttribute('data-tanggal'));
            document.getElementById('modal-nama-layanan').textContent = button.getAttribute('data-layanan');
            document.getElementById('modal-harga').textContent = formatRupiah(button.getAttribute('data-harga'));
            
            // Store additional data in the button for WhatsApp
            button.setAttribute('data-current-nohp', button.getAttribute('data-nohp'));
            button.setAttribute('data-current-metode', button.getAttribute('data-metode'));
        });
    });

    // Format angka ke Rupiah
    function formatRupiah(angka) {
        if (!angka) return '0';
        return parseInt(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Format tanggal
    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    }

    // Tangani klik tombol Kirim Detail
    document.getElementById('btn-kirim-detail').addEventListener('click', function () {
        const idPesanan = document.getElementById('modal-id-pesanan').textContent;
        const button = document.querySelector(`.btn-lihat-detail[data-id="${idPesanan}"]`);
        
        if (!button) return;
        
        const noHP = button.getAttribute('data-current-nohp');
        const nama = document.getElementById('modal-nama-pelanggan').textContent;
        const layanan = document.getElementById('modal-nama-layanan').textContent;
        const harga = document.getElementById('modal-harga').textContent;
        const tanggal = document.getElementById('modal-tanggal-pesanan').textContent;
        const metode = button.getAttribute('data-current-metode') || '-';
        
        // Validasi nomor HP
        if (!noHP) {
            alert('Nomor HP tidak valid');
            return;
        }
        
        // Format nomor HP (hilangkan karakter non-digit dan tambahkan 62 jika perlu)
        let formattedNoHP = noHP.replace(/\D/g, '');
        if (formattedNoHP.startsWith('0')) {
            formattedNoHP = '62' + formattedNoHP.substring(1);
        } else if (!formattedNoHP.startsWith('62')) {
            formattedNoHP = '62' + formattedNoHP;
        }

        // Buat pesan struk yang akan dikirim
        const pesan = `*PESANAN ANDA SUDAH SELESAI*

No. Pesanan: ${idPesanan}
Tanggal: ${tanggal}
Pelanggan: ${nama}
-------------------------------------------------------------
Layanan: ${layanan}
Harga: Rp ${harga}
-------------------------------------------------------------
Laundry sepatu Anda sudah *SELESAI* dan siap diambil/diantar.

*Pembayaran dapat dilakukan ke rekening berikut:*
Bank BCA
No. Rekening: 1234567890
a.n. Shoecare Indonesia

*Shoecare*
Jalan Scientia Boulevard Gading, Curug Sangereng, Serpong, 
Kabupaten Tangerang, Banten 15810
Telp: 08123456789

Terima kasih telah mempercayai layanan kami!`;

        // Buat URL untuk mengirim pesan WhatsApp
        const url = `https://wa.me/${formattedNoHP}?text=${encodeURIComponent(pesan)}`;

        // Buka WhatsApp di tab baru
        window.open(url, '_blank');
    });
});
</script>

</body>

</html>