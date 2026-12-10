
<?php

require_once __DIR__ . "/../config/database.php";

// Mengambil ID layanan
$id = $_GET['id'] ?? 0;

// Menghapus layanan berdasarkan ID
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM services WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: services.php");
    exit;
} else {
    echo "Gagal menghapus layanan.";
}

?>
