<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kasir"; 

$conn = mysqli_connect("localhost", "root", "", "db_kasir");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
