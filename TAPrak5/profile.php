<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile - Smart Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 min-h-screen flex items-start justify-center pt-16 px-4">

<div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-4">Profile</h2>

    <div class="bg-blue-50 p-4 rounded-lg mb-4">
        <p class="text-sm text-gray-600">Username</p>
        <p class="font-semibold text-gray-800"><?= $_SESSION['username']; ?></p>
    </div>

    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <p class="text-sm text-gray-600">Password</p>
        <p class="font-semibold text-gray-800">••••••••</p>
    </div>

    <h3 class="text-lg font-semibold mb-2 text-gray-700">Lainnya</h3>

    <div class="space-y-3">
        <a href="keluhan.php" class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">
            Keluhan
        </a>

        <a href="logout.php" class="block w-full text-center bg-red-500 text-white py-2 rounded-lg font-semibold hover:bg-red-600">
            Logout
        </a>
    </div>

</div>

</body>
</html>