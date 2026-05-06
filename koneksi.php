<?php
session_start();

$host = "localhost";
$user = "root";      // Default Laragon
$pass = "";          // Default Laragon (kosong)
$db   = "gymfitt";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>