<?php
include 'config.php'; // Pastikan path-nya benar

// Query untuk mengambil data pesanan dengan menggabungkan tabel Pelanggan
$query = "SELECT Pesanan.*, Pelanggan.Nama_Lengkap 
          FROM Pesanan 
          INNER JOIN Pelanggan ON Pesanan.ID_Pelanggan = Pelanggan.ID_Pelanggan";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query error: " . mysqli_error($koneksi)); // Tampilkan pesan error jika query gagal
}

// Query untuk mengambil data layanan
$query_layanan = "SELECT * FROM Layanan";
$result_layanan = mysqli_query($koneksi, $query_layanan);

if (!$result_layanan) {
    die("Query error: " . mysqli_error($koneksi)); // Tampilkan pesan error jika query gagal
}

// Check if there's a success message
$success_message = '';
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = 'Reservasi berhasil dibuat!';
}
?>

    <!-- Success Notification -->
    <?php if ($success_message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="display: block;">
        <?php echo $success_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <link rel="stylesheet" href="styles.css" />
    <title>Shoecare | Shoes Laundry</title>
  </head>
  <body>
    <nav>
      <div class="nav__header">
        <div class="nav__logo">
          <a href="#">Shoecare</a>
        </div>
        <div class="nav__menu__btn" id="menu-btn">
          <i class="ri-menu-line"></i>
        </div>
      </div>
      <ul class="nav__links" id="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">Tentang Kami</a></li>
        <li><a href="#store">Layanan</a></li>
        <li><a href="#service">Servis</a></li>
        <li><a href="#contact">Kontak</a></li>
      </ul>
    </nav>

    <header id="home">
      <div class="section__container header__container">
        <div class="header__content">
          <h4>Selamat Datang</h4>
          <h1>Shoes Laundry</h1>
          <h2>Solusi Terbaik untuk Perawatan Sepatu Anda</h2>
          <p>
            Kami adalah layanan profesional perawatan dan pencucian sepatu yang mengutamakan kualitas, keamanan, dan kepuasan pelanggan.
          </p>
          <div class="header__btn-container">
            <div class="header__btn">
              <button>
                Konsultasi!
                <span><i class="ri-whatsapp-line"></i></span>
              </button>
            </div>
            <div class="header__btn">
              <button onclick="openReservasiModal()">
                Reservasi!
                <span><i class="ri-arrow-right-line"></i></span>
            </button>
            </div>
          </div>
        </div>

        <div class="header__image">
          <img
            src="assets/header-bg.png"
            alt="header-bg"
            class="header__image-bg"
          />
          <img src="assets/header.png" alt="header" />
        </div>
      </div>
      <div class="header__bottom"></div>
    </header>

    <!-- Reservasi Modal -->
<div id="reservasiModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('reservasiModal').style.display='none'">&times;</span>
        <h2>Form Reservasi</h2>
            <form id="formTambahPesanan" action="reservasi_landingpage.php" method="POST">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap:</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat:</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" required>
                </div>
                <div class="form-group">
                    <label for="no_hp">No. HP:</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_pesanan">Tanggal Pesanan:</label>
                    <input type="date" class="form-control" id="tanggal_pesanan" name="tanggal_pesanan" required>
                </div>
                  <div class="form-group">
                      <label for="id_layanan">Nama Layanan:</label>
                      <select class="form-control" id="id_layanan" name="id_layanan" required onchange="updateHarga()">
                          <option value="">Pilih Layanan</option>
                          <?php
                          mysqli_data_seek($result_layanan, 0); // Reset pointer to beginning
                          while ($row_layanan = mysqli_fetch_assoc($result_layanan)) {
                              echo "<option value='" . $row_layanan["ID_Layanan"] . "' 
                                      data-nama='" . $row_layanan["Nama_Layanan"] . "'
                                      data-harga='" . $row_layanan["Harga"] . "'>" . 
                                      $row_layanan["Nama_Layanan"] . "</option>";
                          }
                          ?>
                      </select>
                      <input type="hidden" id="nama_layanan" name="nama_layanan">
                  </div>
                <div class="form-group">
                    <label for="harga">Harga:</label>
                    <input type="text" class="form-control" id="harga" name="harga" readonly>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeReservasiModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Reservasi</button>
                </div>
            </form>
    </div>
</div>

    
    <section class="section__container about__container" id="about">
      <p class="section__subheader">Tentang Kami</p>
      <h2 class="section__header">Solusi perawatan sepatu profesional & berkualitas</h2>
      <div class="about__row">
        <div class="about__image">
          <img src="assets/about-1.png" alt="about" />
        </div>
        <div class="about__content">
          <h4>Perawatan Profesional dengan Sentuhan Ahli</h4>
          <p>
            Kami memahami bahwa setiap sepatu memiliki karakteristik berbeda. Oleh karena itu, tim profesional kami menggunakan teknik pencucian 
            khusus sesuai dengan jenis bahan dan kondisi sepatu untuk memastikan kebersihan maksimal tanpa merusak materialnya.
          </p>
        </div>
      </div>
      <div class="about__row">
        <div class="about__image">
          <img src="assets/about-2.png" alt="about" />
        </div>
        <div class="about__content">
          <h4>Produk Berkualitas & Teknologi Canggih</h4>
          <p>
            Kami hanya menggunakan produk pembersih premium yang aman bagi sepatu dan lingkungan. Dengan dukungan alat canggih serta metode pencucian terbaru, 
            kami menjamin hasil yang optimal untuk setiap pasangan sepatu yang Anda percayakan kepada kami.
          </p>
        </div>
      </div>
      <div class="about__row">
        <div class="about__image">
          <img src="assets/about-3.png" alt="about" />
        </div>
        <div class="about__content">
          <h4>Layanan Praktis, Cepat, dan Nyaman</h4>
          <p>
            Kami mengutamakan kenyamanan pelanggan dengan proses pencucian yang efisien dan berkualitas. Dengan sistem pemesanan yang mudah, Anda dapat menikmati sepatu 
            bersih tanpa perlu menunggu lama.
          </p>
        </div>
      </div>
    </section>

    <section class="product" id="store">
      <div class="section__container product__container">
        <p class="section__subheader">Layanan</p>
        <h2 class="section__header">Layanan Unggulan</h2>
        <div class="product__grid">
          <div class="product__row">
            <div class="product__card">
              <img src="assets/product-1.png" alt="product" />
              <h3>Fast Cleaning</h3>
              <p>
                Layanan pembersihan cepat untuk menghilangkan debu dan kotoran ringan dalam waktu singkat. Ideal untuk Anda yang membutuhkan sepatu segar kembali dalam waktu 
                singkat tanpa proses pembersihan mendalam.
              </p>
              <h4>Rp 50.000</h4>
            </div>
            <div class="product__card">
              <img src="assets/product-2.png" alt="product" />
              <h3>Deep Cleaning</h3>
              <p>
                Pembersihan mendalam yang menjangkau setiap detail sepatu, mulai dari upper, midsole, hingga outsole. Cocok untuk sepatu yang sudah lama tidak dibersihkan atau 
                memiliki noda membandel, memastikan hasil lebih bersih, bebas bau, dan nyaman dipakai kembali.
              </p>
              <h4>Rp 100.000</h4>
            </div>
          </div>
          <div class="product__row">
            <div class="product__card">
              <img src="assets/product-3.png" alt="product" />
              <h3>Unyellowing</h3>
              <p>
                Solusi terbaik untuk menghilangkan efek menguning pada sol dan bagian lain sepatu akibat usia atau paparan sinar matahari. Menggunakan teknik khusus untuk mengembalikan 
                warna asli tanpa merusak struktur dan bahan sepatu.
              </p>
              <h4>Rp 120.000</h4>
            </div>
            <div class="product__card">
              <img src="assets/product-4.png" alt="product" />
              <h3>Premium Treatment</h3>
              <p>
                Perawatan khusus dengan teknik dan produk premium yang dirancang untuk menjaga keawetan sepatu. Meliputi pembersihan, pelembapan bahan, perlindungan warna, serta coating anti-air dan debu agar sepatu tetap bersih lebih lama.
              </p>
              <h4>Rp 150.000</h4>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section__container service__container" id="service">
      <p class="section__subheader">Servis</p>
      <h2 class="section__header">Apa yang kami tawarkan?</h2>
      <div class="service__flex">
        <div class="service__card">
          <div>
            <img src="assets/service-1.png" alt="service" />
          </div>
          <p>Pembersihan Profesional</p>
        </div>
        <div class="service__card">
          <div>
            <img src="assets/service-2.png" alt="service" />
          </div>
          <p>Penggunaan Produk Aman</p>
        </div>
        <div class="service__card">
          <div>
            <img src="assets/service-3.png" alt="service" />
          </div>
          <p>Pengeringan Optimal</p>
        </div>
        <div class="service__card">
          <div>
            <img src="assets/service-4.png" alt="service" />
          </div>
          <p>Pelayanan Tepat Waktu</p>
        </div>
        <div class="service__card">
          <div>
            <img src="assets/service-5.png" alt="service" />
          </div>
          <p>Garansi Kepuasan</p>
        </div>
      </div>
    </section>

    <section class="client">
      <div class="section__container client__container">
        <p class="section__subheader">Testimoni</p>
        <h2 class="section__header">Apa yang mereka katakan tentang kami?</h2>
        <!-- Slider main container -->
        <div class="swiper">
          <!-- Additional required wrapper -->
          <div class="swiper-wrapper">
            <!-- Slides -->
            <div class="swiper-slide">
              <div class="client__card">
                <div class="client__details">
                  <img src="assets/client-1.jpg" alt="client" />
                  <div>
                    <h4>Gita Permata</h4>
                    <h5>Graphic Designer</h5>
                  </div>
                </div>
                <p>
                  Wah, beneran kaget pas lihat hasilnya! Sepatu aku yang tadinya kusam jadi bersih kayak baru lagi. Bakal langganan di Shocare sih ini!
                </p>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="client__card">
                <div class="client__details">
                  <img src="assets/client-2.jpg" alt="client" />
                  <div>
                    <h4>Andi Wijaya</h4>
                    <h5>Software Engineer</h5>
                  </div>
                </div>
                <p>
                  Udah nyoba cuci di beberapa tempat, tapi baru di Shocare hasilnya bener-bener maksimal. Sepatu lama gue jadi keliatan fresh lagi!
                </p>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="client__card">
                <div class="client__details">
                  <img src="assets/client-3.jpg" alt="client" />
                  <div>
                    <h4>Lina Marlina</h4>
                    <h5>Teacher</h5>
                  </div>
                </div>
                <p>
                  Nyuci sepatu di sini enak banget, nggak ribet dan hasilnya bersih banget. Jadi makin pede buat pake sepatu kesayangan lagi!
                </p>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="client__card">
                <div class="client__details">
                  <img src="assets/client-4.jpg" alt="client" />
                  <div>
                    <h4>Rudi Hermawan</h4>
                    <h5>Marketing Specialist</h5>
                  </div>
                </div>
                <p>
                  Keren sih ini, cepet, bersih, dan baunya juga wangi. Sepatu yang tadinya udah dekil jadi keliatan kayak baru beli. Bakal balik kesini lagi sih!
                </p>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="client__card">
                <div class="client__details">
                  <img src="assets/client-5.jpg" alt="client" />
                  <div>
                    <h4>Kurniawan</h4>
                    <h5>Accountant</h5>
                  </div>
                </div>
                <p>
                  Sering pake sepatu buat kerja jadi gampang kotor, tapi sejak kenal Shocare nggak pusing lagi. Tinggal cuci di sini, pasti balik kinclong!
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section__container instagram__container">
      <p>FOLLOW</p>
      <h2 class="section__header">Instagram</h2>
      <div class="instagram__grid">
        <img src="assets/instagram-1.png" alt="instagram" />
        <img src="assets/instagram-2.png" alt="instagram" />
        <img src="assets/instagram-3.png" alt="instagram" />
        <img src="assets/instagram-4.png" alt="instagram" />
      </div>
    </section>

    <footer id="contact">
      <div class="section__container footer__container">
        <div class="footer__col">
          <div class="footer__logo">
            <a href="#">Shoecare</a>
          </div>
        </div>
        <div class="footer__col">
          <h4>Company</h4>
          <ul class="footer__links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Tentang Kami</a></li>
            <li><a href="#">Layanan</a></li>
            <li><a href="#">Servis</a></li>
            <li><a href="#">Faq</a></li>
            <li><a href="#">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>Alamat</h4>
          <ul class="footer__links">
            <li><a href="#">Gading Serpong, Indonesia</a></li>
            <li><a href="#">Lihat Lokasi</a></li>
          </ul>
          <br />
          <h4>Pertanyaan</h4>
          <ul class="footer__links">
            <li><a href="#">+62 89600001234</a></li>
            <li><a href="#">support@shocare.id</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>Newsletter</h4>
          <p>Tetap update dengan berita terbaru dari kami</p>
          <form action="/">
            <input type="text" placeholder="Your email" />
            <button class="btn">
              <i class="ri-arrow-right-line"></i>
            </button>
          </form>
          <br />
          <h4>Follow Us</h4>
          <ul class="footer__socials">
            <li>
              <a href="#"><i class="ri-facebook-fill"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-twitter-fill"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-youtube-fill"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-pinterest-line"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-instagram-line"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-tiktok-fill"></i></a>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer__bar">
        Copyright © 2025 Shocare. All rights reserved.
      </div>
    </footer>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="main.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
function updateHarga() {
    var select = document.getElementById("id_layanan");
    var selectedOption = select.options[select.selectedIndex];
    document.getElementById("harga").value = selectedOption.getAttribute("data-harga");
    document.getElementById("nama_layanan").value = selectedOption.getAttribute("data-nama");
}

    // Fungsi untuk membuka modal
    function openReservasiModal() {
        document.getElementById('reservasiModal').style.display = 'block';
    }

    // Fungsi untuk menutup modal
    function closeReservasiModal() {
        document.getElementById('reservasiModal').style.display = 'none';
    }

    // Tutup modal jika klik di luar area modal
    window.onclick = function(event) {
        const modal = document.getElementById('reservasiModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

    // Auto-hide success message after 5 seconds
    <?php if ($success_message): ?>
    setTimeout(function() {
        var alert = document.querySelector('.alert-success');
        if (alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
    <?php endif; ?>
    </script>

    

  </body>
</html>
