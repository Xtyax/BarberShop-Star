
// NOMOR WHATSAPP BARBER STAR
// Ganti dengan nomor WhatsApp asli, gunakan kode 62
const whatsappNumber = "6281234567890";


// MENU NAVIGASI MOBILE
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function () {
        navLinks.classList.toggle("active");
    });

    // Menutup menu setelah memilih halaman
    document.querySelectorAll(".nav-links a").forEach(link => {
        link.addEventListener("click", function () {
            navLinks.classList.remove("active");
        });
    });
}


// TAHUN OTOMATIS
const yearElement = document.getElementById("year");

if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
}


// BOOKING WHATSAPP
const bookingForm = document.getElementById("bookingForm");

if (bookingForm) {
    bookingForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const name = document.getElementById("customerName").value.trim();
        const service = document.getElementById("service").value;
        const date = document.getElementById("bookingDate").value;
        const time = document.getElementById("bookingTime").value;

        if (!name || !service || !date || !time) {
            alert("Mohon lengkapi semua data booking!");
            return;
        }

        const message =
            `Halo Barber Star! Saya ingin melakukan booking.\n\n` +
            `Nama: ${name}\n` +
            `Layanan: ${service}\n` +
            `Tanggal: ${date}\n` +
            `Jam: ${time}\n\n` +
            `Mohon konfirmasi jadwal saya. Terima kasih!`;

        const whatsappURL =
            `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

        window.open(whatsappURL, "_blank");
    });
}
