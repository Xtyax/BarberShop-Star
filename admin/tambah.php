
<?php
require_once __DIR__ . "/../config/database.php";

if (isset($_POST['simpan'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $query = mysqli_prepare(
        $conn,
        "INSERT INTO services (name, description, price, category)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $query,
        "ssds",
        $name,
        $description,
        $price,
        $category
    );

    if (mysqli_stmt_execute($query)) {
        header("Location: services.php");
        exit;
    } else {
        echo "Gagal menambahkan layanan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Layanan</title>
</head>
<body>

<h1>Tambah Layanan Barber Star</h1>

<form method="POST">

    <label>Nama Layanan</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="description"></textarea>
    <br><br>

    <label>Harga</label><br>
    <input type="number" name="price" min="0" step="0.01" required>
    <br><br>

    <label>Kategori</label><br>
    <input type="text" name="category" required>
    <br><br>

    <button type="submit" name="simpan">
        Simpan Layanan
    </button>

</form>

</body>
</html>
