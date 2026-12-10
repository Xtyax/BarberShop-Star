
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "barber_star";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
