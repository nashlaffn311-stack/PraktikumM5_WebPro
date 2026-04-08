<?php
session_start();
include 'config.php';

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit();
}

$hasil = [];

if (isset($_POST["asal"])) {
    $asal = $_POST["asal"];
    $tujuan = $_POST["tujuan"];

    $query = mysqli_query($conn, 
        "SELECT * FROM rute 
         WHERE asal='$asal' AND tujuan='$tujuan'"
    );

    while ($row = mysqli_fetch_assoc($query)) {
        $hasil[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rute</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans text-gray-800">

<header class="bg-blue-200 py-4 px-6 flex justify-between items-center shadow">
    <h1 class="font-semibold">🚍 Smart Bus Sumedang</h1>

    <nav class="flex gap-6 text-sm">
        <a href="beranda.php">Beranda</a>
        <a href="rute.php" class="font-bold">Rute</a>
        <span class="text-gray-400">Peta</span>
        <span class="text-gray-400">Tiket</span>
    </nav>

    <a href="logout.php" class="text-red-500">Logout</a>
</header>

<div class="max-w-3xl mx-auto p-6">

    <h2 class="text-xl font-bold mb-4">Cari Rute</h2>

    <!-- FORM -->
    <form method="POST" class="bg-white p-6 rounded shadow mb-6">

        <select name="asal" class="w-full p-2 border mb-3" required>
            <option value="">-- Pilih Asal --</option>
            <option>Jatinangor</option>
            <option>Sumedang</option>
            <option>Tanjungsari</option>
            <option>Darmaraja</option>
        </select>

        <select name="tujuan" class="w-full p-2 border mb-3" required>
            <option value="">-- Pilih Tujuan --</option>
            <option>Jatinangor</option>
            <option>Sumedang</option>
            <option>Tanjungsari</option>
            <option>Darmaraja</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Cari Rute
        </button>
    </form>

    <!-- HASIL -->
    <h3 class="font-bold mb-3">Hasil</h3>

    <?php if (!empty($hasil)): ?>

        <?php foreach ($hasil as $row): ?>
            <div class="bg-white p-4 mb-3 rounded shadow">

                <h4 class="font-bold text-lg">
                    <?= $row['asal'] ?> → <?= $row['tujuan'] ?>
                </h4>

                <p class="text-gray-600">
                    Harga: Rp <?= $row['harga'] ?>
                </p>

                <p class="<?= ($row['status']=='Tersedia') ? 'text-green-600' : 'text-red-500' ?>">
                    <?= $row['status'] ?>
                </p>

            </div>
        <?php endforeach; ?>

    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p class="text-red-500">Rute tidak ditemukan</p>
    <?php endif; ?>

</div>

</body>
</html>