
<?php
require_once __DIR__ . "/../config/database.php";

// Mengambil jumlah seluruh layanan
$resultTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services");
$totalServices = mysqli_fetch_assoc($resultTotal)['total'];

// Mengambil jumlah kategori
$resultCategory = mysqli_query($conn, "SELECT COUNT(DISTINCT category) AS total FROM services");
$totalCategories = mysqli_fetch_assoc($resultCategory)['total'];

// Mengambil jumlah layanan aktif
$resultActive = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services WHERE active = 1");
$totalActive = mysqli_fetch_assoc($resultActive)['total'];

// Mengambil semua layanan
$query = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan | Barber Star</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * 
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Montserrat', sans-serif;
    background: #101827;
    color: #f8fafc;
}

.layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 245px;
    flex-shrink: 0;
    background: #0b1220;
    padding: 30px 20px;
    border-right: 1px solid #26344b;
}

.logo {
    font-size: 23px;
    font-weight: 800;
    margin-bottom: 45px;
}

.logo span {
    color: #e5b95c;
}

.menu-title {
    color: #8190a8;
    font-size: 10px;
    letter-spacing: 2px;
    margin-bottom: 15px;
}

.menu-link {
    display: block;
    padding: 15px;
    margin-bottom: 10px;
    color: #aebbd0;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .3s;
}

.menu-link:hover {
    background: #1d3557;
    color: #72b7ff;
}

.menu-link.active {
    background: linear-gradient(90deg, #1d4e89, #263e68);
    color: white;
    border-left: 3px solid #72b7ff;
}

.sidebar-bottom {
    margin-top: 40px;
    border-top: 1px solid #26344b;
    padding-top: 20px;
}

/* MAIN */
.main {
    flex: 1;
    min-width: 0;
    padding: 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
    gap: 15px;
}

.topbar h1 {
    font-size: 25px;
    margin-bottom: 8px;
}

.topbar p {
    color: #91a0b7;
    font-size: 12px;
}

.admin-label {
    color: #e5b95c;
    background: #3d321c;
    border: 1px solid #80652f;
    padding: 10px 15px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

/* STATISTICS */
.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 35px;
}

.stat-card {
    padding: 25px;
    border-radius: 12px;
    transition: .3s;
    border: 1px solid transparent;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card p {
    font-size: 12px;
    margin-bottom: 15px;
    opacity: .85;
}

.stat-card h2 {
    font-size: 32px;
}

/* KARTU BIRU */
.stat-card:nth-child(1) {
    background: linear-gradient(135deg, #1d4e89, #1d3557);
    border-color: #3266a1;
}

/* KARTU UNGU */
.stat-card:nth-child(2) {
    background: linear-gradient(135deg, #55418a, #382b65);
    border-color: #755bb4;
}

/* KARTU HIJAU */
.stat-card:nth-child(3) {
    background: linear-gradient(135deg, #17634f, #174b40);
    border-color: #25896d;
}

/* TABLE */
.table-section {
    background: #1a2435;
    border: 1px solid #2d3b52;
    border-radius: 12px;
    padding: 25px;
}

.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.table-heading h2 {
    font-size: 18px;
}

.btn-add {
    display: inline-block;
    background: linear-gradient(135deg, #e5b95c, #c18b32);
    color: #172033;
    padding: 12px 18px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    border-radius: 7px;
    transition: .3s;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px #0005;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    text-align: left;
    color: #9fcaff;
    background: #202e43;
    font-size: 11px;
    letter-spacing: 1px;
    padding: 17px 12px;
    border-bottom: 1px solid #3b4b63;
}

td {
    padding: 18px 12px;
    border-bottom: 1px solid #2d3b52;
    font-size: 12px;
    color: #dbe4f0;
}

tbody tr:nth-child(even) {
    background: #202c40;
}

tbody tr:hover {
    background: #2b3c56;
}

.price {
    color: #e5b95c;
    font-weight: 700;
    white-space: nowrap;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: #174b40;
    color: #72e0b0;
}

.status.inactive {
    background: #512c35;
    color: #ff9aa8;
}

/* ACTION BUTTON */
.action {
    display: flex;
    gap: 8px;
}

.btn-edit,
.btn-delete {
    text-decoration: none;
    padding: 8px 11px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
    transition: .3s;
}

.btn-edit {
    background: #1d4e89;
    color: #a8d4ff;
}

.btn-edit:hover {
    background: #2874c4;
    color: white;
}

.btn-delete {
    background: #642c39;
    color: #ffb0bb;
}

.btn-delete:hover {
    background: #a83d50;
    color: white;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #91a0b7;
}

.footer {
    text-align: center;
    color: #8190a8;
    font-size: 11px;
    margin-top: 30px;
}

/* RESPONSIVE */
@media (max-width: 800px) {
    .layout {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        padding: 20px;
    }

    .logo {
        margin-bottom: 20px;
    }

    .main {
        padding: 20px;
    }

    .stats {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 500px) {
    .topbar,
    .table-heading {
        align-items: flex-start;
        flex-direction: column;
    }
    
}


    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            BARBER<span>STAR.</span>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="services.php" class="menu-link active">
            ✂ &nbsp; Kelola Layanan
        </a>

        <div class="sidebar-bottom">
            <a href="../index.php" class="menu-link">
                ↗ &nbsp; Lihat Website
            </a>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>Kelola Layanan</h1>
                <p>Kelola daftar layanan dan harga Barber Star.</p>
            </div>

            <div class="admin-label">
                ADMIN PANEL
            </div>
        </div>

        <!-- RINGKASAN -->
        <div class="stats">

            <div class="stat-card">
                <p>Total Layanan</p>
                <h2><?= $totalServices; ?></h2>
            </div>

            <div class="stat-card">
                <p>Total Kategori</p>
                <h2><?= $totalCategories; ?></h2>
            </div>

            <div class="stat-card">
                <p>Layanan Aktif</p>
                <h2><?= $totalActive; ?></h2>
            </div>

        </div>

        <!-- TABEL LAYANAN -->
        <section class="table-section">

            <div class="table-heading">
                <h2>Daftar Layanan</h2>

                <a href="tambah.php" class="btn-add">
                    + Tambah Layanan
                </a>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAMA LAYANAN</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (mysqli_num_rows($query) > 0) : ?>

                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>

                                <tr>
                                    <td><?= (int) $row['id']; ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['name']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['category'] ?? '-'); ?>
                                    </td>

                                    <td class="price">
                                        Rp <?= number_format($row['price'], 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?php if ($row['active']) : ?>
                                            <span class="status">Aktif</span>
                                        <?php else : ?>
                                            <span class="status inactive">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="action">

                                            <a class="btn-edit"
                                               href="edit.php?id=<?= (int) $row['id']; ?>">
                                                Edit
                                            </a>

                                            <a class="btn-delete"
                                               href="hapus.php?id=<?= (int) $row['id']; ?>"
                                               onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                                                Hapus
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada layanan yang tersedia.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <div class="footer">
            © <?= date('Y'); ?> Barber Star. All Rights Reserved.
        </div>

    </main>

</div>

</body>
</html>
