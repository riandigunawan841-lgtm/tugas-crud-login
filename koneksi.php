<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tugas"; // Pastikan nama database ini sama dengan yang kamu buat di phpMyAdmin kemarin

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>