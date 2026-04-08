<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST['submit'])) {

    $username = $_SESSION['username'];
    $isi = $_POST['keluhan'];

    // upload gambar
    $targetDir = "uploads/";
    $fileName = basename($_FILES["foto"]["name"]);
    $targetFile = $targetDir . time() . "_" . $fileName;

    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if (in_array($imageFileType, $allowed)) {

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {

            mysqli_query($conn, "INSERT INTO keluhan (user, isi_keluhan, foto, tanggal) 
            VALUES ('$username','$isi','$targetFile', CURDATE())"); 

            $message = "Keluhan berhasil dikirim!";
        } else {
            $message = "Upload gagal!";
        }

    } else {
        $message = "Format harus JPG/JPEG/PNG!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keluhan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 min-h-screen flex items-center justify-center p-4">
<div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Form Keluhan</h2>

    <?php if ($message != ""): ?>
        <div class="bg-green-100 text-green-600 p-2 rounded mb-3 text-sm">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <textarea name="keluhan" required class="w-full p-3 border rounded-lg" placeholder="Tulis keluhan kamu..."></textarea>
        <input type="file" name="foto" accept="image/*" required class="w-full">

        <button type="submit" name="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700">
            Kirim Keluhan
        </button>
    </form>

    <a href="profile.php" class="block text-center mt-4 text-blue-600 font-semibold">
        ← Kembali ke Profile
    </a>

</div>

</body>
</html>