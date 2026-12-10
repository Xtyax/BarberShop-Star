
<?php
// 1. Menghubungkan website dengan database
require_once "config/database.php";

// 2. Mengambil semua layanan yang aktif
$query = mysqli_query(
    $conn,
    "SELECT * FROM services WHERE active = 1 ORDER BY id DESC"
);

// 3. Mengelompokkan layanan berdasarkan kategori
$services = [];

while ($service = mysqli_fetch_assoc($query)) {
    $category = $service['category'] ?: 'Lainnya';
    $services[$category][] = $service;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber Star | Premium Barbershop</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">
            <a href="#" class="logo">BARBER<span>STAR.</span></a>

            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#pricing">Price List</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <a href="#booking" class="nav-button">Booking Now</a>

            <button class="menu-toggle" id="menuToggle"
                aria-label="Buka menu">☰</button>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="hero-content">
            <p class="subtitle">WELCOME TO BARBER STAR</p>
            <h1>YOUR STYLE.<br><span>OUR PASSION.</span></h1>

            <p class="hero-description">
                Tampil lebih percaya diri dengan gaya rambut terbaik.
                Kami menghadirkan pengalaman potong rambut yang nyaman
                dan profesional.
            </p>

            <div class="hero-buttons">
                <a href="#booking" class="btn-primary">Booking Sekarang</a>
                <a href="#services" class="btn-outline">Lihat Layanan</a>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about section" id="about">
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?w=900"
                alt="Interior barbershop">
        </div>

        <div class="about-content">
            <p class="subtitle">ABOUT US</p>
            <h2>More Than Just<br>A Haircut.</h2>

            <p>
                Barber Star adalah tempat untuk mendapatkan penampilan
                terbaik. Dengan barber profesional, peralatan berkualitas,
                dan pelayanan terbaik, kami siap memberikan gaya rambut
                sesuai karakter Anda.
            </p>

            <a href="#contact" class="btn-primary">Hubungi Kami</a>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services section" id="services">
        <div class="section-heading">
            <p class="subtitle">WHAT WE OFFER</p>
            <h2>Our Services</h2>
            <p>Berbagai layanan untuk menunjang penampilan Anda.</p>
        </div>

        <div class="service-container">

            <?php foreach ($services as $category => $items) : ?>
                <?php foreach ($items as $service) : ?>

                    <div class="service-card">
                        <div class="service-icon">✂</div>

                        <h3>
                            <?= htmlspecialchars($service['name']); ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($service['description'] ?? ''); ?>
                        </p>

                        <strong>
                            Rp <?= number_format($service['price'], 0, ',', '.'); ?>
                        </strong>
                    </div>

                <?php endforeach; ?>
            <?php endforeach; ?>

        </div>
    </section>

    <!-- PRICING -->
    <section class="pricing section" id="pricing">
        <div class="section-heading">
            <p class="subtitle">OUR PRICE</p>
            <h2>Price List</h2>
            <p>Harga layanan Barber Star.</p>
        </div>

        <div class="price-container">

            <?php foreach ($services as $category => $items) : ?>

                <div class="price-card">
                    <h3><?= htmlspecialchars($category); ?></h3>

                    <?php foreach ($items as $service) : ?>

                        <div class="price-item">
                            <span>
                                <?= htmlspecialchars($service['name']); ?>
                            </span>

                            <strong>
                                Rp <?= number_format($service['price'], 0, ',', '.'); ?>
                            </strong>
                        </div>

                    <?php endforeach; ?>
                </div>

            <?php endforeach; ?>

        </div>
    </section>

    <!-- GALLERY -->
    <section class="gallery section">
        <div class="section-heading">
            <p class="subtitle">OUR WORK</p>
            <h2>Haircut Gallery</h2>
            <p>Inspirasi gaya rambut terbaik untuk Anda.</p>
        </div>

        <div class="gallery-container">
            <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?w=700" alt="Haircut style 1">
            <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?w=700" alt="Haircut style 2">
            <img src="https://images.unsplash.com/photo-1622286342621-4bd786c2447c?w=700" alt="Haircut style 3">
        </div>
    </section>

    <!-- BOOKING -->
    <section class="booking section" id="booking">
        <p class="subtitle">MAKE AN APPOINTMENT</p>
        <h2>Ready For A New Look?</h2>
        <p>Jadwalkan kunjungan Anda sekarang melalui WhatsApp.</p>

        <form id="bookingForm">
            <input type="text" id="customerName"
                placeholder="Nama Anda" required>

            <select id="service" required>
                <option value="">Pilih Layanan</option>

                <?php foreach ($services as $items) : ?>
                    <?php foreach ($items as $service) : ?>
                        <option value="<?= htmlspecialchars($service['name']); ?>">
                            <?= htmlspecialchars($service['name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endforeach; ?>

            </select>

            <input type="date" id="bookingDate" required>
            <input type="time" id="bookingTime" required>

            <button type="submit" class="btn-primary">
                Booking via WhatsApp
            </button>
        </form>
    </section>

    <!-- CONTACT -->
    <footer id="contact">
        <h2>BARBER<span>STAR.</span></h2>
        <p>Your Style, Our Passion.</p>
        <p>Hubungi kami untuk informasi dan reservasi.</p>

        <div class="footer-info">
            <p>WhatsApp: <span id="footerPhone">Isi nomor WhatsApp Anda</span></p>
            <p>Instagram: @barberstar</p>
        </div>

        <p class="copyright">
            &copy; <span id="year"></span> Barber Star. All Rights Reserved.
        </p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
