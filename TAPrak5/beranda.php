<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit();
}

$nama = $_SESSION["nama"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Bus Sumedang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-white font-sans text-gray-800">

<header class="bg-blue-200 py-4 px-6 flex justify-between items-center sticky top-0 z-50 shadow-sm">
    
    <div class="flex items-center gap-2">
        <h1 class="font-semibold text-gray-700 text-lg">🚍Smart Bus Sumedang</h1>
    </div>

    <nav class="md:flex gap-8 text-sm font-medium text-gray-600">
        <a href="beranda.php" class="text-gray-900 font-bold">Beranda</a>
        <a href="rute.php" class="hover:text-blue-600">Rute</a>
        <span class="text-gray-400">Peta</span>
        <span class="text-gray-400">Tiket</span>
        <div style="float:right;">
            <a href="profile.php">👤</a>
        </div>
    </nav>

    <!-- USER -->
    <div class="flex items-center gap-3">
        <span class="text-sm font-semibold text-gray-700">
            <?= $nama ?>
        </span>

        <a href="logout.php"
           class="w-9 h-9 flex items-center justify-center rounded-full bg-white text-red-500 shadow">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</header>

<!-- SLIDER -->
<section class="w-full bg-gray-100 relative overflow-hidden group h-[250px] md:h-[350px]">
    <div id="slider" class="flex w-full h-full transition-transform duration-700 ease-in-out">
        
        <div class="min-w-full h-full bg-gray-200 flex flex-col items-center justify-center text-gray-500">
            <i class="fas fa-image text-4xl mb-2"></i>
            <p class="text-lg font-medium">Gambar Promosi 1</p>
        </div>
        
        <div class="min-w-full h-full bg-blue-100 flex flex-col items-center justify-center text-blue-500">
            <i class="fas fa-bus text-4xl mb-2"></i>
            <p class="text-lg font-medium">Armada Bus Baru</p>
        </div>

        <div class="min-w-full h-full bg-green-100 flex flex-col items-center justify-center text-green-600">
            <i class="fas fa-leaf text-4xl mb-2"></i>
            <p class="text-lg font-medium">Ramah Lingkungan</p>
        </div>
    </div>
</section>

<!-- PROMO -->
<section class="max-w-5xl mx-auto px-4 -mt-6 relative z-10 mb-8">
    <div class="bg-blue-600 text-white rounded-2xl p-6 md:p-8 shadow-lg flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold mb-1">Smartrans Sumedang</h2>
            <a href="rute.php">
                <button class="bg-white text-blue-600 px-4 py-1.5 rounded-lg text-xs font-bold shadow">
                    Rute
                </button>
            </a>
        </div>
        <i class="fas fa-bolt text-7xl opacity-20 hidden md:block"></i>
    </div>
</section>

<h2 class="text-center mt-10 text-xl">Selamat datang di Smart Bus</h2>


<script>
let currentSlide = 0;
const slides = document.querySelectorAll('#slider > div');
const slider = document.getElementById('slider');

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    slider.style.transform = `translateX(-${currentSlide * 100}%)`;
}

setInterval(nextSlide, 3000);
</script>

</body>
</html>