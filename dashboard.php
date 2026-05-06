<?php 
include 'koneksi.php'; 
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - GymFit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-black text-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 min-h-screen bg-gray-900 border-r border-gray-800 p-6 hidden md:block">
            <div class="text-2xl font-black italic text-orange-500 mb-10">GYMFIT.</div>
            <nav class="space-y-2">
                <a href="#" class="block p-3 rounded-lg bg-orange-500 text-black font-bold">Dashboard</a>
                <a href="#" class="block p-3 rounded-lg hover:bg-gray-800 transition">Jadwal Latihan</a>
                <a href="#" class="block p-3 rounded-lg hover:bg-gray-800 transition">Membership</a>
                <a href="logout.php" class="block p-3 rounded-lg hover:bg-red-500/20 text-red-500 mt-10">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">Selamat Datang, <?php echo $_SESSION['user']; ?>! 🔥</h2>
                <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center font-bold">
                    <?php echo substr($_SESSION['user'], 0, 1); ?>
                </div>
            </header>

            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <?php 
                $stats = [
                    ['icon' => 'fa-fire', 'label' => 'Kalori', 'val' => '850 kcal'],
                    ['icon' => 'fa-clock', 'label' => 'Waktu', 'val' => '120 Menit'],
                    ['icon' => 'fa-weight-hanging', 'label' => 'Total Beban', 'val' => '1,200 kg']
                ];
                foreach ($stats as $s): 
                ?>
                <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800 hover:border-orange-500 transition cursor-default">
                    <i class="fas <?php echo $s['icon']; ?> text-orange-500 mb-4 text-xl"></i>
                    <p class="text-gray-400 text-sm"><?php echo $s['label']; ?></p>
                    <p class="text-3xl font-bold"><?php echo $s['val']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Image Section -->
            <div class="rounded-3xl overflow-hidden relative h-64 border border-gray-800">
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1470" class="w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 flex flex-col justify-center p-8">
                    <h3 class="text-3xl font-bold">Siap untuk Leg Day?</h3>
                    <p class="text-gray-300 mb-4">Latihan squat dan deadlift menunggu Anda hari ini.</p>
                    <button class="bg-white text-black px-6 py-2 rounded-full font-bold w-max hover:bg-orange-500 transition">MULAI LATIHAN</button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>