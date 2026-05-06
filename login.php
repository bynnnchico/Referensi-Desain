<?php 
include 'koneksi.php'; 

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Cari user di database
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // 2. Verifikasi password hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['nama'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = "Password salah!";
        }
    } else {
        $error_message = "Email tidak terdaftar!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymFit - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans">
    <div class="flex min-h-screen">
        <!-- Sisi Gambar -->
        <div class="hidden lg:block w-1/2 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=1470');">
            <div class="h-full bg-black/50 flex items-center p-12">
                <h1 class="text-6xl font-black italic tracking-tighter uppercase">Transform<br><span class="text-orange-500">Yourself.</span></h1>
            </div>
        </div>

        <!-- Sisi Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-10 bg-gray-950">
            <div class="max-w-md w-full">
                <h2 class="text-4xl font-bold mb-2">Login</h2>
                <p class="text-gray-400 mb-8">Masukkan email dan password GymFit Anda.</p>

                <?php if ($error_message != ""): ?>
                    <div class="bg-red-500/20 text-red-500 p-4 rounded-xl mb-6 border border-red-500/50 text-sm italic">
                        <?= $error_message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2 ml-1">Email</label>
                        <input type="email" name="email" placeholder="contoh@mail.com" class="w-full p-4 bg-gray-900 border border-gray-800 rounded-2xl focus:border-orange-500 outline-none transition" required>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-2 ml-1">Password</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full p-4 bg-gray-900 border border-gray-800 rounded-2xl focus:border-orange-500 outline-none transition" required>
                    </div>
                    
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-black py-4 rounded-2xl transition duration-300 uppercase tracking-widest shadow-lg shadow-orange-500/20">
                        Masuk Sekarang
                    </button>
                </form>

                <!-- TOMBOL REGISTER UNTUK YANG BELUM PUNYA AKUN -->
                <div class="mt-10 pt-6 border-t border-gray-800 text-center">
                    <p class="text-gray-500 text-sm mb-4">Belum punya akun member?</p>
                    <a href="register.php" class="inline-block w-full py-3 px-4 border-2 border-orange-500 text-orange-500 font-bold rounded-2xl hover:bg-orange-500 hover:text-black transition duration-300 uppercase text-xs tracking-widest">
                        Daftar Akun Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>