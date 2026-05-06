<?php 
include 'koneksi.php'; 

$notif = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitasi input agar aman
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cek apakah email ada di database (Ini yang menyebabkan error di line 13 tadi)
    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $notif = "error_email";
    } else {
        // Enkripsi password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Simpan ke database
        $query = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password_hash')";
        
        if (mysqli_query($conn, $query)) {
            $notif = "sukses";
        } else {
            die("Gagal Simpan: " . mysqli_error($conn));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GymFit - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans">
    <div class="flex min-h-screen items-center justify-center">
        <div class="max-w-md w-full bg-gray-950 p-10 rounded-3xl border border-gray-800">
            <h2 class="text-3xl font-bold mb-6 text-center">Daftar <span class="text-orange-500">Member</span></h2>

            <?php if ($notif == "sukses"): ?>
                <div class="bg-green-500/10 text-green-500 p-4 rounded-xl mb-4 text-sm border border-green-500/20">
                    Akun berhasil dibuat! Silakan <a href="login.php" class="font-bold underline">Login</a>.
                </div>
            <?php elseif ($notif == "error_email"): ?>
                <div class="bg-red-500/10 text-red-500 p-4 rounded-xl mb-4 text-sm border border-red-500/20">
                    Email sudah terdaftar!
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <input type="text" name="nama" placeholder="Nama Lengkap" class="w-full p-4 bg-gray-900 border border-gray-800 rounded-2xl focus:border-orange-500 outline-none" required>
                <input type="email" name="email" placeholder="Email" class="w-full p-4 bg-gray-900 border border-gray-800 rounded-2xl focus:border-orange-500 outline-none" required>
                <input type="password" name="password" placeholder="Password" class="w-full p-4 bg-gray-900 border border-gray-800 rounded-2xl focus:border-orange-500 outline-none" required>
                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-bold py-4 rounded-2xl transition uppercase tracking-widest">Daftar Sekarang</button>
            </form>
            <p class="text-center mt-6 text-gray-500 text-sm">Sudah punya akun? <a href="login.php" class="text-orange-500 font-bold">Masuk</a></p>
        </div>
    </div>
</body>
</html>