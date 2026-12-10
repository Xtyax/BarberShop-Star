
<?php
require_once __DIR__ . "/../config/database.php";

// Mengambil ID dari URL
$id = $_GET['id'] ?? 0;

// Mengambil data layanan berdasarkan ID
$stmt = mysqli_prepare($conn, "SELECT * FROM services WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    die("Layanan tidak ditemukan.");
}

// Proses menyimpan perubahan
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE services
         SET name = ?, description = ?, price = ?, category = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssdsi",
        $name,
        $description,
        $price,
        $category,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: services.php");
        exit;
    } else {
        echo "Gagal mengubah layanan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan</title>
</head>
<body>

<h1>Edit Layanan Barber Star</h1>

<form method="POST">

    <label>Nama Layanan</label><br>
    <input type="text" name="name"
    value="<?= htmlspecialchars($service['name']); ?>" required>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="description"><?= htmlspecialchars($service['description'] ?? ''); ?></textarea>
    <br><br>

    <label>Harga</label><br>
    <input type="number" name="price" min="0" step="0.01"
    value="<?= htmlspecialchars($service['price']); ?>" required>
    <br><br>

    <label>Kategori</label><br>
    <input type="text" name="category"
    value="<?= htmlspecialchars($service['category'] ?? ''); ?>" required>
    <br><br>

    <button type="submit" name="update">
        Simpan Perubahan
    </button>

</form>

</body>
</html>
