<?php
// 1. Mulai session agar kita bisa mengakses data session yang sedang aktif
session_start();

// 2. Kosongkan semua variabel session
$_SESSION = array();

// 3. Hancurkan session yang ada di server
session_destroy();

// 4. Arahkan pengguna kembali ke halaman login (atau index)
header("Location: login.php");
exit();
?>