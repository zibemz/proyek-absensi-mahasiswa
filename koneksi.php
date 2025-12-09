<?php
$host = "localhost";
$user = "root";
 
$pass = ""; // Password default XAMPP biasanya kosong
$db   = "db_toko";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
